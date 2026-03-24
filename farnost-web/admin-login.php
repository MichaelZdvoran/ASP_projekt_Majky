<?php
require_once 'functions.php';

if (isAdminLoggedIn()) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Neplatné přihlašovací údaje.';
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin přihlášení</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <div class="brand">
      <p class="eyebrow">Farní informační portál</p>
      <h1>Farnost sv. Václava</h1>
    </div>

    <div class="header-controls">
      <div class="theme-switch">
        <span>Světlý</span>
        <label class="switch">
          <input type="checkbox" id="themeToggle">
          <span class="switch-slider"></span>
        </label>
        <span>Tmavý</span>
      </div>
    </div>
  </div>

  <nav class="main-nav">
    <div class="container nav-row">
      <a class="nav-link" href="index.php">Úvod</a>
      <a class="nav-link" href="akce.php">Akce</a>
      <a class="nav-link" href="kontakt.php">Napsat zprávu</a>
      <a class="nav-link active" href="admin-login.php">Admin</a>
    </div>
  </nav>
</header>

<main class="page">
  <div class="container">
    <div class="login-wrap">
      <section class="card">
        <p class="eyebrow">Admin přístup</p>
        <h2>Přihlášení</h2>

        <?php if ($error !== ''): ?>
          <div class="notice error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form id="adminLoginForm" class="form-grid" method="post" action="admin-login.php">
          <div class="form-group">
            <label for="username">Uživatelské jméno</label>
            <input type="text" id="username" name="username" required>
          </div>

          <div class="form-group">
            <label for="password">Heslo</label>
            <input type="password" id="password" name="password" required>
          </div>

          <button class="btn btn-primary" type="submit">Přihlásit se</button>
        </form>

        <p class="muted" style="margin-top:12px;">Demo přihlášení: <strong>admin</strong> / <strong>admin</strong></p>
      </section>
    </div>
  </div>
</main>

<footer class="site-footer">
  <div class="container footer-row">© 2026 Farnost sv. Václava</div>
</footer>

<script src="js/common.js"></script>
<script src="js/admin-login.js"></script>
</body>
</html>
