<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class SquareMenuPhoto implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            return;
        }

        $dimensions = @getimagesize($value->getRealPath());
        if (! is_array($dimensions)) {
            $fail('Foto tidak dapat dibaca sebagai gambar.');
            return;
        }

        [$width, $height] = $dimensions;

        if ($width !== $height) {
            $fail('Foto harus berbentuk persegi dengan rasio 1:1.');
            return;
        }

        if ($width < 1200) {
            $fail('Resolusi foto minimal 1200 × 1200 piksel.');
            return;
        }

        if ($width > 5000 || $height > 5000) {
            $fail('Resolusi foto maksimal 5000 × 5000 piksel.');
        }
    }
}
