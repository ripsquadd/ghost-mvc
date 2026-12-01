<?php

namespace Src;

use Error;

class Route
{
    private static array $routes = [];
    private static string $prefix = '';

    public static function setPrefix(string $value): void
    {
        self::$prefix = $value;
    }

    public static function add(string $route, array $action): void
    {
        $route = '/' . trim($route, '/');
        if (!array_key_exists($route, self::$routes)) {
            self::$routes[$route] = $action;
        }
    }

    public function start(): void
    {
        // Получаем чистый URI без GET-параметров
        $path = explode('?', $_SERVER['REQUEST_URI'])[0];

        // Отрезаем префикс, если проект в подпапке
        if (self::$prefix !== '' && str_starts_with($path, self::$prefix)) {
            $path = substr($path, strlen(self::$prefix));
        }
        $path = '/' . trim($path, '/');

        if (!array_key_exists($path, self::$routes)) {
            throw new Error("Маршрут '{$path}' не найден");
        }

        [$class, $action] = self::$routes[$path];

        if (!class_exists($class)) {
            throw new Error("Контроллер '{$class}' не существует");
        }

        if (!method_exists($class, $action)) {
            throw new Error("Метод '{$action}' не найден в контроллере '{$class}'");
        }

        // Создаем контроллер, вызываем метод и выводим результат
        $response = (new $class())->$action();
        echo $response;
    }
}