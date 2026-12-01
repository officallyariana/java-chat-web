<?php
declare(strict_types=1);
header('Content-Security-Policy: default-src \'self\'; connect-src \'self\' ws://127.0.0.1:8081; style-src \'self\'; script-src \'self\'; base-uri \'none\'; frame-ancestors \'none\'');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['username'] ?? ''));
    if (preg_match('/^[A-Za-z0-9_-]{1,20}$/D', $name)) {
        $_SESSION['chat_name'] = $name;
        header('Location: /'); exit;
    }
    $error = 'Use 1–20 letters, numbers, underscores or hyphens.';
}
if (isset($_SESSION['chat_name'])) {
    header('Location: /'); exit;
}
$secret = getenv('CHAT_WEB_SECRET') ?: '';
if (strlen($secret) < 32) { http_response_code(503); exit('Server setup incomplete: CHAT_WEB_SECRET is missing. See README.'); }
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Java Chat Web</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<main class="login"><div class="brand">◎ Java Chat <span>WEB</span></div><h1>Join the conversation</h1><p>Connect to the existing Java TCP chat server through your browser.</p><form method="post"><label for="username">Choose a username</label><input id="username" name="username" pattern="[A-Za-z0-9_-]{1,20}" minlength="1" maxlength="20" autofocus required placeholder="e.g. Alice"><button type="submit">Enter chat</button></form><?php if(isset($error)): ?><p class="error"><?=htmlspecialchars($error, ENT_QUOTES)?></p><?php endif; ?><small>For local classroom testing only. This demo does not provide password-based accounts.</small></main>
</body>
</html>