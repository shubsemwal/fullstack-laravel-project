<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidGst implements ValidationRule
{
    protected $codepoints = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $gstin = strtoupper(trim($value ?? ''));

        if (strlen($gstin) !== 15) {
            $fail("The $attribute must be exactly 15 characters.");
            return;
        }

        if (!preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $gstin)) {
            $fail("The $attribute format is invalid.");
        return;
    }

        // State code check (01–37)
        $stateCode = intval(substr($gstin, 0, 2));
        if ($stateCode < 1 || $stateCode > 37) {
            $fail("The $attribute has an invalid state code.");
            return;
        }

        // PAN part check
        $pan = substr($gstin, 2, 10);
        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) {
            $fail("The $attribute contains an invalid PAN.");
            return;
        }

        // Entity code not '0'
        if ($gstin[12] === '0') {
            $fail("The $attribute has an invalid entity code.");
            return;
        }

        // 14th char must be 'Z'
        if ($gstin[13] !== 'Z') {
            $fail("The $attribute must have 'Z' as the 14th character.");
            return;
        }

    }

}
