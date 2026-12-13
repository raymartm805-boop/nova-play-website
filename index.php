<?php
declare(strict_types=1);
$games = [
  ['title'=>'Nova Legends','category'=>'Adventure','description'=>'Explore a vibrant fantasy world in this sample game listing.','tag'=>'Featured'],
  ['title'=>'Starlight Quest','category'=>'Adventure','description'=>'A space-themed adventure from our illustrative catalogue.','tag'=>'New'],
  ['title'=>'Golden Reel','category'=>'Arcade','description'=>'A casual arcade-style title shown for catalogue layout purposes.','tag'=>'Popular'],
  ['title'=>'Neon Dash','category'=>'Arcade','description'=>'Fast-paced reflex gameplay in a neon world.','tag'=>'Arcade'],
  ['title'=>'Mystic Cards','category'=>'Card','description'=>'A strategy card-game concept in the Nova catalogue.','tag'=>'Strategy'],
  ['title'=>'Ocean Match','category'=>'Puzzle','description'=>'A relaxing match-style puzzle experience.','tag'=>'Puzzle'],
];
$promos = [
 ['title'=>'Welcome to Nova Play','copy'=>'Discover our latest entertainment updates and featured content.'],
 ['title'=>'Explore the Catalogue','copy'=>'Browse categories and learn more about featured titles.'],
 ['title'=>'Play Responsibly','copy'=>'Take breaks, set limits, and keep entertainment within your means.'],
];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Discover gaming entertainment updates, featured titles and promotional highlights from Nova Play."><meta name="theme-color" content="#080b16"><meta property="og:type" content="website"><meta property="og:title" content="Nova Play | Gaming Entertainment"><meta property="og:description" content="Discover featured gaming content, updates and entertainment highlights."><meta name="robots" content="index,follow">
<link rel="canonical" href="https://novagaming.ph/"><link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
<title>Nova Play | Gaming Entertainment</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/" aria-label="Nova Play home"><span class="brand-mark">N</span><span>NOVA<span class="brand-light">PLAY</span></span></a><nav aria-label="Main navigation"><a href="#games">Discover</a><a href="#promos">Promotions</a><a href="#about">About</a><a class="nav-cta" href="#contact">Contact</a></nav><button class="menu" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation">☰</button></header>
<main>
<section class="hero"><div class="hero-copy"><p class="eyebrow">WELCOME TO THE NOVA UNIVERSE</p><h1>Entertainment<br><span>Beyond Ordinary.</span></h1><p class="lead">Discover featured gaming content, updates and entertainment highlights — all in one place.</p><div class="hero-actions"><a class="btn primary" href="#games">Explore Games</a><a class="btn ghost" href="#about">Learn More</a></div><p class="small-note">Promotional information only. No wagering or payment services are provided on this website.</p></div><div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="planet">N</div><span class="spark s1">✦</span><span class="spark s2">✧</span><span class="spark s3">✦</span></div></section>
<section class="ticker" aria-label="Nova Play themes"><span>✦ DISCOVER</span><span>✦ EXPLORE</span><span>✦ ENTERTAINMENT</span><span>✦ NOVA PLAY</span></section>
<section class="section" id="games"><div class="section-head"><div><p class="eyebrow">THE COLLECTION</p><h2>Featured <span>Games</span></h2><p class="muted">Browse our illustrative catalogue of featured titles.</p></div><div class="filters"><input id="search" type="search" placeholder="Search titles…" aria-label="Search titles"><select id="category" aria-label="Filter category"><option value="All">All categories</option><option>Adventure</option><option>Arcade</option><option>Card</option><option>Puzzle</option></select></div></div><div class="game-grid" id="game-grid"><?php foreach($games as $i=>$g): ?><article class="game-card" data-title="<?=htmlspecialchars(strtolower($g['title']), ENT_QUOTES, 'UTF-8')?>" data-category="<?=htmlspecialchars($g['category'], ENT_QUOTES, 'UTF-8')?>"><div class="game-art art-<?=$i%6?>"><span class="game-symbol" aria-hidden="true"><?=['✧','☄','✦','➤','♢','◈'][$i]?></span><span class="tag"><?=htmlspecialchars($g['tag'], ENT_QUOTES, 'UTF-8')?></span></div><div class="game-info"><div><p class="category"><?=htmlspecialchars($g['category'], ENT_QUOTES, 'UTF-8')?></p><h3><?=htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8')?></h3></div><button class="info-btn" type="button" data-title="<?=htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8')?>" data-description="<?=htmlspecialchars($g['description'], ENT_QUOTES, 'UTF-8')?>" aria-label="More information about <?=htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8')?>">↗</button></div></article><?php endforeach; ?></div><p id="empty" class="empty" role="status" hidden>No titles match your search.</p></section>
<section class="promo-section" id="promos"><div class="section-head"><div><p class="eyebrow">WHAT'S HAPPENING</p><h2>Nova <span>Highlights</span></h2></div></div><div class="promo-grid"><?php foreach($promos as $i=>$p): ?><article class="promo-card"><span class="promo-number">0<?=$i+1?></span><h3><?=htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8')?></h3><p><?=htmlspecialchars($p['copy'], ENT_QUOTES, 'UTF-8')?></p></article><?php endforeach; ?></div></section>
<section class="about section" id="about"><div><p class="eyebrow">OUR WORLD</p><h2>One destination.<br><span>Fresh discoveries.</span></h2></div><p class="about-copy">Nova Play is a promotional entertainment website designed to present gaming-related content, featured titles and updates. Game names and descriptions currently displayed are illustrative placeholders and do not represent live provider integrations.</p></section>
<section class="contact" id="contact"><p class="eyebrow">STAY CONNECTED</p><h2>Have a question?</h2><p>Contact the Nova Play team for business and promotional enquiries.</p><a class="btn primary" href="mailto:hello@novagaming.ph">Email Nova Play</a></section>
</main>
<footer><a class="brand" href="/"><span class="brand-mark">N</span><span>NOVA<span class="brand-light">PLAY</span></span></a><p>© <?=date('Y')?> Nova Play. All rights reserved.</p><p class="footer-note">Promotional content only. This website does not accept bets, deposits or withdrawals, and does not provide real-money gaming services.</p><div><a href="#about">About</a><a href="#contact">Contact</a><a href="/privacy.php">Privacy</a><a href="/terms.php">Terms</a></div></footer>
<div class="modal" id="modal" hidden><div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-copy"><button class="modal-close" type="button" aria-label="Close">×</button><p class="eyebrow">GAME INFORMATION</p><h2 id="modal-title"></h2><p id="modal-copy"></p><p class="small-note">Catalogue preview only. Availability and provider details have not been connected.</p></div></div>
<script src="/assets/app.js" defer></script>
</body></html>