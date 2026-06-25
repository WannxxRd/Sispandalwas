<?php

namespace App\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BookingWindowRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date = Carbon::parse($value, 'Asia/Jayapura')->startOfDay();
        $today = now('Asia/Jayapura')->startOfDay();
        $max = $today->copy()->addDays(2);

        if ($date->lt($today) || $date->gt($max)) {
            $fail('Tanggal masuk hanya boleh hari ini, besok, atau lusa.');
        }
    }
}
