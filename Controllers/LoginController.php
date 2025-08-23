<?php
require_once 'Models/User.php';

class LoginController {
    public function index() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            if ($user->login($_POST['email'], $_POST['senha'])) {
                header('Location: index.php?url=dashboard');
                exit;
            } else {
                $erro = "Login inválido.";
            }
        }
        include 'Views/login.php';
    }
}
?>
