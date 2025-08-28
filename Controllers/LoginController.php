<?php

require_once __DIR__ . '/../config/config.php';

class LoginController {
    // Exemplo de processamento do login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            // Busque o usuário no banco
            global $pdo; // Adicione esta linha se $pdo não estiver no escopo
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                // LOGIN OK: Salve os dados na sessão
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['perfil_id'] = $usuario['perfil_id'];
                $_SESSION['id_empresa'] = $usuario['id_empresa'];
                // ... outros dados

                // Redireciona para o dashboard
                header('Location: index.php?url=dashboard');
                exit;
            } else {
                $erro = "Usuário ou senha inválidos!";
            }
        }
        include __DIR__ . '/../Views/login.php';
    }

    public function form() {
        include __DIR__ . '/../Views/login.php';
    }
}

?>
