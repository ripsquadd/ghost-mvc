<?php

namespace Controller;

use Model\Post;
use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;
use Ripsquadd\Validator\Validator;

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
        return new View('site.hello', ['message' => 'Добро пожаловать в закрытый раздел ghost MVC!']);
    }

    public function signup(Request $request): View
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required'],
                'login' => ['required', 'unique:users,login'],
                'password' => ['required'],
            ], [
                'required' => 'Поле :field пусто',
                'unique' => 'Поле :field должно быть уникально',
            ]);

            if ($validator->fails()) {
                return new View('site.signup', [
                    'errors' => $validator->errors(),
                ]);
            }

            if (User::create($request->all())) {
                app()->route->redirect('/login');
            }
        }

        return new View('site.signup');
    }


    public function login(Request $request): View
    {
        if ($request->method === 'GET') {
            return new View('site.login');
        }

        if (Auth::attempt($request->all())) {
            app()->route->redirect('/hello');
        }

        return new View('site.login', ['message' => 'Неправильные логин или пароль']);
    }

    public function logout(): never
    {
        Auth::logout();
        app()->route->redirect('/login');
    }
}