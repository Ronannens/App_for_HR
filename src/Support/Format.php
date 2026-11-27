<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;

/**
 * Форматирование значений для вывода. В БД лежат «сырые» значения,
 * маски и локализация применяются только здесь.
 */
final class Format
{
    /** Экранирование для HTML. */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** 4510123456 -> 4510 123456 */
    public static function passport(string $digits): string
    {
        if (!preg_match('/^(\d{4})(\d{6})$/', $digits, $m)) {
            return $digits;
        }

        return $m[1] . ' ' . $m[2];
    }

    /** 79161234567 -> +7 (916) 123-45-67 */
    public static function phone(string $digits): string
    {
        if (!preg_match('/^(\d)(\d{3})(\d{3})(\d{2})(\d{2})$/', $digits, $m)) {
            return $digits;
        }

        return sprintf('+%s (%s) %s-%s-%s', $m[1], $m[2], $m[3], $m[4], $m[5]);
    }

    /** 2015-09-01 -> 01.09.2015 */
    public static function date(?string $iso): string
    {
        if ($iso === null || $iso === '') {
            return '';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $iso);

        return $date ? $date->format('d.m.Y') : $iso;
    }

    /** 85000 -> 85 000 ₽ (неразрывные пробелы) */
    public static function money(int $rubles): string
    {
        return number_format($rubles, 0, ',', "\u{00A0}") . "\u{00A0}₽";
    }

    /** Ключ для поиска без учёта регистра и без различия «е»/«ё». */
    public static function searchKey(?string $value): string
    {
        $value = mb_strtolower(trim((string) $value), 'UTF-8');

        return str_replace('ё', 'е', $value);
    }
}
