<?php
declare(strict_types=1);

// Carrega o autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Carrega configurações
require_once __DIR__ . '/../bootstrap/app.php';

$pdo = $pdo ?? ($GLOBALS['pdo'] ?? null);
if (!$pdo instanceof PDO) { 
    http_response_code(500); 
    die('PDO não inicializado.'); 
}

// Importa os controllers e middleware necessários
use App\Core\Router;
use App\Controllers\LoginController;
use App\Controllers\DashboardController;
use App\Controllers\DashboardEmpresaController;
use App\Controllers\UsuarioController;
use App\Controllers\EmpresaController;
use App\Middleware\AuthMiddleware;

// Inicia sessão se não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtém a rota da URL
$url = $_GET['url'] ?? 'dashboard';

// Rotas públicas (não precisam de login)
$publicas = ['login', 'login/entrar', 'login/recuperar'];

// Checagem de login
if (!isset($_SESSION['usuario_id']) && !in_array($url, $publicas)) {
    header('Location: /ser/public/index.php?url=login');
    exit;
}

// Divisor de dashboard para usuários logados
if (isset($_SESSION['usuario_id'])) {
    if ($url === 'dashboard' && $_SESSION['perfil_id'] != 1) {
        header('Location: /ser/public/index.php?url=dashboard_empresa');
        exit;
    }
    if ($url === 'dashboard_empresa' && $_SESSION['perfil_id'] == 1) {
        header('Location: /ser/public/index.php?url=dashboard');
        exit;
    }
}

// Roteamento
switch ($url) {
    case 'login':
        $controller = new LoginController($pdo);
        $controller->index();
        break;
        
    case 'login/entrar':
        $controller = new LoginController($pdo);
        $controller->entrar();
        break;
        
    case 'logout':
        session_destroy();
        header('Location: /ser/public/index.php?url=login');
        exit;
        
    case 'dashboard':
        $controller = new DashboardController($pdo);
        $controller->index();
        break;
        
    case 'dashboard_empresa':
        $controller = new DashboardEmpresaController($pdo);
        $controller->index();
        break;
        
    case 'usuarios':
        AuthMiddleware::superAdminOnly();
        $controller = new UsuarioController($pdo);
        $controller->listar();
        break;
        
    case 'usuarios/cadastrar':
        AuthMiddleware::superAdminOnly();
        $controller = new UsuarioController($pdo);
        $controller->cadastrar();
        break;
        
    case 'usuarios/editar':
        AuthMiddleware::superAdminOnly();
        $controller = new UsuarioController($pdo);
        $controller->editar();
        break;
        
    case 'empresas':
        AuthMiddleware::superAdminOnly();
        $controller = new EmpresaController($pdo);
        $controller->listar();
        break;
        
    case 'empresas/cadastrar':
        AuthMiddleware::superAdminOnly();
        $controller = new EmpresaController($pdo);
        $controller->cadastrar();
        break;
        
    case 'empresas/editar':
        AuthMiddleware::superAdminOnly();
        $controller = new EmpresaController($pdo);
        $controller->editar();
        break;
        
    default:
        http_response_code(404);
        echo "Página não encontrada!";
}
