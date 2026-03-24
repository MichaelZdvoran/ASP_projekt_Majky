<?php
require_once 'functions.php';

$events = [
    ['title' => 'Nedělní mše svatá', 'date' => '23.03.2026', 'time' => '08:00', 'place' => 'Kostel sv. Václava'],
    ['title' => 'Setkání mládeže', 'date' => '23.03.2026', 'time' => '17:00', 'place' => 'Farní sál'],
    ['title' => 'Adorace', 'date' => '24.03.2026', 'time' => '18:30', 'place' => 'Boční kaple']
];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farnost – Úvod</title>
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
      <a class="nav-link active" href="index.php">Úvod</a>
      <a class="nav-link" href="akce.php">Akce</a>
      <a class="nav-link" href="kontakt.php">Napsat zprávu</a>
      <a class="nav-link" href="admin-login.php">Admin</a>
    </div>
  </nav>
</header>

<main class="page">
  <div class="container">
    <section class="card hero">
      <p class="eyebrow">USER režim</p>
      <h2>Vítejte na stránkách farnosti</h2>
      <p class="muted">Tato verze už není onepage. Má samostatné stránky pro úvod, akce, kontakt a admin přihlášení.</p>
    </section>

    <section class="card">
      <p class="eyebrow">Nejbližší akce</p>
      <h2>Krátký přehled</h2>
      <div class="events-list">
        <?php foreach ($events as $event): ?>
          <article class="event-item">
            <div class="event-title"><?php echo e($event['title']); ?></div>
            <div class="event-meta">
              <span><strong>Datum:</strong> <?php echo e($event['date']); ?></span>
              <span><strong>Čas:</strong> <?php echo e($event['time']); ?></span>
              <span><strong>Kde:</strong> <?php echo e($event['place']); ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>

<footer class="site-footer">
  <div class="container footer-row">© 2026 Farnost sv. Václava</div>
</footer>

<script src="js/common.js"></script>
</body>
</html>
