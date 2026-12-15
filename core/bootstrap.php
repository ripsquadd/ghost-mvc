<?php
declare(strict_types=1);
use Ripsquadd\Validator\Validator;

const DIR_CONFIG = __DIR__ . '/../config';

// Подключаем автозагрузчик Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Подключаем файл с функциями-хелперами (app() и e())
require_once __DIR__ . '/helpers.php';

// Функция загрузки всех конфигурационных файлов
function getConfigs(string $path = DIR_CONFIG): array
{
    $settings = [];
    foreach (scandir($path) as $file) {
        if (str_ends_with($file, '.php')) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $settings[$name] = include "$path/$file";
        }
    }
    return $settings;
}

// Подключаем файл маршрутов
require_once __DIR__ . '/../routes/web.php';
Validator::extend('unique', \Validators\UniqueValidator::class);

$app = new Src\Application(new Src\Settings(getConfigs()));
return $app;
