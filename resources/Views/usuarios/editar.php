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
                <h2>Editar Usuário</h2>
                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" required
                            value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : htmlspecialchars($usuario['nome']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required
                            value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($usuario['email']) ?>">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Nova Senha (deixe em branco para não alterar)</label>
                            <div class="input-group">
                                <input type="password" name="senha" id="senha" class="form-control">
                                <button type="button" class="btn btn-outline-secondary" tabindex="-1" onclick="toggleSenha('senha', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Confirmar Nova Senha</label>
                            <div class="input-group">
                                <input type="password" name="confirmar_senha" id="confirmar_senha" class="form-control">
                                <button type="button" class="btn btn-outline-secondary" tabindex="-1" onclick="toggleSenha('confirmar_senha', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Perfil</label>
                        <select name="perfil_id" class="form-control" required>
                            <option value="1" <?= (isset($_POST['perfil_id']) ? $_POST['perfil_id'] : $usuario['perfil_id']) == 1 ? 'selected' : '' ?>>Superadmin</option>
                            <option value="2" <?= (isset($_POST['perfil_id']) ? $_POST['perfil_id'] : $usuario['perfil_id']) == 2 ? 'selected' : '' ?>>Administrador</option>
                            <option value="3" <?= (isset($_POST['perfil_id']) ? $_POST['perfil_id'] : $usuario['perfil_id']) == 3 ? 'selected' : '' ?>>Usuário</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Empresa</label>
                        <select name="id_empresa" class="form-control" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($empresas as $empresa): ?>
                                <option value="<?= $empresa['id'] ?>"
                                    <?= (isset($_POST['id_empresa']) ? $_POST['id_empresa'] : $usuario['id_empresa']) == $empresa['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($empresa['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="ativo" class="form-check-input"
                            <?= (isset($_POST['ativo']) ? $_POST['ativo'] : $usuario['ativo']) ? 'checked' : '' ?>>
                        <label class="form-check-label">Ativo</label>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="index.php?url=usuarios" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSenha(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

<?php View::layoutInclude('footer.php'); ?>