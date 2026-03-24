<?php
require_once __DIR__ . '/config.php';

function ensureDataFileExists(): void {
    $dir = __DIR__ . '/data';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    if (!file_exists(DATA_FILE)) {
        file_put_contents(DATA_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

function getMessages(): array {
    ensureDataFileExists();

    $content = file_get_contents(DATA_FILE);
    $messages = json_decode($content, true);

    return is_array($messages) ? $messages : [];
}

function saveMessages(array $messages): void {
    ensureDataFileExists();
    file_put_contents(DATA_FILE, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function addMessage(string $name, string $email, string $subject, string $message): void {
    $messages = getMessages();

    $messages[] = [
        'id' => uniqid('msg_', true),
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'created_at' => date('Y-m-d H:i:s'),
        'reply_sent' => false,
        'reply_text' => '',
        'reply_sent_at' => null
    ];

    saveMessages($messages);
}

function findMessageById(string $id): ?array {
    $messages = getMessages();

    foreach ($messages as $message) {
        if ($message['id'] === $id) {
            return $message;
        }
    }

    return null;
}

function updateMessageReply(string $id, string $replyText): bool {
    $messages = getMessages();

    foreach ($messages as &$message) {
        if ($message['id'] === $id) {
            $message['reply_sent'] = true;
            $message['reply_text'] = $replyText;
            $message['reply_sent_at'] = date('Y-m-d H:i:s');
            saveMessages($messages);
            return true;
        }
    }

    return false;
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: admin-login.php');
        exit;
    }
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatCzDate(string $date): string {
    return date('d.m.Y H:i', strtotime($date));
}
