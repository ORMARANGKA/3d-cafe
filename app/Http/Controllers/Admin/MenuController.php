<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim($request->string('q')->toString());

        $query = Menu::with(['category', 'variants'])
            ->withCount('variants')
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category_id'));
            })
            ->when(
                in_array($request->input('availability'), ['available', 'unavailable'], true),
                function ($query) use ($request) {
                    $query->where(
                        'is_available',
                        $request->input('availability') === 'available'
                    );
                }
            );

        if ($keyword !== '') {
            $results = $query->get()
                ->map(function ($menu) use ($keyword) {
                    $fields = [
                        $menu->name,
                        $menu->description,
                        $menu->category?->name,
                        ...$menu->variants->pluck('name')->all(),
                    ];

                    $menu->search_score = $this->calculateSearchScore(
                        $keyword,
                        $fields
                    );

                    return $menu;
                })
                ->filter(fn ($menu) => $menu->search_score !== null)
                ->sort(function ($a, $b) {
                    return ($a->search_score <=> $b->search_score)
                        ?: strcasecmp($a->name, $b->name);
                })
                ->values();

            $perPage = 10;
            $currentPage = LengthAwarePaginator::resolveCurrentPage();

            $menus = new LengthAwarePaginator(
                $results->forPage($currentPage, $perPage)->values(),
                $results->count(),
                $perPage,
                $currentPage,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'query' => $request->query(),
                ]
            );
        } else {
            $menus = $query
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString();
        }

        $categories = MenuCategory::orderBy('name')->get();

        return view('admin.menus.index', compact('menus', 'categories'));
    }

    private function calculateSearchScore(string $keyword, array $fields): ?int
    {
        $queryWords = preg_split(
            '/\s+/',
            Str::ascii(Str::lower($keyword)),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $searchWords = collect($fields)
            ->filter()
            ->flatMap(function ($field) {
                return preg_split(
                    '/\s+/',
                    Str::ascii(Str::lower($field)),
                    -1,
                    PREG_SPLIT_NO_EMPTY
                );
            })
            ->unique()
            ->values();

        $totalScore = 0;

        foreach ($queryWords as $queryWord) {
            $bestScore = null;

            foreach ($searchWords as $searchWord) {
                if (str_contains($searchWord, $queryWord)) {
                    $bestScore = 0;
                    break;
                }

                if (strlen($queryWord) < 2) {
                    continue;
                }

                $distance = levenshtein($queryWord, $searchWord);

                $maxDistance = strlen($queryWord) <= 5 ? 1 : 2;

                if ($distance <= $maxDistance) {
                    $bestScore = $bestScore === null
                        ? $distance
                        : min($bestScore, $distance);
                }
            }

            if ($bestScore === null) {
                return null;
            }

            $totalScore += $bestScore;
        }

        return $totalScore;
    }

    public function create(): View
    {
        $categories = MenuCategory::orderBy('name')->get();

        return view('admin.menus.create', compact('categories'));
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $categories = MenuCategory::orderBy('name')->get();

        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();
        $oldPhoto = $menu->photo;

        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $menu->update($data);

        if (isset($data['photo']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $photo = $menu->photo;

        $menu->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}