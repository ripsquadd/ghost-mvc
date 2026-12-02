<?php

namespace Src;

class Session
{
    public static function set(string $name, mixed $value): void
    {
        $_SESSION[$name] = $value;
    }

    public static function get(string $name, mixed $default = null): mixed
    {
        return $_SESSION[$name] ?? $default;
    }

    public static function clear(string $name): void
    {
        unset($_SESSION[$name]);
    }
}