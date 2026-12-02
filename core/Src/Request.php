<?php

namespace Src;

use Error;

class Request
{
    protected array $body;
    public readonly string $method;
    public readonly array $headers;

    public function __construct()
    {
        $this->body = $_REQUEST;
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->headers = function_exists('getallheaders') ? (getallheaders() ?: []) : [];
    }

    public function all(): array
    {
        return $this->body + $this->files();
    }

    public function set(string $field, mixed $value): void
    {
        $this->body[$field] = $value;
    }

    public function get(string $field, mixed $default = null): mixed
    {
        return $this->body[$field] ?? $default;
    }

    public function files(): array
    {
        return $_FILES;
    }

    public function __get(string $key): mixed
    {
        if (array_key_exists($key, $this->body)) {
            return $this->body[$key];
        }
        throw new Error("Поле '{$key}' отсутствует в запросе");
    }
}