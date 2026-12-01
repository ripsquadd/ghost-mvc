<?php

namespace Src;

use Error;

class Application
{
    private Route $route;

    public function __construct(
        private readonly Settings $settings
    ) {
        $this->route = new Route();
    }

    public function __get(string $key): mixed
    {
        return match ($key) {
            'settings' => $this->settings,
            'route' => $this->route,
            default => throw new Error("Обращение к несуществующему свойству '{$key}'"),
        };
    }

    public function run(): void
    {
        $this->route->setPrefix($this->settings->getRootPath());
        $this->route->start();
    }
}