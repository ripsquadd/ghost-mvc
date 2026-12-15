<?php

namespace Src;

use Error;

class Settings
{
    public function __construct(
        private array $settings = []
    ) {}

    public function __get(string $key): mixed
    {
        if (array_key_exists($key, $this->settings)) {
            return $this->settings[$key];
        }
        throw new Error("Свойство '{$key}' не найдено в настройках");
    }

    public function getRootPath(): string
    {
        return !empty($this->path['root']) ? '/' . trim($this->path['root'], '/') : '';
    }

    public function getViewsPath(): string
    {
        return '/' . trim($this->path['views'] ?? 'views', '/');
    }

    public function getRoutePath(): string
    {
        return '/' . trim($this->path['routes'] ?? 'routes', '/');
    }

    public function getDbSetting(): array
    {
        return $this->db ?? [];
    }

    public function getAuthClassName(): string
    {
        return $this->app['auth'] ?? '';
    }

    public function getIdentityClassName(): string
    {
        return $this->app['identity'] ?? '';
    }

    public function removeAppMiddleware(string $key): void
    {
        unset($this->settings['app']['routeAppMiddleware'][$key]);
    }
}
