<?php
require_once __DIR__ . '/../config/config.php';
jwt_require_login();
$user=jwt_current_user();
$rows=[];
$lb=$db->query("SELECT username,xp_points,rank_title,(SELECT COUNT(*) FROM user_progress up WHERE up.user_id=users.id AND up.status='completed') as rooms_done FROM users ORDER BY xp_points DESC LIMIT 20");
while($r=$lb->fetch_assoc())$rows[]=$r;
?><!DOCTYPE html><html lang="so"><head><meta charset="UTF-8"><title>Leaderboard — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css"></head><body>
<nav class="navbar">
  <div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <ul class="navbar-nav">
    <li><a href="<?= SITE_URL ?>/pages/dashboard.php">Dashboard</a></li>
    <li><a href="<?= SITE_URL ?>/pages/rooms.php">Rooms</a></li>
    <li><a href="<?= SITE_URL ?>/pages/leaderboard.php" class="active">Leaderboard</a></li>
    <li><span class="nav-xp">⚡ <?= h($user['xp_points']) ?> XP</span></li>
    <li><a href="<?= SITE_URL ?>/pages/logout.php">Logout</a></li>
  </ul>
</nav>
<div class="container page-content">
  <h1 style="font-size:1.5rem;font-weight:800;margin-bottom:1.5rem">🏆 Leaderboard</h1>
  <div class="card" style="padding:0;overflow:hidden">
    <div class="lb-row" style="background:var(--bg3)">
      <div style="width:40px;font-size:.72rem;color:var(--text3)">#</div>
      <div style="flex:1;font-size:.72rem;color:var(--text3)">User</div>
      <div style="width:80px;text-align:center;font-size:.72rem;color:var(--text3)">Rooms</div>
      <div style="width:80px;text-align:right;font-size:.72rem;color:var(--text3)">XP</div>
    </div>
    <?php foreach($rows as $i=>$r):$medals=['🥇','🥈','🥉'];$me=$r['username']===$user['username'];?>
    <div class="lb-row" style="<?= $me?'background:var(--purple-dim);border-left:3px solid var(--purple)':'' ?>">
      <div style="width:40px;font-weight:700;color:var(--text3)"><?= $i<3?$medals[$i]:$i+1 ?></div>
      <div style="flex:1">
        <div style="font-size:.88rem;font-weight:700<?= $me?';color:var(--purple)':'' ?>"><?= h($r['username']) ?><?= $me?' (Adiga)':'' ?></div>
        <div style="font-size:.72rem;color:var(--text3)"><?= h($r['rank_title']) ?></div>
      </div>
      <div style="width:80px;text-align:center;color:var(--green);font-size:.82rem"><?= $r['rooms_done'] ?>/15</div>
      <div style="width:80px;text-align:right;font-weight:700;color:var(--purple)"><?= number_format($r['xp_points']) ?></div>
    </div>
    <?php endforeach;?>
  </div>
  <div class="footer">
    <div class="footer-brand">🔐 SomJWT Academy</div>
    <div class="footer-links">
      <a href="https://t.me/hacking_akhlaaqyin" target="_blank">📱 Telegram</a>
      <a href="https://discord.gg/55GhmhcSY" target="_blank">💬 Discord</a>
    </div>
  </div>
</div></body></html>
