<?php
namespace App\Core;

class Router {
    private array $routes = [];
    
    public function get(string $path, callable|string $handler): void {
        $this->routes['GET'][$path] = $handler;
    }
    
    public function post(string $path, callable|string $handler): void {
        $this->routes['POST'][$path] = $handler;
    }
    
    public static function getRoute(): string {
        return $_GET['url'] ?? 'dashboard';
    }
    
    public static function dispatch(): void {
        $url = self::getRoute();
        $_GET['url'] = $url;
        require __DIR__ . '/../../index.php';
    }
    
    public function resolve(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            
            if (is_callable($handler)) {
                call_user_func($handler);
            } elseif (is_string($handler)) {
                $this->handleStringRoute($handler);
            }
        } else {
            http_response_code(404);
            echo "404 - Page not found";
        }
    }
    
    private function handleStringRoute(string $handler): void {
        if (strpos($handler, '@') !== false) {
            [$controller, $method] = explode('@', $handler);
            
            if (class_exists($controller)) {
                $instance = new $controller();
                if (method_exists($instance, $method)) {
                    $instance->$method();
                }
            }
        }
    }
}
