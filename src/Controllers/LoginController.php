<?php
namespace App\Controllers;
require_once __DIR__ . '/../config/config.php';

use App\Models\Usuario;

class LoginController {
    public function index() {
        include __DIR__ . '/../../resources/views/login.php';
    }

    public function entrar() {
        global $pdo;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            $usuarioModel = new Usuario($pdo);
            $usuario = $usuarioModel->autenticar($email, $senha);

            if ($usuario) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['perfil_id'] = $usuario['perfil_id'];
                $_SESSION['id_empresa'] = $usuario['id_empresa'];
                
                if ($usuario['perfil_id'] == 1) {
                    header('Location: index.php?url=dashboard');
                } else {
                    header('Location: index.php?url=dashboard_empresa');
                }
                exit;
            } else {
                $erro = "Credenciais inválidas!";
            }
        }
        
        include __DIR__ . '/../../resources/views/login.php';
    }
}

?>
