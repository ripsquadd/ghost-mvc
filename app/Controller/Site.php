<?php

namespace Controller;

use Src\View;

class Site
{
    public function index(): string
    {
        $view = new View();
        return $view->render('site.hello', ['message' => 'Главная страница ghost MVC работает!']);
    }

    public function hello(): View
    {
        // Можем вернуть объект View напрямую благодаря магическому методу __toString()
        return new View('site.hello', ['message' => 'Страница /hello работает!']);
    }
}