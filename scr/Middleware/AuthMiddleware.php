<?php
namespace App\Middleware;

final class AuthMiddleware
{
    public static function requireLogin(): void {
        if (!\is_logged()) { header('Location: /ser/?r=login'); exit; }
    }
    public static function requireRole(string $role): void {
        self::requireLogin();
        if (!\has_role($role)) { http_response_code(403); die('Acesso negado.'); }
    }
}
