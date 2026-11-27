<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Одноразовые сообщения («Сотрудник добавлен») между запросами через сессию.
 */
final class Flash
{
    private const KEY = '_flash';

    public static function success(string $text): void
    {
        self::add('success', $text);
    }

    public static function error(string $text): void
    {
        self::add('error', $text);
    }

    /**
     * Забирает и очищает накопленные сообщения.
     *
     * @return list<array{type: string, text: string}>
     */
    public static function pull(): array
    {
        $messages = $_SESSION[self::KEY] ?? [];
        unset($_SESSION[self::KEY]);

        return $messages;
    }

    private static function add(string $type, string $text): void
    {
        $_SESSION[self::KEY][] = ['type' => $type, 'text' => $text];
    }
}
