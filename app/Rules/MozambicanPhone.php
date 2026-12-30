<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MozambicanPhone implements ValidationRule
{
    public static function normalize(?string $phone): string
    {
        $phone = preg_replace('/[\s\-]/', '', (string) $phone);

        return preg_replace('/^(\+258|00258|258)/', '', $phone);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^8[2-7]\d{7}$/', $value)) {
            $fail('Indique um número de telemóvel moçambicano válido.');
        }
    }
}