<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController; // crie se ainda não tiver
use App\Controllers\UsersController;
use App\Middleware\AuthMiddleware;

// $pdo vem de bootstrap/app.php carregado via autoload "files"
global $pdo;

$r = Router::getRoute();

switch ($r) {
    case 'login':
        (new AuthController($pdo))->showLogin(); break;
    case 'login.post':
        (new AuthController($pdo))->login(); break;
    case 'logout':
        (new AuthController($pdo))->logout(); break;

    case 'dashboard':
        AuthMiddleware::requireLogin();
        // Exemplo mínimo se não tem ainda:
        if (!class_exists(DashboardController::class)) {
            echo "<h2>Dashboard</h2>"; break;
        }
        (new DashboardController($pdo))->index(); break;

    case 'users.index':
        AuthMiddleware::requireRole('admin');
        (new UsersController($pdo))->index(); break;

    case 'users.create':
        AuthMiddleware::requireRole('admin');
        (new UsersController($pdo))->createForm(); break;

    case 'users.store':
        AuthMiddleware::requireRole('admin');
        (new UsersController($pdo))->store(); break;

    default:
        http_response_code(404); echo '404';
}
