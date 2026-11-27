<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Минимальный роутер. Параметры вида {id} принимают только цифры
 * и передаются в обработчик как int после объекта Request.
 */
final class Router
{
    /** @var list<array{method: string, regex: string, handler: callable}> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /** Возвращает HTML для вывода. */
    public function dispatch(Request $request): string
    {
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $request->path(), $matches)) {
                continue;
            }

            $pathMatched = true;
            if ($route['method'] !== $request->method()) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[] = (int) $value;
                }
            }

            return ($route['handler'])($request, ...$params);
        }

        if ($pathMatched) {
            Response::abort(405, 'Метод не поддерживается.');
        }

        Response::abort(404, 'Страница не найдена.');
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $path);

        $this->routes[] = [
            'method'  => $method,
            'regex'   => '#^' . $regex . '$#',
            'handler' => $handler,
        ];
    }
}
