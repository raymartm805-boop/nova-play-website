<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/bootstrap.php';
migrate();
$pdo = db();
$hasAdmin = (int)$pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn() > 0;
if ($hasAdmin) {
    header('Location: /admin/login.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 12 || strlen($password) > 200) {
        $error = 'Use a password between 12 and 200 characters.';
    } elseif (!hash_equals($password, $confirm)) {
        $error = 'The passwords do not match.';
    } else {
        try {
            $pdo->beginTransaction();
            $pdo->query("SELECT pg_advisory_xact_lock(739182641)");
            $exists = (int)$pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn() > 0;
            if ($exists) {
                $pdo->rollBack();
                header('Location: /admin/login.php');
                exit;
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (email, password_hash) VALUES (?, ?) RETURNING id");
            $stmt->execute([$email, $hash]);
            $newAdminId = (int)$stmt->fetchColumn();
            $pdo->commit();
            session_regenerate_id(true);
            unset($_SESSION['member_id'], $_SESSION['member_email'], $_SESSION['member_name']);
            $_SESSION['admin_id'] = $newAdminId;
            $_SESSION['admin_email'] = $email;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: /admin/');
            exit;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Setup could not be completed. Please try again.';
        }
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Set up administrator | Nova Play</title><link rel="stylesheet" href="/assets/admin.css"></head><body class="auth-page"><main class="auth-card"><a class="admin-brand" href="/">NOVA<span>PLAY</span></a><p class="eyebrow">FIRST-TIME SETUP</p><h1>Create administrator</h1><p class="muted">Create the first private administrator account. This setup page automatically closes after the account is created.</p><?php if ($error): ?><p class="notice error"><?=e($error)?></p><?php endif; ?><form method="post" autocomplete="off"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email address<input type="email" name="email" maxlength="254" autocomplete="username" required></label><label>Password <span class="hint">(at least 12 characters)</span><input type="password" name="password" minlength="12" maxlength="200" autocomplete="new-password" required></label><label>Confirm password<input type="password" name="confirm_password" minlength="12" maxlength="200" autocomplete="new-password" required></label><button class="button primary" type="submit">Create secure admin account</button></form><p class="fine-print">Use a unique password. Do not share it with anyone.</p></main></body></html>
