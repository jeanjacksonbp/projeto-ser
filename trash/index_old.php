<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/core/bootstrap.php';

use App\Controllers\DashboardController;
use App\Controllers\DashboardEmpresaController;
use App\Controllers\UsuarioController;
use App\Controllers\EmpresaController;
use App\Controllers\LoginController;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$url = $_GET['url'] ?? 'dashboard';

// Rotas públicas
$publicas = ['login', 'login/entrar', 'login/recuperar'];

// 1. Checagem de login primeiro!
if (!isset($_SESSION['usuario_id']) && !in_array($url, $publicas)) {
    header('Location: index.php?url=login');
    exit;
}

// 2. Divisor de dashboard só para usuários logados
if (isset($_SESSION['usuario_id'])) {
    if ($url === 'dashboard' && $_SESSION['perfil_id'] != 1) {
        header('Location: index.php?url=dashboard_empresa');
        exit;
    }
    if ($url === 'dashboard_empresa' && $_SESSION['perfil_id'] == 1) {
        header('Location: index.php?url=dashboard');
        exit;
    }
}

// Roteamento
if ($url === 'login') {
    $controller = new LoginController();
    $controller->index();
} elseif ($url === 'login/entrar') {
    $controller = new LoginController();
    $controller->entrar();
} elseif ($url === 'logout') {
    session_destroy();
    header('Location: index.php?url=login');
    exit;
} elseif ($url === 'dashboard') {
    $controller = new DashboardController();
    $controller->index();
} elseif ($url === 'dashboard_empresa') {
    $controller = new DashboardEmpresaController();
    $controller->index();
} elseif ($url === 'usuarios') {
    $controller = new UsuarioController($pdo);
    $controller->listar();
} elseif ($url === 'usuarios/cadastrar') {
    $controller = new UsuarioController($pdo);
    $controller->cadastrar();
} elseif ($url === 'usuarios/editar') {
    $controller = new UsuarioController($pdo);
    $controller->editar();
} elseif ($url === 'empresas') {
    $controller = new EmpresaController($pdo);
    $controller->listar();
} elseif ($url === 'empresas/cadastrar') {
    $controller = new EmpresaController($pdo);
    $controller->cadastrar();
} elseif ($url === 'empresas/editar') {
    $controller = new EmpresaController($pdo);
    $controller->editar();
} else {
    echo "Página não encontrada!";
}
