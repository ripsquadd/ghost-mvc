<?php

namespace Middlewares;

use Src\Request;

class JSONMiddleware
{
    public function handle(Request $request): Request
    {
        if ($request->method === 'GET') {
            return $request;
        }

        $rawInput = file_get_contents('php://input');
        if (!empty($rawInput)) {
            $data = json_decode($rawInput, true);
            if (is_array($data)) {
                foreach ($data as $key => $value) {
                    $request->set($key, $value);
                }
            }
        }

        return $request;
    }
}
