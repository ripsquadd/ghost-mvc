<?php
declare(strict_types=1);
error_reporting(E_ALL & ~E_DEPRECATED); // костыль для разницы версий composer
use Src\Exceptions\RedirectException;
session_start();

try {
    // Загружаем экземпляр приложения и запускаем его
    $app = require_once __DIR__ . '/../core/bootstrap.php';
    $app->run();

} catch (RedirectException $e) {
    header('Location: ' . $e->url);
    exit();
} catch  (\Throwable $exception) {
    http_response_code(500);
    echo '<pre>';
    echo "Ошибка: " . $exception->getMessage() . "\n";
    echo $exception->getTraceAsString();
    echo '</pre>';
}