<?php
declare(strict_types=1);

// NÃO coloque namespace aqui. E não requira autoload de novo.

// Carrega variáveis de ambiente
function loadEnv($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception("Arquivo .env não encontrado: " . $filePath);
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value);
            putenv(trim($name) . '=' . trim($value));
        }
    }
}

// Carrega .env
loadEnv(__DIR__ . '/../.env');

// Configuração do banco de dados
$dsn = "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_DATABASE']};charset=utf8";
$username = $_ENV['DB_USERNAME'] ?? '';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    // Torna PDO globalmente disponível
    $GLOBALS['pdo'] = $pdo;
} catch (PDOException $e) {
    die('Erro de conexão: ' . $e->getMessage());
}

// Define constantes
if (!defined('BASE_URL')) {
    define('BASE_URL', $_ENV['APP_URL'] ?? 'http://localhost/ser');
}

/** Helpers **/
function auth_user(): ?array { return $_SESSION['auth_user'] ?? null; }
function is_logged(): bool { return isset($_SESSION['auth_user']); }
function has_role(string $slug): bool {
    return is_logged() && in_array($slug, $_SESSION['auth_user']['roles'] ?? [], true);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check(?string $t): bool {
    return isset($_SESSION['csrf']) && is_string($t) && hash_equals($_SESSION['csrf'], $t);
}
