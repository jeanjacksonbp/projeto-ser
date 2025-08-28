<?php
session_start();
require_once '../config/config.php';

// Verifica se o usuário está logado e é superadmin
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'superadmin') {
    header("Location: /login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Superadministrador</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 2rem; background: #f8f8f8; }
        h2 { color: #333; }
        ul { list-style: none; padding: 0; }
        li { margin: 1rem 0; }
        a { text-decoration: none; color: #0056b3; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>⚙️ Painel do Superadministrador</h2>

<ul>
    <li><a href="/admin/empresas.php">📂 Gerenciar Empresas</a></li>
    <li><a href="/admin/usuarios.php">👤 Gerenciar Usuários</a></li>
    <li><a href="/tools/estrutura_banco.php" target="_blank">📊 Visualizar Estrutura do Banco</a></li>
    <li><a href="#">🧩 Configurar Etapas de Implantação</a></li>
    <li><a href="#">📈 Estatísticas do Sistema</a></li>
</ul>

</body>
</html>
