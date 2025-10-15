<?php
namespace App\Core;

class View
{
    public static function layoutInclude(string $layoutFile): void
    {
        $layoutPath = __DIR__ . '/../../resources/views/layouts/' . $layoutFile;
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            throw new \Exception("Layout file not found: " . $layoutPath);
        }
    }

    public static function make(string $viewPath, array $data = []): void
    {
        extract($data);
        $fullPath = __DIR__ . '/../../resources/views/' . $viewPath . '.php';
        
        if (file_exists($fullPath)) {
            include $fullPath;
        } else {
            throw new \Exception("View file not found: " . $fullPath);
        }
    }

    public static function render(string $viewPath, array $data = []): void
    {
        self::make($viewPath, $data);
    }
}

