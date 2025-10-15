<?php
require_once __DIR__ . '/../../config/config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cnpj = $_POST['cnpj'];
    $status = isset($_POST['status']) ? 1 : 0;

    // Validação simples
    if (empty($nome) || empty($cnpj)) {
        $erro = 'Nome e CNPJ são obrigatórios.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO empresas (nome, cnpj, status, criada_em) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$nome, $cnpj, $status]);
        header('Location: listar.php');
        exit;
    }
}
?>

<?php
use App\Core\View;

View::layoutInclude('header.php');
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        <div class="col-lg-10">
            <div class="container mt-4">
                <h2>Cadastrar Empresa</h2>
                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>CNPJ</label>
                        <input type="text" name="cnpj" class="form-control">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="status" class="form-check-input" checked>
                        <label class="form-check-label">Ativa</label>
                    </div>
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="index.php?url=empresas" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php View::layoutInclude('footer.php'); ?>