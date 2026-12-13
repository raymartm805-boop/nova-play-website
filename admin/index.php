<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/bootstrap.php';
migrate();
require_admin();
$pdo = db();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'add_game' || $action === 'update_game') {
            $title = trim((string)($_POST['title'] ?? ''));
            $category = trim((string)($_POST['category'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));
            $tag = trim((string)($_POST['tag'] ?? 'Featured'));
            if (!valid_text($title, 100) || !valid_text($category, 40) || strlen($description) > 500 || !valid_text($tag, 30)) {
                throw new InvalidArgumentException('Check the game fields. Title, category and tag are required; descriptions are limited to 500 characters.');
            }
            if ($action === 'add_game') {
                $stmt = $pdo->prepare("INSERT INTO games (title, category, description, tag, active) VALUES (?, ?, ?, ?, TRUE)");
                $stmt->execute([$title, $category, $description, $tag]);
                flash('Game added to the catalogue.');
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $stmt = $pdo->prepare("UPDATE games SET title=?, category=?, description=?, tag=?, active=?, updated_at=NOW() WHERE id=?");
                $stmt->execute([$title, $category, $description, $tag, isset($_POST['active']), $id]);
                flash('Game details updated.');
            }
        } elseif ($action === 'delete_game') {
            $stmt = $pdo->prepare("DELETE FROM games WHERE id=?");
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            flash('Game removed.');
        } elseif ($action === 'add_promo' || $action === 'update_promo') {
            $title = trim((string)($_POST['title'] ?? ''));
            $body = trim((string)($_POST['body'] ?? ''));
            if (!valid_text($title, 120) || !valid_text($body, 500)) {
                throw new InvalidArgumentException('Promotion title and description are required (maximum 500 characters for the description).');
            }
            if ($action === 'add_promo') {
                $stmt = $pdo->prepare("INSERT INTO promotions (title, body, active) VALUES (?, ?, TRUE)");
                $stmt->execute([$title, $body]);
                flash('Promotion added.');
            } else {
                $stmt = $pdo->prepare("UPDATE promotions SET title=?, body=?, active=?, updated_at=NOW() WHERE id=?");
                $stmt->execute([$title, $body, isset($_POST['active']), (int)($_POST['id'] ?? 0)]);
                flash('Promotion updated.');
            }
        } elseif ($action === 'delete_promo') {
            $stmt = $pdo->prepare("DELETE FROM promotions WHERE id=?");
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            flash('Promotion removed.');
        } else {
            throw new InvalidArgumentException('Unknown action.');
        }
    } catch (InvalidArgumentException $ex) {
        $error = $ex->getMessage();
    } catch (Throwable $ex) {
        $error = 'The change could not be saved. Please check the fields and try again.';
    }
    if ($error === '') {
        header('Location: /admin/');
        exit;
    }
}
$games = $pdo->query("SELECT *, CASE WHEN active THEN 1 ELSE 0 END AS active_flag FROM games ORDER BY id DESC")->fetchAll();
$promos = $pdo->query("SELECT *, CASE WHEN active THEN 1 ELSE 0 END AS active_flag FROM promotions ORDER BY id DESC")->fetchAll();
$activeGames = (int)$pdo->query("SELECT COUNT(*) FROM games WHERE active=TRUE")->fetchColumn();
$activePromos = (int)$pdo->query("SELECT COUNT(*) FROM promotions WHERE active=TRUE")->fetchColumn();
$notice = take_flash();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Admin dashboard | Nova Play</title><link rel="stylesheet" href="/assets/admin.css"></head><body><main class="shell"><header class="bar"><a class="admin-brand" href="/">NOVA<span>PLAY</span> / ADMIN</a><div class="bar-actions"><span><?=e($_SESSION['admin_email'] ?? 'Administrator')?></span><a class="button secondary" href="/" target="_blank" rel="noopener">View website</a><form method="post" action="/admin/logout.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><button class="button secondary" type="submit">Sign out</button></form></div></header><section class="intro"><p class="eyebrow">CONTENT MANAGEMENT</p><h1 class="page-title">Dashboard</h1><p>Manage the public Nova Play catalogue and promotional highlights. Changes appear on the public website after saving.</p></section><?php if ($notice): ?><p class="notice <?=e($notice['type'])?>"><?=e($notice['message'])?></p><?php endif; ?><?php if ($error): ?><p class="notice error"><?=e($error)?></p><?php endif; ?><section class="stats"><div class="stat"><strong><?=count($games)?></strong><span>Total game entries</span></div><div class="stat"><strong><?=$activeGames?></strong><span>Visible games</span></div><div class="stat"><strong><?=$activePromos?></strong><span>Active promotions</span></div></section><div class="columns"><section><div class="panel"><h2>Add a game</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add_game"><label>Game title<input name="title" maxlength="100" required></label><label>Category<input name="category" maxlength="40" placeholder="Adventure, Arcade, Puzzle…" required></label><label>Short description<textarea name="description" maxlength="500" required></textarea></label><label>Tag<input name="tag" maxlength="30" value="Featured" required></label><button class="button primary" type="submit">Add game</button></form></div><div class="panel"><h2>Game catalogue</h2><div class="item-list"><?php if (!$games): ?><p class="empty">No games have been added yet.</p><?php endif; ?><?php foreach ($games as $game): ?><article class="item"><div class="item-head"><div><h3><?=e($game['title'])?></h3><span class="pill"><?=e($game['category'])?> · <?=e($game['tag'])?></span></div><span class="pill"><?=$game['active_flag'] ? 'Visible' : 'Hidden'?></span></div><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update_game"><input type="hidden" name="id" value="<?=(int)$game['id']?>"><label>Title<input name="title" maxlength="100" value="<?=e($game['title'])?>" required></label><label>Category<input name="category" maxlength="40" value="<?=e($game['category'])?>" required></label><label class="wide">Description<textarea name="description" maxlength="500"><?=e($game['description'])?></textarea></label><label>Tag<input name="tag" maxlength="30" value="<?=e($game['tag'])?>" required></label><label class="check"><input type="checkbox" name="active" value="1" <?=$game['active_flag'] ? 'checked' : ''?>> Show publicly</label><div class="item-actions wide"><button class="button secondary" type="submit">Save changes</button></div></form><form method="post" onsubmit="return confirm('Remove this game from the catalogue?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete_game"><input type="hidden" name="id" value="<?=(int)$game['id']?>"><div class="item-actions"><button class="button danger" type="submit">Delete game</button></div></form></article><?php endforeach; ?></div></div></section><section><div class="panel"><h2>Add a promotion</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="add_promo"><label>Promotion title<input name="title" maxlength="120" required></label><label>Description<textarea name="body" maxlength="500" required></textarea></label><button class="button primary" type="submit">Add promotion</button></form></div><div class="panel"><h2>Promotions</h2><div class="item-list"><?php if (!$promos): ?><p class="empty">No promotions have been added yet.</p><?php endif; ?><?php foreach ($promos as $promo): ?><article class="item"><div class="item-head"><h3><?=e($promo['title'])?></h3><span class="pill"><?=$promo['active_flag'] ? 'Active' : 'Hidden'?></span></div><p><?=e($promo['body'])?></p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update_promo"><input type="hidden" name="id" value="<?=(int)$promo['id']?>"><label class="wide">Title<input name="title" maxlength="120" value="<?=e($promo['title'])?>" required></label><label class="wide">Description<textarea name="body" maxlength="500" required><?=e($promo['body'])?></textarea></label><label class="check wide"><input type="checkbox" name="active" value="1" <?=$promo['active_flag'] ? 'checked' : ''?>> Show publicly</label><div class="item-actions wide"><button class="button secondary" type="submit">Save changes</button></div></form><form method="post" onsubmit="return confirm('Remove this promotion?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete_promo"><input type="hidden" name="id" value="<?=(int)$promo['id']?>"><div class="item-actions"><button class="button danger" type="submit">Delete promotion</button></div></form></article><?php endforeach; ?></div></div><div class="panel"><h2>Launch checklist</h2><p class="muted">Before public commercial launch, confirm the legal operator details, replace illustrative game entries with authorized content, complete the privacy and terms notices, and verify domain DNS and HTTPS.</p></div></section></div><p class="footer-note">Nova Play content manager · Access restricted to administrator accounts. Never share your password.</p></main></body></html>
