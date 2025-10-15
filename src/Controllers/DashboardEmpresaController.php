<?php
namespace App\Controllers;

class DashboardEmpresaController {
    public function index() {
        if ($_SESSION['perfil_id'] == 1) {
            header('Location: index.php?url=dashboard');
            exit;
        }
        include __DIR__ . '/../../resources/views/dashboard/empresa.php';
    }
}