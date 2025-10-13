<?php
use App\Core\View;
View::layoutInclude('header.php');
?>
<h2>Usuários</h2>
<?php if (!empty($_SESSION['flash_success'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>
<a href="/ser/?r=users.create" class="btn btn-primary">Novo Usuário</a>
<table class="table">
  <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Papéis</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= htmlspecialchars($u['name']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= htmlspecialchars($u['roles'] ?? '') ?></td>
      <td><?= htmlspecialchars($u['status']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php View::layoutInclude('footer.php'); ?>
