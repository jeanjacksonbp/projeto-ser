<?php
require __DIR__ . '/../vendor/autoload.php';

// Mostra se o Composer mapeou App\ para src/
$map = require __DIR__ . '/../vendor/composer/autoload_psr4.php';
echo "<pre>PSR-4 map for 'App\\':\n";
var_dump($map['App\\'] ?? null);

// Confere se o arquivo físico existe
echo "File exists src/Core/Router.php? ";
var_dump(file_exists(__DIR__ . '/../src/Core/Router.php'));

// Testa a classe
echo "class_exists(App\\Core\\Router)? ";
var_dump(class_exists(\App\Core\Router::class));
