<?php

namespace Middlewares;

use Exception;
use Src\Auth\Auth;
use Src\Request;

class CSRFMiddleware
{
    public function handle(Request $request): void
    {
        if ($request->method !== 'POST') {
            return;
        }

        if (!Auth::checkCSRF($request->get('csrf_token'))) {
            http_response_code(419);
            throw new Exception('Ошибка безопасности: недействительный CSRF-токен');
        }
    }
}