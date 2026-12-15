<?php

namespace Providers;

use Src\Provider\AbstractProvider;
use Src\Route;

class RouteProvider extends AbstractProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $route = (new Route())->setPrefix($this->app->settings->getRootPath());
        $this->app->bind('route', $route);

        if ($this->checkPrefix('/api')) {
            // Для API отключаем CSRF-проверку, так как используются токены, а не сессии
            $this->app->settings->removeAppMiddleware('csrf');

            Route::group('/api', function () {
                require_once dirname(__DIR__, 2) . $this->app->settings->getRoutePath() . '/api.php';
            });
            return;
        }

        // Для обычных веб-страниц отключаем парсинг JSON-тела запроса
        $this->app->settings->removeAppMiddleware('json');
        require_once dirname(__DIR__, 2) . $this->app->settings->getRoutePath() . '/web.php';
    }

    private function getUri(): string
    {
        $uri = explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0];
        $root = $this->app->settings->getRootPath();

        if ($root !== '' && str_starts_with($uri, $root)) {
            $uri = substr($uri, strlen($root));
        }

        return '/' . ltrim($uri, '/');
    }

    private function checkPrefix(string $prefix): bool
    {
        return str_starts_with($this->getUri(), $prefix);
    }
}
