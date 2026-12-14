<?php

if (!function_exists('app')) {
    function app(): Src\Application
    {
        global $app;
        return $app;
    }
}