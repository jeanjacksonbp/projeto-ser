<?php
require_once __DIR__ . '/../Models/Empresa.php';
require_once __DIR__ . '/../Models/Usuario.php';

class DashboardController {
    public function index() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?url=login');
            exit;
        }

        global $pdo;

        $empresaModel = new Empresa($pdo);
        $usuarioModel = new Usuario($pdo);

        $totalEmpresas = $empresaModel->contar();
        $totalUsuariosAtivos = $usuarioModel->contarAtivos();

        include __DIR__ . '/../Views/dashboard.php';
    }
}
?>
