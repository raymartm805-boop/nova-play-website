<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
try {
    migrate();
    $pdo = db();
    $games = $pdo->query("SELECT id,title,category,description,tag FROM games WHERE active=TRUE ORDER BY id DESC")->fetchAll();
    $promos = $pdo->query("SELECT title,body AS copy FROM promotions WHERE active=TRUE ORDER BY id DESC")->fetchAll();
    $dbReady = true;
} catch (Throwable $ex) {
    $games=[]; $promos=[]; $dbReady=false;
}
$page = (string)($_GET['page'] ?? 'home');
$allowed = ['home','rewards','wallet','games','account'];
if (!in_array($page,$allowed,true)) $page='home';
$labels=['home'=>'Home','rewards'=>'Rewards','wallet'=>'Wallet','games'=>'Games','account'=>'Account'];
$icons=['home'=>'⌂','rewards'=>'🎁','wallet'=>'₱','games'=>'🎮','account'=>'♙'];
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#111813"><meta name="description" content="Nova Play entertainment lobby, rewards information and game catalogue.">
<link rel="canonical" href="https://novagaming.ph/"><link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<title><?=e($labels[$page])?> | Nova Play</title><link rel="stylesheet" href="/assets/style.css">
</head><body class="nova-app">
<header class="app-header">
<a class="app-brand" href="/"><span class="app-logo">N</span><span>NOVA<span>PLAY</span></span></a>
<div class="header-tools"><span class="balance-pill"><b>₱</b> 0.00 <small>↻</small></span><a class="deposit-cta" href="/?page=wallet">Deposit</a><button class="chat-btn" type="button" aria-label="Support information" data-info="Support chat is not connected yet. Please use the operator contact details on the website.">•••</button></div>
</header>
<main class="app-main">
<?php if (!$dbReady): ?><section class="app-panel"><h1>Temporarily unavailable</h1><p>Nova Play could not connect to its catalogue database. Please try again later.</p></section>
<?php elseif ($page==='home'): ?>
<section class="promo-banner home-banner"><div><span class="mini-label">WELCOME TO NOVA PLAY</span><h1>Discover<br><em>Something New</em></h1><p>Explore the lobby, featured titles and platform updates.</p><a class="gold-button" href="/?page=games">Explore Games</a></div><div class="banner-orb">✦</div></section>
<section class="promo-strip"><?php foreach(array_slice($promos,0,3) as $i=>$promo): ?><article class="strip-card strip-<?=$i?>"><small>NOVA UPDATE</small><strong><?=e($promo['title'])?></strong><span><?=e($promo['copy'])?></span></article><?php endforeach; ?></section>
<section class="app-section"><div class="section-title"><h2>Recently Added</h2><a href="/?page=games">See all ›</a></div><div class="game-row"><?php foreach(array_slice($games,0,6) as $i=>$game): ?><a class="mini-game game-tone-<?=$i%6?>" href="/?page=games"><span><?=['✦','♛','☀','❖','♠','◈'][$i%6]?></span><b><?=e($game['title'])?></b></a><?php endforeach; ?></div></section>
<section class="app-section"><div class="category-row"><a class="category-chip active" href="/?page=games">🔥<b>Hot</b></a><a class="category-chip" href="/?page=games">✧<b>Featured</b></a><a class="category-chip" href="/?page=games">🎰<b>Arcade</b></a><a class="category-chip" href="/?page=games">♢<b>Puzzle</b></a></div><div class="section-title"><h2>Hot Games</h2><a href="/?page=games">See all ›</a></div><div class="feature-grid"><?php foreach(array_slice($games,0,4) as $i=>$game): ?><a class="feature-game game-tone-<?=$i%6?>" href="/?page=games"><span class="hot-tag">Featured</span><div class="feature-art"><?=['♛','✦','☀','❖'][$i%4]?></div><strong><?=e($game['title'])?></strong><small><?=e($game['category'])?></small></a><?php endforeach; ?></div><p class="app-note">Game listings are catalogue previews. Real games are not launchable until an authorized provider connection is configured.</p></section>
<?php elseif ($page==='rewards'): ?>
<section class="app-section rewards-page"><div class="section-title"><h1>Rewards</h1><span class="vip-pill">NOVA CLUB</span></div><div class="vip-cards"><article class="vip-card"><small>MEMBERSHIP LEVEL</small><strong>VIP</strong><span>View membership details</span></article><article class="backpack-card"><small>MY BACKPACK</small><strong>Reward items</strong><span>Available after account integration</span></article></div>
<article class="checkin-card"><small>DAILY CHECK-IN</small><h2>Make Every Day<br><em>Count</em></h2><p>Check-in rewards preview</p><div class="reward-days"><?php foreach(['Day 1','Day 2','Day 3','Day 4','Day 5'] as $i=>$day): ?><div><span><?=['🎁','🎀','🎊','🎁','🎀'][$i]?></span><b><?=$day?></b></div><?php endforeach; ?></div><div class="progress-line"><span></span></div><p class="preview-message">Rewards and check-in tracking will be available after member accounts are implemented.</p><button class="outline-button" type="button" data-info="Daily check-in is a visual preview only. No reward is being issued or tracked.">View Rules</button></article>
<article class="task-card"><span>📋</span><div><b>Daily Tasks</b><p>Task and reward tracking is not connected.</p></div><span>›</span></article></section>
<?php elseif ($page==='wallet'): ?>
<section class="wallet-page"><div class="page-heading"><h1>Wallet</h1><small>Secure payment interface preview</small></div><div class="wallet-balance"><small>Wallet Balance</small><strong>₱0.00</strong><span>Wallet account is not connected</span></div><div class="wallet-tabs"><button class="selected" type="button">Deposit</button><button type="button" data-info="Withdrawals are unavailable because no wallet or payment provider is connected.">Withdraw</button></div><section class="wallet-form"><h2>Payment Methods</h2><div class="payment-methods"><?php foreach(['GCash','Maya','QRPH','Bank Transfer'] as $i=>$method): ?><button type="button" class="<?=$i===0?'selected':''?>" data-method="<?=e($method)?>"><span><?=['G','M','QR','▤'][$i]?></span><?=e($method)?></button><?php endforeach; ?></div><h2>Deposit Amount</h2><div class="amount-grid"><?php foreach([10,50,100,200,300,500,1000,5000,10000,50000] as $amount): ?><button type="button" data-amount="<?=$amount?>">₱<?=number_format($amount)?></button><?php endforeach; ?></div><label class="amount-input">₱ <input id="custom-amount" type="number" min="10" max="50000" placeholder="Enter Amount 10 - 50,000"></label><h2>Payment status</h2><p class="app-note">This is a design preview only. No deposits, payment requests or transfers can be processed on this website.</p><button class="gold-button full" type="button" data-info="Payment processing is not configured. No money has been collected or transferred.">Continue (Unavailable)</button></section></section>
<?php elseif ($page==='games'): ?>
<section class="app-section games-page"><div class="section-title"><h1>Games</h1><span class="live-pill">● CATALOGUE</span></div><label class="game-search">⌕ <input id="game-search" type="search" placeholder="Search games or providers..."></label><div class="category-row game-categories"><button class="category-chip active" data-filter="All">All</button><?php foreach(array_unique(array_column($games,'category')) as $cat): ?><button class="category-chip" data-filter="<?=e($cat)?>"><?=e($cat)?></button><?php endforeach; ?></div><div class="feature-grid games-grid"><?php foreach($games as $i=>$game): ?><article class="feature-game game-tone-<?=$i%6?>" data-game-title="<?=e(strtolower($game['title']))?>" data-game-category="<?=e($game['category'])?>"><span class="hot-tag"><?=e($game['tag'])?></span><div class="feature-art"><?=['♛','✦','☀','❖','♠','◈'][$i%6]?></div><strong><?=e($game['title'])?></strong><small><?=e($game['category'])?></small><button type="button" class="game-info-button" data-info="<?=e($game['description'])?>">Details</button></article><?php endforeach; ?></div><p id="no-games" class="app-note" hidden>No games found.</p><p class="app-note">These are catalogue entries only. Game provider launch links and playable game sessions are not connected.</p></section>
<?php else: ?>
<section class="account-page"><div class="page-heading"><h1>My Account</h1><small>Account overview preview</small></div><div class="profile-card"><div class="avatar">N</div><div><strong>Nova Player</strong><p>Member profile is not connected</p></div><span class="vip-pill">VIP</span></div><div class="account-shortcuts"><?php foreach(['Account details','Messages','Transactions','App','Help Center'] as $item): ?><button type="button" data-info="<?=e($item)?> is not available until member accounts are connected."><span><?=['♙','✉','↔','↓','?'][array_search($item,['Account details','Messages','Transactions','App','Help Center'],true)]?></span><?=e($item)?></button><?php endforeach; ?></div><div class="account-panel"><div><small>Wallet Balance</small><strong>₱0.00</strong></div><a class="gold-button" href="/?page=wallet">Wallet preview</a></div><div class="task-card"><span>🎁</span><div><b>My Backpack</b><p>Reward inventory is not connected.</p></div><span>›</span></div><div class="account-panel"><b>Account status</b><p>No player account or identity verification is configured on this site.</p></div></section>
<?php endif; ?>
</main>
<nav class="bottom-nav" aria-label="Main navigation"><?php foreach($labels as $key=>$label): ?><a class="<?=$page===$key?'active':''?>" href="/?page=<?=$key?>"><span><?=$icons[$key]?></span><b><?=e($label)?></b></a><?php endforeach; ?></nav>
<div class="info-modal" id="info-modal" hidden><div class="info-dialog" role="dialog" aria-modal="true" aria-labelledby="info-title"><button type="button" class="close-info" aria-label="Close">×</button><h2 id="info-title">Information</h2><p id="info-copy"></p></div></div>
<script src="/assets/app.js" defer></script>
</body></html>