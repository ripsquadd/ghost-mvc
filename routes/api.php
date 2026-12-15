<?php

use Src\Route;

Route::add('GET', '/posts', [Controller\Api::class, 'index']);
Route::add('POST', '/echo', [Controller\Api::class, 'echo']);
