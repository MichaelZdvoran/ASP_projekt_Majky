<?php
require_once 'functions.php';
$success = isset($_GET['success']);
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farnost – Napsat zprávu</title>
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
      <a class="nav-link active" href="kontakt.php">Napsat zprávu</a>
      <a class="nav-link" href="admin-login.php">Admin</a>
    </div>
  </nav>
</header>

<main class="page">
  <div class="container">
    <section class="card">
      <p class="eyebrow">Kontakt pro admina</p>
      <h2>Napsat zprávu</h2>
      <p class="muted">Uživatel může poslat zprávu adminovi a přidat svůj e-mail pro odpověď.</p>

      <?php if ($success): ?>
        <div class="notice success">Zpráva byla odeslána a uložena.</div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="notice error">Nepodařilo se odeslat formulář. Zkontrolujte všechna pole.</div>
      <?php endif; ?>

      <form id="contactForm" class="form-grid" action="send-message.php" method="post">
        <div class="form-group">
          <label for="name">Jméno</label>
          <input type="text" name="name" id="name" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
          <label for="subject">Předmět</label>
          <input type="text" name="subject" id="subject" required>
        </div>

        <div class="form-group">
          <label for="message">Zpráva</label>
          <textarea name="message" id="message" required></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Odeslat zprávu</button>
      </form>
    </section>
  </div>
</main>

<footer class="site-footer">
  <div class="container footer-row">© 2026 Farnost sv. Václava</div>
</footer>

<script src="js/common.js"></script>
<script src="js/contact.js"></script>
</body>
</html>
