<div class="d-flex flex-column h-100 sidebar bg-primary text-white p-3" id="sidebar">
    <button class="btn btn-link text-white mb-3 ms-auto" id="sidebarToggle" style="font-size:1.5rem;">
        <i class="fa fa-angle-left" id="sidebarToggleIcon"></i>
    </button>
    <nav class="nav flex-column">
        <a class="nav-link text-white" href="<?php echo BASE_URL; ?>/index.php?url=dashboard">
            <i class="fa fa-home me-2"></i> <span class="sidebar-text">Dashboard</span>
        </a>
        <a class="nav-link text-white" href="<?php echo BASE_URL; ?>/index.php?url=empresas">
            <i class="fa fa-building me-2"></i> <span class="sidebar-text">Empresas</span>
        </a>
        <a class="nav-link text-white" href="<?php echo BASE_URL; ?>/index.php?url=usuarios">
            <i class="fa fa-users me-2"></i> <span class="sidebar-text">Usuários</span>
        </a>
        <a class="nav-link text-white" href="#"><i class="fa fa-tasks me-2"></i> <span class="sidebar-text">Etapas</span></a>
    </nav>
</div>
