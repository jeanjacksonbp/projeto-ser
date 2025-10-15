<?php
namespace App\Controllers;

use App\Models\Empresa;

class EmpresaController {
    private $empresa;

    public function __construct($pdo) {
        $this->empresa = new Empresa($pdo);
    }

    public function listar() {
        if ($_SESSION['perfil_id'] != 1) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acesso negado!";
            exit;
        }
        
        $empresas = $this->empresa->listar();
        include __DIR__ . '/../../resources/views/empresas/listar.php';
    }

    public function cadastrar() {
        if ($_SESSION['perfil_id'] != 1) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acesso negado!";
            exit;
        }
        
        include __DIR__ . '/../../resources/views/empresas/cadastrar.php';
    }

    public function editar() {
        if ($_SESSION['perfil_id'] != 1) {
            header('HTTP/1.1 403 Forbidden');
            echo "Acesso negado!";
            exit;
        }
        
        include __DIR__ . '/../../resources/views/empresas/editar.php';
    }
}

include __DIR__ . '/../../resources/views/dashboard.php';