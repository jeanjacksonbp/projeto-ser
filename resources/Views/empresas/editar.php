<?php use App\Core\View; ?>
<?php
require_once __DIR__ . '/../../config/config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die('ID inválido!');
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cnpj = $_POST['cnpj'];
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $pdo->prepare("UPDATE empresas SET nome=?, cnpj=?, status=? WHERE id=?");
    $stmt->execute([$nome, $cnpj, $status, $id]);
    header('Location: listar.php');
    exit;
}
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        <div class="col-lg-10">
            <div class="container mt-4">
                <h2>Editar Empresa</h2>
                <?php if ($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($empresa['nome']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>CNPJ</label>
                        <input type="text" name="cnpj" class="form-control" value="<?= htmlspecialchars($empresa['cnpj']) ?>">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="status" class="form-check-input" <?= $empresa['status'] ? 'checked' : '' ?>>
                        <label class="form-check-label">Ativa</label>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="index.php?url=empresas" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
