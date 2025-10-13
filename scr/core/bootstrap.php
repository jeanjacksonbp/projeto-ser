<?php
// core/bootstrap.php
declare(strict_types=1);

// Carrega as variáveis do arquivo .env
function loadEnv($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception("Arquivo .env não encontrado: " . $filePath);
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue; // Ignora comentários
        }
        
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
        putenv(trim($name) . '=' . trim($value));
    }
}

// Carrega o arquivo .env
loadEnv(__DIR__ . '/../.env');

// Configuração da base de dados usando as variáveis carregadas
$dsn = "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_DATABASE']};charset=utf8";
$username = $_ENV['DB_USERNAME'] ?? '';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('Erro de conexão: ' . $e->getMessage());
}

// Definir URL base
if (!defined('BASE_URL')) {
    define('BASE_URL', $_ENV['APP_URL'] ?? 'http://localhost/ser');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se ainda não tem login real, habilite um user de teste:
if (!isset($_SESSION['user_id'])) {
  $_SESSION['user_id'] = 1; // TODO: remover quando o login estiver pronto
}

// Carregar classes (se não estiver usando Composer PSR-4)
require_once __DIR__ . '/Auth/ActorContext.php';
require_once __DIR__ . '/Auth/Guard.php';
require_once __DIR__ . '/Http/ScopeMiddleware.php';
require_once __DIR__ . '/Policies/MinutesPolicy.php';

// Executa o middleware para preencher $GLOBALS['actor']
$mw = new \Core\Http\ScopeMiddleware($pdo);
$mw->handle(function () { /* next (não precisa fazer nada aqui) */ });

// Cria o guard e deixa acessível globalmente
$GLOBALS['pdo'] = $pdo;
$GLOBALS['guard'] = new \Core\Auth\Guard($pdo);
