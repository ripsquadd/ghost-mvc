<?php

namespace Src;

use Error;
use FastRoute\RouteCollector;
use FastRoute\RouteParser\Std;
use FastRoute\DataGenerator\MarkBased;
use FastRoute\Dispatcher\MarkBased as Dispatcher;
use Src\Exceptions\RedirectException;

class Route
{
    private static array $routes = [];
    private static array $groupStack = [];
    private static int $lastIndex = -1;
    private string $prefix = '';

    // Регистрация маршрута
    public static function add(string|array $httpMethod, string $route, array $action): self
    {
        $groupPrefix = implode('', self::$groupStack);
        $fullRoute = '/' . trim($groupPrefix . '/' . trim($route, '/'), '/');
        if ($fullRoute !== '/') {
            $fullRoute = rtrim($fullRoute, '/');
        }

        self::$routes[] = [
            'method' => $httpMethod,
            'route' => $fullRoute,
            'action' => $action,
            'middlewares' => [],
        ];
        self::$lastIndex = array_key_last(self::$routes);

        return new self();
    }

    // Группировка маршрутов с общим префиксом
    public static function group(string $prefix, callable $callback): void
    {
        self::$groupStack[] = '/' . trim($prefix, '/');
        $callback();
        array_pop(self::$groupStack);
    }

    // Привязка посредников к последнему добавленному маршруту
    public function middleware(string ...$middlewares): self
    {
        if (self::$lastIndex >= 0) {
            array_push(self::$routes[self::$lastIndex]['middlewares'], ...$middlewares);
        }
        return $this;
    }

    public function setPrefix(string $value = ''): self
    {
        $this->prefix = $value;
        return $this;
    }

    public function getUrl(string $url): string
    {
        return $this->prefix . '/' . ltrim($url, '/');
    }

    public function redirect(string $url): never
    {
        throw new RedirectException($this->getUrl($url));
    }


    public function start(): void
    {
        $httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0];
        $uri = rawurldecode($uri);

        if ($this->prefix !== '' && str_starts_with($uri, $this->prefix)) {
            $uri = substr($uri, strlen($this->prefix));
        }
        $uri = '/' . trim($uri, '/');

        // Наполняем коллектор FastRoute
        $collector = new RouteCollector(new Std(), new MarkBased());
        foreach (self::$routes as $index => $item) {
            $collector->addRoute($item['method'], $item['route'], $index);
        }

        $dispatcher = new Dispatcher($collector->getData());
        $routeInfo = $dispatcher->dispatch($httpMethod, $uri);

        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                http_response_code(404);
                throw new Error("Маршрут '{$uri}' не найден (404)");

            case Dispatcher::METHOD_NOT_ALLOWED:
                http_response_code(405);
                throw new Error("HTTP-метод '{$httpMethod}' не поддерживается (405)");

            case Dispatcher::FOUND:
                $routeData = self::$routes[$routeInfo[1]];
                $vars = array_values($routeInfo[2]);

                // Запускаем посредников и передаем объект Request в контроллер
                $request = $this->runMiddlewares($routeData['middlewares']);
                $vars[] = $request;

                [$class, $action] = $routeData['action'];
                $response = (new $class())->$action(...$vars);
                echo $response;
                break;
        }
    }

    private function runMiddlewares(array $middlewares): Request
    {
        $request = new Request();
        $appMiddleware = app()->settings->app['routeAppMiddleware'] ?? [];
        $routeMiddleware = app()->settings->app['routeMiddleware'] ?? [];

        // 1. Сначала запускаем глобальные middleware
        foreach ($appMiddleware as $name => $class) {
            [$mwName, $param] = array_pad(explode(':', $name, 2), 2, null);
            $result = (new $class())->handle($request, $param);
            if ($result instanceof Request) {
                $request = $result;
            }
        }

        // 2. Затем запускаем middleware конкретного маршрута
        foreach ($middlewares as $middleware) {
            [$name, $param] = array_pad(explode(':', $middleware, 2), 2, null);
            if (isset($routeMiddleware[$name])) {
                $result = (new $routeMiddleware[$name]())->handle($request, $param);
                if ($result instanceof Request) {
                    $request = $result;
                }
            }
        }

        return $request;
    }
}
