<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap/app.php';

$pdo = $pdo ?? ($GLOBALS['pdo'] ?? null);

echo "pdo set? "; var_dump(isset($pdo));
echo "\ninstanceof PDO? "; var_dump($pdo instanceof PDO);
