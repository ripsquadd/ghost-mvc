<?php

namespace Controller;

use Model\Post;
use Src\View;

class Site
{
    public function index(): string
    {
        $posts = Post::all();
        return new View('site.post', ['posts' => $posts]);
    }

    public function hello(): View
    {
        // Можем вернуть объект View напрямую благодаря магическому методу __toString()
        return new View('site.hello', ['message' => 'Главная страница ghost MVC работает!']);
    }
}