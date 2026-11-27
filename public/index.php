<?php

declare(strict_types=1);

/**
 * Точка входа (front controller) и маршруты.
 * Запуск: php -S localhost:8000 -t public
 */

require __DIR__ . '/../src/autoload.php';

use App\Controllers\EmployeeController;
use App\Core\Config;
use App\Core\Request;
use App\Core\Router;

foreach (['pdo_sqlite', 'mbstring'] as $extension) {
    if (!extension_loaded($extension)) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        exit("Не включено расширение PHP: {$extension}");
    }
}

date_default_timezone_set((string) Config::get('timezone', 'UTC'));

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

try {
    $employees = new EmployeeController();

    $router = new Router();
    $router->get('/', [$employees, 'index']);
    $router->get('/employees/create', [$employees, 'create']);
    $router->post('/employees', [$employees, 'store']);
    $router->get('/employees/{id}/edit', [$employees, 'edit']);
    $router->post('/employees/{id}', [$employees, 'update']);
    $router->post('/employees/{id}/fire', [$employees, 'fire']);

    echo $router->dispatch(Request::capture());
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Ошибка: ' . $e->getMessage();
}
