<?php
class DashboardController {
    public function index() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?url=login');
            exit;
        }
        include 'Views/dashboard.php';
    }
}
?>
