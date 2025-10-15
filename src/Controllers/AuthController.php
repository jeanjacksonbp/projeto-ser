<?php
namespace App\Controllers;

use PDO;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function __construct(private PDO $pdo) {}

    public function showLogin(): void
    {
        // troque pelo caminho da sua view real
        View::make('auth/login');
    }

    public function login(): void
    {
        if (!\csrf_check($_POST['csrf'] ?? null)) {
            http_response_code(400); die('CSRF inválido.');
        }
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $u = User::findByEmail($this->pdo, $email);
        if (!$u || !password_verify($pass, $u['password_hash']) || $u['status'] !== 'active') {
            $_SESSION['flash_error'] = 'Credenciais inválidas ou usuário bloqueado.';
            header('Location: /ser/?r=login'); exit;
        }

        $roles = User::roles($this->pdo, (int)$u['id']);
        $_SESSION['auth_user'] = [
            'id'    => (int)$u['id'],
            'name'  => $u['name'],
            'email' => $u['email'],
            'roles' => $roles,
        ];

        $this->pdo->prepare("UPDATE users SET last_login_at=NOW() WHERE id=?")->execute([$u['id']]);

        header('Location: /ser/?r=dashboard'); exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $p['path'],$p['domain'],$p['secure'],$p['httponly']);
        }
        session_destroy();
        header('Location: /ser/?r=login'); exit;
    }
}

// From:
// include __DIR__ . '/../resources/views/dashboard.php';

// To:
include __DIR__ . '/../../resources/views/dashboard.php';
