<?php
use App\Core\View;
View::layoutInclude('header.php');
?>
<div class="container">
  <h2>Login</h2>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
  <?php endif; ?>

  <form method="post" action="/ser/?r=login.post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <div>
      <label>E-mail</label>
      <input type="email" name="email" required>
    </div>
    <div>
      <label>Senha</label>
      <input type="password" name="password" required>
    </div>
    <button type="submit">Entrar</button>
  </form>
</div>
<?php View::layoutInclude('footer.php'); ?>
