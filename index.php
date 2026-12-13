<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';
try {
    migrate();
    $pdo = db();
    $games = $pdo->query("SELECT id,title,category,description,tag FROM games WHERE active=TRUE ORDER BY id")->fetchAll();
    $promos = $pdo->query("SELECT title,body AS copy FROM promotions WHERE active=TRUE ORDER BY id")->fetchAll();
    $dbReady = true;
} catch (Throwable $ex) {
    http_response_code(503);
    $games = [];
    $promos = [];
    $dbReady = false;
}
$categories = array_values(array_unique(array_map(static fn($game) => $game['category'], $games)));
$icons = ['✧','☄','✦','➤','♢','◈'];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Explore the Nova Play gaming lobby, featured entertainment categories and platform updates."><meta name="theme-color" content="#080b16"><meta property="og:type" content="website"><meta property="og:title" content="Nova Play | Gaming Entertainment"><meta property="og:description" content="Discover featured gaming content, updates and entertainment highlights."><meta name="robots" content="index,follow">
<link rel="canonical" href="https://novagaming.ph/"><link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
<title>Nova Play | Game Lobby</title><link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/" aria-label="Nova Play home"><span class="brand-mark">N</span><span>NOVA<span class="brand-light">PLAY</span></span></a><nav id="primary-navigation" aria-label="Main navigation"><a href="#games">Discover</a><a href="#promos">Promotions</a><a href="#about">About</a><a class="nav-cta" href="#contact">Contact</a></nav><button class="menu" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation">☰</button></header>
<main>
<?php if (!$dbReady): ?><section class="section"><p class="eyebrow">TEMPORARILY UNAVAILABLE</p><h1>We’ll be <span>right back.</span></h1><p class="lead">Nova Play is performing a quick service check. Please try again shortly.</p></section><?php else: ?>
<section class="hero"><div class="hero-copy"><p class="eyebrow">WELCOME TO THE NOVA UNIVERSE</p><h1>Entertainment<br><span>Beyond Ordinary.</span></h1><p class="lead">Explore the Nova Play game lobby, browse featured categories and stay updated on new entertainment releases.</p><div class="hero-actions"><a class="btn primary" href="#games">Enter Game Lobby</a><a class="btn ghost" href="#promos">Latest Updates</a></div><p class="small-note">Provider integration is not connected yet. No games are currently launchable on this site.</p></div><div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="planet">N</div><span class="spark s1">✦</span><span class="spark s2">✧</span><span class="spark s3">✦</span></div></section>
<section class="ticker" aria-label="Nova Play themes"><span>✦ DISCOVER</span><span>✦ EXPLORE</span><span>✦ ENTERTAINMENT</span><span>✦ NOVA PLAY</span></section>
<section class="section" id="games"><div class="section-head"><div><p class="eyebrow">NOVA PLAY ARENA</p><h2>Game <span>Lobby</span></h2><p class="muted">Browse categories and catalogue listings.</p></div><div class="filters"><input id="search" type="search" placeholder="Search titles…" aria-label="Search titles"><select id="category" aria-label="Filter category"><option value="All">All categories</option><?php foreach ($categories as $category): ?><option value="<?=e($category)?>"><?=e($category)?></option><?php endforeach; ?></select></div></div><div class="game-grid" id="game-grid"><?php foreach ($games as $i=>$g): ?><article class="game-card" data-title="<?=e(strtolower($g['title']))?>" data-category="<?=e($g['category'])?>"><div class="game-art art-<?=$i%6?>"><span class="game-symbol" aria-hidden="true"><?=e($icons[$i%count($icons)])?></span><span class="tag"><?=e($g['tag'])?></span></div><div class="game-info"><div><p class="category"><?=e($g['category'])?></p><h3><?=e($g['title'])?></h3></div><button class="info-btn" type="button" data-title="<?=e($g['title'])?>" data-description="<?=e($g['description'])?>" aria-label="More information about <?=e($g['title'])?>">↗</button></div></article><?php endforeach; ?></div><p id="empty" class="empty" role="status" hidden>No titles match your search.</p><p class="lobby-notice"><strong>Game provider connection pending.</strong> These catalogue entries are for site layout and content management only. Real Playtime games will appear here only after an authorized provider integration is approved and connected.</p></section>
<section class="promo-section" id="promos"><div class="section-head"><div><p class="eyebrow">WHAT'S HAPPENING</p><h2>Nova <span>Highlights</span></h2></div></div><div class="promo-grid"><?php foreach ($promos as $i=>$p): ?><article class="promo-card"><span class="promo-number"><?=sprintf('%02d',$i+1)?></span><h3><?=e($p['title'])?></h3><p><?=e($p['copy'])?></p></article><?php endforeach; ?></div></section>
<section class="about section" id="about"><div><p class="eyebrow">OUR WORLD</p><h2>One destination.<br><span>Fresh discoveries.</span></h2></div><p class="about-copy">Nova Play is preparing its gaming platform and provider integrations. The lobby currently displays catalogue content only; no third-party games are hosted, launched or represented as playable here.</p></section>
<section class="contact" id="contact"><p class="eyebrow">STAY CONNECTED</p><h2>Have a question?</h2><p>For business and promotional enquiries, use the operator contact details published in the final site notice.</p><a class="btn primary" href="/privacy.php">Privacy &amp; contact details</a></section>
<?php endif; ?>
</main>
<footer><a class="brand" href="/"><span class="brand-mark">N</span><span>NOVA<span class="brand-light">PLAY</span></span></a><p>© <?=date('Y')?> Nova Play. All rights reserved.</p><p class="footer-note">Provider integration pending. No bets, deposits, withdrawals or real-money gaming services are available on this website.</p><div><a href="#about">About</a><a href="#contact">Contact</a><a href="/privacy.php">Privacy</a><a href="/terms.php">Terms</a><a href="/admin/">Admin</a></div></footer>
<div class="modal" id="modal" hidden><div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-copy"><button class="modal-close" type="button" aria-label="Close">×</button><p class="eyebrow">GAME INFORMATION</p><h2 id="modal-title"></h2><p id="modal-copy"></p><p class="small-note">Catalogue information only. Availability and provider details must be confirmed by the operator.</p></div></div>
<script src="/assets/app.js" defer></script>
</body></html>