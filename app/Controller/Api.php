<?php

namespace Controller;

use Model\Post;
use Src\Request;
use Src\Response;

class Api
{
    public function index(): string
    {
        $posts = Post::all()->toArray();
        return Response::json($posts);
    }

    public function echo(Request $request): string
    {
        return Response::json($request->all());
    }
}
