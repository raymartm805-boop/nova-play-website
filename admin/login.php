<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/bootstrap.php';
migrate();
if (is_admin()) { header('Location: /admin/'); exit; }
$pdo = db();
if ((int)$pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn() === 0) {
    header('Location: /admin/setup.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $ipHash = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown') . (getenv('APP_KEY') ?: 'nova-play-login'));
    $limit = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND attempted_at > NOW() - INTERVAL '15 minutes'");
    $limit->execute([$ipHash]);
    if ((int)$limit->fetchColumn() >= 8) {
        http_response_code(429);
        $error = 'Too many login attempts. Wait 15 minutes and try again.';
    } else {
        $stmt = $pdo->prepare("SELECT id, email, password_hash FROM admin_users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $pdo->prepare("DELETE FROM login_attempts WHERE ip_hash = ?")->execute([$ipHash]);
            session_regenerate_id(true);
            unset($_SESSION['member_id'], $_SESSION['member_email'], $_SESSION['member_name']);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?")->execute([$newHash, $admin['id']]);
            }
            header('Location: /admin/'); exit;
        }
        $pdo->prepare("INSERT INTO login_attempts (ip_hash) VALUES (?)")->execute([$ipHash]);
        $error = 'Email or password is incorrect.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Admin login | Nova Play</title><link rel="stylesheet" href="/assets/admin.css"></head><body class="auth-page"><main class="auth-card"><a class="admin-brand" href="/">NOVA<span>PLAY</span></a><p class="eyebrow">SECURE AREA</p><h1>Administrator login</h1><p class="muted">Sign in to manage the public game catalogue and promotions.</p><?php if ($error): ?><p class="notice error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email address<input type="email" name="email" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="button primary" type="submit">Sign in</button></form><p class="fine-print"><a href="/">← Back to public website</a></p></main></body></html>
