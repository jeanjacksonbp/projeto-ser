<!-- filepath: Views/empresas/listar.php -->

<?php
/** @var \Core\Auth\Guard $guard */
$guard = $GLOBALS['guard'] ?? null;

if (!$guard || !$guard->can('minutes.view')) { // troque pela ação adequada
  http_response_code(403);
  exit('Acesso negado');
}
?>

<?php
use App\Core\View;

View::layoutInclude('header.php');
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar lateral só em telas grandes -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        <!-- Conteúdo principal -->
        <div class="col-lg-10">
            <div class="container mt-4">
                <h2>Empresas</h2>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <a href="index.php?url=empresas/cadastrar" class="btn btn-primary">Nova Empresa</a>
                    </div>
                    <div class="col-md-8">
                        <form class="d-flex" method="get" action="index.php">
                            <input type="hidden" name="url" value="empresas">
                            <input class="form-control me-2" type="search" name="busca" placeholder="Buscar empresa..." value="<?= isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : '' ?>">
                            <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                        </form>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>CNPJ</th>
                            <th>Status</th>
                            <th>Criada em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empresas as $empresa): ?>
                        <tr>
                            <td><?= htmlspecialchars($empresa['nome']) ?></td>
                            <td><?= htmlspecialchars($empresa['cnpj']) ?></td>
                            <td><?= $empresa['status'] ? 'Ativa' : 'Inativa' ?></td>
                            <td><?= $empresa['criada_em'] ?></td>
                            <td>
                                <a href="index.php?url=empresas/editar&id=<?= $empresa['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php View::layoutInclude('footer.php'); ?>