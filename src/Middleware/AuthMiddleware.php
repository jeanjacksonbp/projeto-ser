<?php
namespace App\Middleware;

class AuthMiddleware {
    public static function check() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?url=login');
            exit;
        }
    }

    public static function checkPermission($requiredPermission) {
        self::check();
        
        $userPermission = $_SESSION['perfil_id'] ?? 0;
        
        if ($userPermission < $requiredPermission) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acesso negado!";
            exit;
        }
    }

    public static function superAdminOnly() {
        self::checkPermission(1);
    }
}
