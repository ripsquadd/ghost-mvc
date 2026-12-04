<?php

namespace Src;

use Error;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;
use Src\Auth\Auth;

class Application
{
    private Route $route;
    private Capsule $dbManager;
    private Auth $auth;

    public function __construct(
        private readonly Settings $settings
    ) {
        $this->route = new Route();
        $this->dbManager = new Capsule();
        $this->auth = new $this->settings->app['auth']();
        $this->dbRun();
        $this->auth::init(new $this->settings->app['identity']());
    }

    public function __get(string $key): mixed
    {
        return match ($key) {
            'settings' => $this->settings,
            'route' => $this->route,
            'auth' => $this->auth,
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