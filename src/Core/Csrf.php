<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Format;

/**
 * Защита POST-форм от подделки запросов (CSRF). Требует запущенной сессии.
 */
final class Csrf
{
    private const KEY = '_csrf';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::KEY];
    }

    /** Скрытое поле для вставки в форму. */
    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . Format::e(self::token()) . '">';
    }

    public static function verify(string $token): bool
    {
        return $token !== '' && hash_equals(self::token(), $token);
    }
}
