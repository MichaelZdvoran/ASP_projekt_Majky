<?php
require_once 'functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$messageId = trim($_POST['message_id'] ?? '');
$replyText = trim($_POST['reply_text'] ?? '');

if ($messageId === '' || $replyText === '') {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'missing']);
        exit;
    }
    header('Location: admin.php');
    exit;
}

$message = findMessageById($messageId);
if (!$message) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'not_found']);
        exit;
    }
    header('Location: admin.php');
    exit;
}

// připrav e-mail (odesílat z SITE_EMAIL)
$to = $message['email'];
$subject = 'Odpověď na vaši zprávu: ' . $message['subject'];
$body = "Dobrý den " . $message['name'] . ",\n\n";
$body .= $replyText . "\n\n";
$body .= "-------------------------\n";
$body .= "Původní zpráva:\n" . $message['message'] . "\n\n";
$body .= "S pozdravem,\nAdministrátor farnosti";

$headers = "From: " . SITE_EMAIL . "\r\n";
$headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$mailSent = mail($to, $subject, $body, $headers);

// pokud mail uspěl, update message (funkce updateMessageReply by měla nastavit reply_text, reply_sent a reply_sent_at)
if ($mailSent) {
    updateMessageReply($messageId, $replyText);
    $updated = findMessageById($messageId);

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'message' => $updated]);
        exit;
    }

    header('Location: admin.php#resolved');
    exit;
} else {
    // při selhání mailu vrátíme chybu (případně chcete fallback: stále markovat jako vyřízené)
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'mail_failed']);
        exit;
    }
    header('Location: admin.php?error=mail');
    exit;
}
