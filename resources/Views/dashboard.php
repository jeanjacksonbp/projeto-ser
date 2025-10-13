<?php use App\Core\View; ?>
<?php View::layoutInclude('header.php'); ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar lateral só em telas grandes -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php View::layoutInclude('sidebar.php'); ?>
        </div>
        <!-- Conteúdo principal -->
        <div class="col-lg-10">
            <main class="p-4">
                <h2 class="mb-4">Dashboard</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card d-flex align-items-center">
                            <i class="fa fa-building fa-2x text-primary me-3"></i>
                            <div>
                                <div class="fs-5 fw-bold"><?= $totalEmpresas ?></div>
                                <div class="text-muted">Empresas</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card d-flex align-items-center">
                            <i class="fa fa-users fa-2x text-success me-3"></i>
                            <div>
                                <div class="fs-5 fw-bold"><?= $totalUsuariosAtivos ?></div>
                                <div class="text-muted">Usuários Ativos</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card d-flex align-items-center">
                            <i class="fa fa-check-circle fa-2x text-warning me-3"></i>
                            <div>
                                <div class="fs-5 fw-bold">34</div>
                                <div class="text-muted">Etapas Concluídas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php View::layoutInclude('footer.php'); ?>
