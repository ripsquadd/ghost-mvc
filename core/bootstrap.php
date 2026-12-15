<?php
declare(strict_types=1);
use Ripsquadd\Validator\Validator;

// Подключаем автозагрузчик Composer
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/helpers.php';

Validator::extend('unique', \Validators\UniqueValidator::class);

$app = new Src\Application(require __DIR__ . '/../config/app.php');

return $app;

