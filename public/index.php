<?php

declare(strict_types=1);

/**
 * Точка входа (front controller).
 * Запуск: php -S localhost:8000 -t public
 */

require __DIR__ . '/../src/autoload.php';

use App\Controllers\EmployeeController;

try {
    echo (new EmployeeController())->index();
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Ошибка: ' . $e->getMessage();
}
