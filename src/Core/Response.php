<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Редирект и страницы ошибок.
 */
final class Response
{
    /** Перенаправление после POST (303 — браузер повторит запрос методом GET). */
    public static function redirect(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }

    public static function abort(int $code, string $message): never
    {
        http_response_code($code);
        echo View::render('errors/error', [
            'title'   => 'Ошибка ' . $code,
            'code'    => $code,
            'message' => $message,
        ]);
        exit;
    }
}
