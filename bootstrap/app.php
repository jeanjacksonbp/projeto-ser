<?php
declare(strict_types=1);

use Dotenv\Dotenv;

if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$APP_DEBUG = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';
if ($APP_DEBUG) {
  ini_set('display_errors', '1');
  error_reporting(E_ALL);
} else {
  ini_set('display_errors', '0');
  error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
}

try {
  $dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $_ENV['DB_HOST'] ?? '127.0.0.1',
    $_ENV['DB_PORT'] ?? '3306',
    $_ENV['DB_DATABASE'] ?? 'ser'
  );
  $pdo = new PDO($dsn, $_ENV['DB_USERNAME'] ?? 'root', $_ENV['DB_PASSWORD'] ?? '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Throwable $e) {
  error_log('DB connection error: ' . $e->getMessage());
  http_response_code(500);
  die('Falha ao conectar ao banco de dados.');
}

/** AUTH HELPERS **/
function auth_user(): ?array { return $_SESSION['auth_user'] ?? null; }
function is_logged(): bool { return isset($_SESSION['auth_user']); }
function has_role(string $slug): bool {
  if (!is_logged()) return false;
  return in_array($slug, $_SESSION['auth_user']['roles'] ?? [], true);
}
/** CSRF **/
function csrf_token(): string {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
  return $_SESSION['csrf'];
}
function csrf_check(?string $token): bool {
  return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}
