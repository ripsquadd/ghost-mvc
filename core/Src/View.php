<?php

namespace Src;

use Exception;

class View
{
    private string $layout = '/layouts/main.php';

    public function __construct(
        private readonly string $view = '',
        private readonly array $data = []
    ) {}

    private function getRoot(): string
    {
        global $app;
        return dirname(__DIR__, 2) . $app->settings->getViewsPath();
    }

    private function getPathToMain(): string
    {
        return $this->getRoot() . $this->layout;
    }

    private function getPathToView(string $view): string
    {
        $view = str_replace('.', '/', $view);
        return $this->getRoot() . "/$view.php";
    }

    public function render(string $view = '', array $data = []): string
    {
        $viewName = $view ?: $this->view;
        $viewData = $data ?: $this->data;
        $path = $this->getPathToView($viewName);

        if (!file_exists($this->getPathToMain()) || !file_exists($path)) {
            throw new Exception("Шаблон '{$viewName}' или основной макет не найден");
        }

        // Распаковываем массив данных в переменные
        extract($viewData, EXTR_SKIP);

        // Собираем внутренний шаблон в буфер
        ob_start();
        require $path;
        $content = ob_get_clean();

        // Собираем общий макет с подставленным $content
        ob_start();
        require $this->getPathToMain();
        return ob_get_clean();
    }

    public function __toString(): string
    {
        return $this->render($this->view, $this->data);
    }
}