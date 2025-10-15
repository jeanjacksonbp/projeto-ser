
<?php $u = function_exists('auth_user') ? auth_user() : null; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistema SER' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/public/css/style.css" rel="stylesheet">
</head>
<body>
    <header class="bg-primary text-white p-3">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="h4 mb-0">Sistema SER</h1>
            
            <!-- Navigation with conditional logic -->
            <nav class="d-flex align-items-center gap-3">
                <a href="/ser/public/index.php?url=dashboard" class="text-white text-decoration-none">Dashboard</a>

                <?php if (function_exists('is_logged') && is_logged() && function_exists('has_role') && has_role('admin')): ?>
                    <a href="/ser/public/index.php?url=usuarios" class="text-white text-decoration-none">Usuários</a>
                    <a href="/ser/public/index.php?url=empresas" class="text-white text-decoration-none">Empresas</a>
                <?php endif; ?>

                <?php if (function_exists('is_logged') && is_logged()): ?>
                    <span class="text-light">Olá, <?= htmlspecialchars($u['name'] ?? $_SESSION['usuario_nome'] ?? 'Usuário') ?></span>
                    
                    <!-- User dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-link text-white dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user fa-lg"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="/ser/public/index.php?url=usuarios/editar&id=<?= $_SESSION['usuario_id'] ?? '' ?>">
                                    <i class="fa fa-user-edit me-2"></i> Editar Cadastro
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="/ser/public/index.php?url=logout">
                                    <i class="fa fa-sign-out-alt me-2"></i> Sair
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/ser/public/index.php?url=login" class="text-white text-decoration-none">Entrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="flex-grow-1">