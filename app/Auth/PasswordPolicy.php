<?php

namespace App\Auth;

use Closure;

final class PasswordPolicy
{
    public static function minimum(Role $role): int
    {
        return match ($role) {
            Role::Developer => 16,
            Role::BusinessOwner => 12,
            default => 8,
        };
    }

    public static function rules(Role $role): array
    {
        return ['string', 'min:'.self::minimum($role), 'max:72', function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value)) return;
            if (strlen($value) > 72) $fail('The password must not exceed 72 bytes.');
            $normalized = strtolower(trim($value));
            if (in_array($normalized, ['password','password1','password123','password1234','password123456','password12345678','12345678','123456789','1234567890','123456789012','1234567890123456','qwerty123','qwertyuiop','letmein123','admin123','welcome123','iloveyou','administrator','changeme123'], true) || preg_match('/^(.)\1+$/s', $normalized)) {
                $fail('Choose a less easily guessed password.');
            }
        }];
    }
}
