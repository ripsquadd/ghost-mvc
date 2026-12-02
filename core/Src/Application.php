<?php

namespace Src;

use Error;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

class Application
{
    private Route $route;
    private Capsule $dbManager;

    public function __construct(
        private readonly Settings $settings
    ) {
        $this->route = new Route();
        $this->dbManager = new Capsule();
        $this->dbRun();
    }

    public function __get(string $key): mixed
    {
        return match ($key) {
            'settings' => $this->settings,
            'route' => $this->route,
            default => throw new Error("Обращение к несуществующему свойству '{$key}'"),
        };
    }
    private function dbRun(): void
    {
        $this->dbManager->addConnection($this->settings->getDbSetting());
        $this->dbManager->setEventDispatcher(new Dispatcher(new Container()));
        $this->dbManager->setAsGlobal();
        $this->dbManager->bootEloquent();
    }
    public function run(): void
    {
        $this->route->setPrefix($this->settings->getRootPath());
        $this->route->start();
    }
}