<?php
class Router {
    public function run() {
        $url = $_GET['url'] ?? 'login';
        $controllerName = ucfirst($url) . 'Controller';
        $file = 'Controllers/' . $controllerName . '.php';

        if (file_exists($file)) {
            require_once $file;
            $controller = new $controllerName();
            $controller->index();
        } else {
            echo 'Página não encontrada.';
        }
    }
}
?>
