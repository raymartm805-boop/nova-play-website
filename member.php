<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
migrate();
$pdo = db();
$error = '';
$notice = '';
function member_logged_in(): bool { return isset($_SESSION['member_id']) && (int)$_SESSION['member_id'] > 0; }
function member_redirect(): never { header('Location: /member.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'register') {
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $name = trim((string)($_POST['display_name'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) throw new InvalidArgumentException('Maglagay ng valid na email address.');
            if (!valid_text($name, 40)) throw new InvalidArgumentException('Pangalan ay 1 hanggang 40 characters.');
            if (strlen($password) < 12 || strlen($password) > 200) throw new InvalidArgumentException('Password ay dapat 12 hanggang 200 characters.');
            $stmt = $pdo->prepare('INSERT INTO members (email,password_hash,display_name) VALUES (?,?,?) RETURNING id');
            $stmt->execute([$email,password_hash($password,PASSWORD_DEFAULT),$name]);
            $id = (int)$stmt->fetchColumn();
            session_regenerate_id(true);
            unset($_SESSION['admin_id'], $_SESSION['admin_email']);
            $_SESSION['member_id'] = $id;
            $_SESSION['member_email'] = $email;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            member_redirect();
        } elseif ($action === 'login') {
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $password = (string)($_POST['password'] ?? '');
            $ipHash = hash('sha256',(string)($_SERVER['REMOTE_ADDR'] ?? 'unknown').(getenv('APP_KEY') ?: 'nova-play-member-login'));
            $limit = $pdo->prepare("SELECT COUNT(*) FROM member_login_attempts WHERE ip_hash=? AND attempted_at > NOW() - INTERVAL '15 minutes'");
            $limit->execute([$ipHash]);
            if ((int)$limit->fetchColumn() >= 8) throw new InvalidArgumentException('Maraming login attempts. Subukan muli pagkalipas ng 15 minuto.');
            $stmt = $pdo->prepare('SELECT id,email,password_hash,display_name FROM members WHERE email=? LIMIT 1');
            $stmt->execute([$email]); $member = $stmt->fetch();
            if (!$member || !password_verify($password,(string)$member['password_hash'])) {
                $pdo->prepare('INSERT INTO member_login_attempts (ip_hash) VALUES (?)')->execute([$ipHash]);
                throw new InvalidArgumentException('Mali ang email o password.');
            }
            $pdo->prepare('DELETE FROM member_login_attempts WHERE ip_hash=?')->execute([$ipHash]);
            $pdo->prepare('UPDATE members SET last_login_at=NOW() WHERE id=?')->execute([$member['id']]);
            session_regenerate_id(true);
            unset($_SESSION['admin_id'], $_SESSION['admin_email']);
            $_SESSION['member_id']=(int)$member['id']; $_SESSION['member_email']=$member['email'];
            $_SESSION['member_name']=$member['display_name']; $_SESSION['csrf']=bin2hex(random_bytes(32));
            member_redirect();
        } elseif ($action === 'logout') {
            unset($_SESSION['member_id'],$_SESSION['member_email'],$_SESSION['member_name']);
            session_regenerate_id(true); $_SESSION['csrf']=bin2hex(random_bytes(32));
            member_redirect();
        } elseif ($action === 'checkin' && member_logged_in()) {
            $pdo->beginTransaction();
            $stmt=$pdo->prepare('INSERT INTO daily_checkins (member_id,checkin_date,points) VALUES (?,(NOW() AT TIME ZONE 'Asia/Manila')::date,10) ON CONFLICT (member_id,checkin_date) DO NOTHING RETURNING id');
            $stmt->execute([(int)$_SESSION['member_id']]);
            if ($stmt->fetchColumn()) {
                $pdo->prepare("INSERT INTO member_points_ledger (member_id,points,reason) VALUES (?,10,'Daily check-in')")->execute([(int)$_SESSION['member_id']]);
                $notice='Matagumpay ang daily check-in. Nadagdag ang 10 free points.';
            } else { $notice='Nagawa mo na ang daily check-in ngayong araw.'; }
            $pdo->commit();
        } else { throw new InvalidArgumentException('Hindi valid ang request.'); }
    } catch (InvalidArgumentException $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $error=$ex->getMessage(); }
      catch (PDOException $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $error = $ex->getCode()==='23505' ? 'May account na gamit ang email na ito.' : 'Hindi na-save ang request. Subukan muli.'; }
      catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $error='May pansamantalang problema. Subukan muli.'; }
}
$member=null; $points=0; $history=[]; $checkedIn=false;
if (member_logged_in()) {
    $stmt=$pdo->prepare('SELECT id,email,display_name,created_at FROM members WHERE id=?');
    $stmt->execute([(int)$_SESSION['member_id']]); $member=$stmt->fetch();
    if (!$member) { unset($_SESSION['member_id'],$_SESSION['member_email'],$_SESSION['member_name']); }
    else {
        $stmt=$pdo->prepare('SELECT COALESCE(SUM(points),0) FROM member_points_ledger WHERE member_id=?'); $stmt->execute([$member['id']]); $points=(int)$stmt->fetchColumn();
        $stmt=$pdo->prepare('SELECT EXISTS(SELECT 1 FROM daily_checkins WHERE member_id=? AND checkin_date=(NOW() AT TIME ZONE 'Asia/Manila')::date)'); $stmt->execute([$member['id']]); $checkedIn=(bool)$stmt->fetchColumn();
        $stmt=$pdo->prepare('SELECT points,reason,created_at FROM member_points_ledger WHERE member_id=? ORDER BY id DESC LIMIT 30'); $stmt->execute([$member['id']]); $history=$stmt->fetchAll();
    }
}
?><!doctype html><html lang="tl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Member Account | Nova Play</title><link rel="stylesheet" href="/assets/style.css"><style>
.member-wrap{max-width:680px;margin:30px auto;padding:0 16px 40px}.member-card{background:#17231c;border:1px solid #34483a;border-radius:18px;padding:22px;margin:16px 0;color:#f3f5ed}.member-card h1,.member-card h2{margin-top:0}.member-card label{display:block;margin:14px 0 6px}.member-card input{width:100%;padding:13px;border-radius:9px;border:1px solid #526454;background:#0e1711;color:white}.member-card button,.member-link{display:inline-block;border:0;border-radius:9px;padding:12px 18px;background:#d9b66d;color:#182016;font-weight:700;margin-top:14px;text-decoration:none}.member-muted{color:#b6c1b5}.member-error{color:#ffb3a9}.member-ledger{display:flex;justify-content:space-between;border-bottom:1px solid #34483a;padding:10px 0}.member-actions{display:flex;gap:10px;flex-wrap:wrap}.member-card button.secondary{background:#34483a;color:white}
</style></head><body class="nova-app"><header class="app-header"><a class="app-brand" href="/"><span class="app-logo">N</span><span>NOVA<span>PLAY</span></span></a><a class="deposit-cta" href="/">Lobby</a></header><main class="member-wrap">
<?php if ($error): ?><p class="member-error"><?=e($error)?></p><?php endif; ?><?php if ($notice): ?><p><?=e($notice)?></p><?php endif; ?>
<?php if ($member): ?>
<section class="member-card"><p class="member-muted">NOVA PLAY MEMBER</p><h1>Kumusta, <?=e($member['display_name'])?>!</h1><p><?=e($member['email'])?></p><p class="member-muted">Account created: <?=e(date('M d, Y',strtotime((string)$member['created_at'])))?></p><h2><?=number_format($points)?> free points</h2><p class="member-muted">Points are promotional, non-cash, non-transferable, and cannot be deposited or withdrawn.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="checkin"><button type="submit" <?=$checkedIn?'disabled':''?>><?=$checkedIn?'Checked in today':'Daily check-in +10 points'?></button></form><div class="member-actions"><a class="member-link" href="/?page=rewards">Rewards</a><a class="member-link" href="/?page=games">Game catalogue</a></div></section>
<section class="member-card"><h2>Points activity</h2><?php if (!$history): ?><p class="member-muted">Wala pang points activity.</p><?php endif; ?><?php foreach($history as $entry): ?><div class="member-ledger"><span><?=e($entry['reason'])?><br><small class="member-muted"><?=e(date('M d, Y H:i',strtotime((string)$entry['created_at'])))?></small></span><b>+<?=number_format((int)$entry['points'])?></b></div><?php endforeach; ?></section>
<section class="member-card"><h2>Transactions</h2><p class="member-muted">Walang cash wallet o financial transactions na pinoproseso sa site na ito. Walang deposit o withdrawal history dahil walang payment provider integration.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="logout"><button class="secondary" type="submit">Mag-sign out</button></form></section>
<?php else: ?>
<section class="member-card"><h1>Member sign in</h1><p class="member-muted">Mag-sign in para makita ang iyong profile at free points.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="login"><label>Email address</label><input type="email" name="email" maxlength="254" autocomplete="username" required><label>Password</label><input type="password" name="password" maxlength="200" autocomplete="current-password" required><button type="submit">Mag-sign in</button></form></section>
<section class="member-card"><h2>Gumawa ng account</h2><p class="member-muted">Gumamit ng valid na email at unique password na hindi bababa sa 12 characters.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="register"><label>Display name</label><input name="display_name" maxlength="40" required><label>Email address</label><input type="email" name="email" maxlength="254" autocomplete="email" required><label>Password</label><input type="password" name="password" minlength="12" maxlength="200" autocomplete="new-password" required><button type="submit">Create member account</button></form></section>
<?php endif; ?></main></body></html>