<?php
namespace App\Controllers;

use App\Core\View;
use App\Models\User;
use PDO;

class UsersController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void {
        $sql = "SELECT u.*, GROUP_CONCAT(r.slug) AS roles
                FROM users u
                LEFT JOIN user_roles ur ON ur.user_id=u.id
                LEFT JOIN roles r ON r.id=ur.role_id
                GROUP BY u.id ORDER BY u.id DESC";
        $users = $this->pdo->query($sql)->fetchAll();
        View::make('users/index', compact('users'));
    }

    public function createForm(): void {
        $roles = $this->pdo->query("SELECT * FROM roles ORDER BY id")->fetchAll();
        View::make('users/create', compact('roles'));
    }

    public function store(): void {
        if (!\csrf_check($_POST['csrf'] ?? null)) { http_response_code(400); die('CSRF inválido.'); }
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $roles = $_POST['roles'] ?? ['user'];

        if ($name==='' || $email==='' || $pass==='') {
            $_SESSION['flash_error'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /ser/?r=users.create'); exit;
        }

        try {
            User::create($this->pdo, $name, $email, $pass, $roles);
            $_SESSION['flash_success'] = 'Usuário criado com sucesso.';
            header('Location: /ser/?r=users.index'); exit;
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['flash_error'] = 'Erro ao criar usuário (e-mail duplicado?).';
            header('Location: /ser/?r=users.create'); exit;
        }
    }
}

include __DIR__ . '/../../resources/views/dashboard.php';
