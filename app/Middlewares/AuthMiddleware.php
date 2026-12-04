<?php

namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class AuthMiddleware
{
    public function handle(Request $request, ?string $param = null): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }
    }
}