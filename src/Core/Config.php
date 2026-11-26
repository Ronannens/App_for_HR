<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Доступ к настройкам из config/config.php.
 */
final class Config
{
    /** @var array<string, mixed>|null */
    private static ?array $items = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        if (self::$items === null) {
            self::$items = require __DIR__ . '/../../config/config.php';
        }

        return self::$items[$key] ?? $default;
    }
}
