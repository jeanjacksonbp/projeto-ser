<?php
session_start();
require_once __DIR__ . '/config/config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$url = $_GET['url'] ?? 'dashboard';

// Se não estiver logado e não for página pública, redireciona para login
$publicas = ['login', 'login/entrar', 'login/recuperar'];
if (!isset($_SESSION['usuario_id']) && !in_array($url, $publicas)) {
    header('Location: index.php?url=login');
    exit;
}

// Roteamento
if ($url === 'dashboard') {
    require_once __DIR__ . '/Controllers/DashboardController.php';
    $controller = new DashboardController();
    $controller->index();
} elseif (strpos($url, 'empresas') === 0) {
    require_once __DIR__ . '/Controllers/EmpresaController.php';
    $controller = new EmpresaController($pdo);

    if ($url === 'empresas') {
        $controller->listar();
    } elseif ($url === 'empresas/cadastrar') {
        $controller->cadastrar();
    } elseif ($url === 'empresas/editar') {
        $controller->editar();
    } else {
        echo "<div class='container mt-4'><div class='alert alert-danger'>Página não encontrada!</div></div>";
    }
} elseif (strpos($url, 'usuarios') === 0) {
    require_once __DIR__ . '/Controllers/UsuarioController.php';
    $controller = new UsuarioController($pdo);

    if ($url === 'usuarios') {
        $controller->listar();
    } elseif ($url === 'usuarios/cadastrar') {
        $controller->cadastrar();
    } elseif ($url === 'usuarios/editar') {
        $controller->editar();
    } else {
        echo "<div class='container mt-4'><div class='alert alert-danger'>Página não encontrada!</div></div>";
    }
} elseif ($url === 'login') {
    require_once __DIR__ . '/Controllers/LoginController.php';
    $controller = new LoginController($pdo);
   
    $controller->login();
} elseif ($url === 'logout') {
    session_destroy();
    header('Location: index.php?url=login');
    exit;
} else {
    echo "<div class='container mt-4'><h2>Página não encontrada!</h2></div>";
}
