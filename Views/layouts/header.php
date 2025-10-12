<?php require __DIR__ . '/../../core/bootstrap.php'; ?>
<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Projeto SER – Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/css/style.css" rel="stylesheet">
</head>
<body>
<header class="ser-header d-flex align-items-center justify-content-between px-4">
    <div class="d-flex align-items-center position-relative">
        <button class="btn btn-link text-primary sidebar-toggle-mobile d-lg-none me-2" id="sidebarMobileToggle" style="font-size:1.5rem;">
            <i class="fa fa-bars"></i>
        </button>
        <!--<img src="<?php echo BASE_URL; ?>/public/img/logo-ser.png" alt="Projeto SER" class="ser-logo" style="height:40px;margin-right:1rem;"> -->
        <span class="fw-bold fs-4 text-primary">SER</span>

        <!-- Dropdown mobile menu -->
        <div id="mobileDropdownMenu" class="dropdown-menu-mobile d-lg-none" style="display:none; position:absolute; top:60px; left:0; z-index:2000; background:#1e3a8a; border-radius:0 0 1rem 1rem; min-width:200px;">
            <a class="dropdown-item text-white" href="<?php echo BASE_URL; ?>/index.php?url=dashboard">
                <i class="fa fa-home me-2"></i> Dashboard</a>
            <a class="dropdown-item text-white" href="<?php echo BASE_URL; ?>/index.php?url=empresas">
                <i class="fa fa-building me-2"></i> Empresas</a>
            <a class="dropdown-item text-white" href="<?php echo BASE_URL; ?>/index.php?url=usuarios">
                <i class="fa fa-users me-2"></i> Usuários</a>
            <a class="dropdown-item text-white" href="#">
                <i class="fa fa-tasks me-2"></i> Etapas</a>
        </div>
    </div>
    <div class="d-flex align-items-center">
        <!-- Ícone de usuário com dropdown -->
        <div class="dropdown">
            <button class="btn btn-link text-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-user fa-lg"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li>
                    <a class="dropdown-item" href="index.php?url=usuarios/editar&id=<?= $_SESSION['usuario_id'] ?? '' ?>">
                        <i class="fa fa-user-edit me-2"></i> Editar Cadastro
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="index.php?url=logout">
                        <i class="fa fa-sign-out-alt me-2"></i> Sair
                    </a>
                </li>
            </ul>
        </div>
        <span class="text-muted small ms-3">Empresa Exemplo</span>
    </div>
</header>