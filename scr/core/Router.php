<?php
namespace App\Core;

final class Router
{
    public static function getRoute(): string
    {
        return $_GET['r'] ?? 'dashboard';
    }
}
