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
            <h2>Dashboard da Empresa</h2>
            <!-- Conteúdo específico da empresa aqui -->
        </div>
    </div>
</div>

<?php View::layoutInclude('footer.php'); ?>