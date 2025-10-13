<?php
namespace App\Core;

final class View
{
    public static function make(string $path, array $data = []): void
    {
        // ex.: 'users/index' => resources/views/users/index.php
        $full = dirname(__DIR__, 2) . '/resources/views/' . $path . '.php';
        if (!is_file($full)) {
            http_response_code(500);
            die("View não encontrada: {$path}");
        }
        extract($data, EXTR_SKIP);
        include $full;
    }

    public static function include(string $relativePath): void
    {
        $full = dirname(__DIR__, 2) . '/resources/views/' . $relativePath;
        if (!is_file($full)) {
            http_response_code(500);
            die("Include não encontrado: {$relativePath}");
        }
        include $full;
    }

    public static function layoutInclude(string $name): void
    {
        self::include('layouts/' . ltrim($name, '/'));
    }
}
