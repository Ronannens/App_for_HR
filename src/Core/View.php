<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Рендер шаблонов из папки views/ внутри общего layout.
 */
final class View
{
    private const VIEWS_DIR = __DIR__ . '/../../views';

    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        $content = self::capture($template, $data);

        return self::capture($layout, $data + ['content' => $content]);
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function capture(string $template, array $data): string
    {
        $file = self::VIEWS_DIR . '/' . $template . '.php';

        if (!is_file($file)) {
            throw new RuntimeException("Шаблон не найден: {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
