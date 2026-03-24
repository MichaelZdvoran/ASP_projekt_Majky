<?php
require_once 'functions.php';
requireAdmin();

$messages = array_reverse(getMessages());

$unresolved = array_filter($messages, function($m){
    return empty($m['reply_sent']) || $m['reply_sent'] === false;
});

$resolved = array_filter($messages, function($m){
    return !empty($m['reply_sent']) && $m['reply_sent'] === true;
});
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin – Správa zpráv</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="dark-theme" data-admin="1">
<header class="site-header">
  <div class="container header-row">
    <div class="brand">
      <p class="eyebrow">POUZE ADMIN</p>
      <h1>Správa zpráv</h1>
    </div>

    <div class="header-controls">
      <div class="theme-switch">
        <span class="muted">Světlý</span>
        <label class="switch">
          <input type="checkbox" id="themeToggle">
          <span class="switch-slider"></span>
        </label>
        <span class="muted">Tmavý</span>
      </div>
      <a class="btn btn-secondary" href="logout.php">Odhlásit</a>
    </div>
  </div>
</header>

<main class="page">
  <div class="container">
    <div class="admin-topbar">
      <div>
        <h2>Správa zpráv</h2>
        <p class="muted">Nevyřízené vs. Vyřízené</p>
      </div>

      <div class="tabs">
        <button class="tab-btn active" data-tab="unresolved">
          Nevýřízené <span class="tab-count" id="count-unresolved"><?php echo count($unresolved); ?></span>
        </button>
        <button class="tab-btn" data-tab="resolved">
          Vyřízené <span class="tab-count" id="count-resolved"><?php echo count($resolved); ?></span>
        </button>
      </div>
    </div>

    <section class="card">
      <div id="tab-unresolved" class="tab-panel">
        <div class="messages-list" id="list-unresolved">
          <?php if (count($unresolved) === 0): ?>
            <div class="message-item">
              <div class="message-subject">Zatím nejsou žádné nevyřízené zprávy.</div>
            </div>
          <?php endif; ?>

          <?php foreach ($unresolved as $msg): ?>
            <article class="message-item" data-id="<?php echo e($msg['id']); ?>">
              <div class="message-subject"><?php echo e($msg['subject']); ?></div>

              <div class="message-meta">
                <div><strong>Od:</strong> <?php echo e($msg['name']); ?></div>
                <div><strong>E-mail:</strong> <?php echo e($msg['email']); ?></div>
                <div><strong>Odesláno:</strong> <?php echo e(formatCzDate($msg['created_at'])); ?></div>
                <div class="muted"><strong>Obsah:</strong><br><?php echo nl2br(e($msg['message'])); ?></div>
              </div>

              <div class="reply-box">
                <form method="post" action="send-reply.php" class="form-grid reply-form" data-message-id="<?php echo e($msg['id']); ?>">
                  <input type="hidden" name="message_id" value="<?php echo e($msg['id']); ?>">

                  <div class="form-group">
                    <label for="reply_<?php echo e($msg['id']); ?>">Odpověď na zprávu</label>
                    <textarea name="reply_text" id="reply_<?php echo e($msg['id']); ?>" required></textarea>
                  </div>

                  <button class="btn btn-success" type="submit">Odpovědět na zprávu</button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div id="tab-resolved" class="tab-panel" style="display:none;">
        <div class="messages-list" id="list-resolved">
          <?php if (count($resolved) === 0): ?>
            <div class="message-item">
              <div class="message-subject">Zatím nejsou žádné vyřízené zprávy.</div>
            </div>
          <?php endif; ?>

          <?php foreach ($resolved as $msg): ?>
            <article class="message-item resolved" data-id="<?php echo e($msg['id']); ?>">
              <div class="message-subject"><?php echo e($msg['subject']); ?></div>

              <div class="message-meta">
                <div><strong>Od:</strong> <?php echo e($msg['name']); ?></div>
                <div><strong>E-mail:</strong> <?php echo e($msg['email']); ?></div>
                <div><strong>Odesláno:</strong> <?php echo e(formatCzDate($msg['created_at'])); ?></div>
                <div class="muted"><strong>Obsah:</strong><br><?php echo nl2br(e($msg['message'])); ?></div>
                <div class="muted"><strong>Odpověď:</strong><br><?php echo nl2br(e($msg['reply_text'])); ?></div>
                <div class="muted"><strong>Vyřízeno:</strong> <?php echo e(formatCzDate($msg['reply_sent_at'])); ?></div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </div>
</main>

<footer class="site-footer">
  <div class="container footer-row">Admin rozhraní</div>
</footer>

<script src="js/common.js"></script>
<script src="js/admin.js"></script>
</body>
</html>
