<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MenuCategoryController extends Controller
{
    public function index(): View
    {
        $categories = MenuCategory::withCount('menus')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(): RedirectResponse
    {
        request()->merge(['name' => trim((string) request('name'))]);

        $validated = request()->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('menu_categories', 'name')],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        MenuCategory::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(MenuCategory $category): RedirectResponse
    {
        request()->merge(['name' => trim((string) request('name'))]);

        $validated = request()->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menu_categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(MenuCategory $category): RedirectResponse
    {
        $menuCount = $category->menus()->count();

        if ($menuCount === 0) {
            $category->delete();

            return redirect()->route('admin.categories.index')
                ->with('success', 'Kategori berhasil dihapus.');
        }

        $validator = Validator::make(request()->all(), [
            'target_category_id' => [
                'required',
                'integer',
                'exists:menu_categories,id',
                function (string $attribute, mixed $value, \Closure $fail) use ($category) {
                    if ((int) $value === (int) $category->id) {
                        $fail('Kategori tujuan tidak boleh sama dengan kategori yang akan dihapus.');
                    }
                },
            ],
        ], [
            'target_category_id.required' => 'Kategori tujuan wajib dipilih.',
            'target_category_id.integer' => 'Kategori tujuan tidak valid.',
            'target_category_id.exists' => 'Kategori tujuan tidak ditemukan.',
        ]);

        $validator->validate();
        $targetCategoryId = (int) request('target_category_id');

        try {
            DB::transaction(function () use ($category, $targetCategoryId) {
                $category = MenuCategory::query()->lockForUpdate()->findOrFail($category->id);
                $targetCategory = MenuCategory::query()->lockForUpdate()->findOrFail($targetCategoryId);

                $sourceNames = $category->menus()
                    ->lockForUpdate()
                    ->pluck('name')
                    ->map(fn ($name) => mb_strtolower(trim((string) $name)))
                    ->all();

                $targetNames = $targetCategory->menus()
                    ->lockForUpdate()
                    ->pluck('name')
                    ->map(fn ($name) => mb_strtolower(trim((string) $name)))
                    ->all();

                $conflicts = array_values(array_unique(array_intersect($sourceNames, $targetNames)));

                if ($conflicts !== []) {
                    throw ValidationException::withMessages([
                        'target_category_id' => 'Pemindahan dibatalkan karena nama menu "' . implode('", "', $conflicts) . '" sudah ada pada kategori tujuan.',
                    ]);
                }

                $category->menus()->update(['category_id' => $targetCategory->id]);
                $category->delete();
            });
        } catch (\Illuminate\Database\QueryException) {
            throw ValidationException::withMessages([
                'target_category_id' => 'Pemindahan dibatalkan karena terjadi bentrok nama menu pada kategori tujuan.',
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Menu berhasil dipindahkan dan kategori berhasil dihapus.');
    }
}
