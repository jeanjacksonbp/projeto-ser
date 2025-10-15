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
                <h2>Usuários</h2>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <a href="index.php?url=usuarios/cadastrar" class="btn btn-primary">Novo Usuário</a>
                    </div>
                    <div class="col-md-8">
                        <form class="d-flex" method="get" action="index.php">
                            <input type="hidden" name="url" value="usuarios">
                            <input class="form-control me-2" type="search" name="busca" placeholder="Buscar usuário..." value="<?= isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : '' ?>">
                            <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                        </form>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Perfil</th>
                            <th>Empresa</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= htmlspecialchars($usuario['nome']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td><?= isset($perfis[$usuario['perfil_id']]) ? $perfis[$usuario['perfil_id']] : 'Desconhecido' ?></td>
                            <td><?= isset($empresasArray[$usuario['id_empresa']]) ? $empresasArray[$usuario['id_empresa']] : 'Desconhecida' ?></td>
                            <td><?= $usuario['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                            <td>
                                <a href="index.php?url=usuarios/editar&id=<?= $usuario['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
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