<?php
require_once __DIR__ . '/../config/config.php';
jwt_require_login();
$user = jwt_current_user();
$uid  = (int)$user['id'];
$chk = $db->query("SELECT COUNT(*) c FROM user_progress WHERE user_id=$uid")->fetch_assoc()['c'];
if ($chk == 0) {
    $rooms = $db->query("SELECT id,room_number FROM rooms ORDER BY room_number");
    while ($row = $rooms->fetch_assoc()) {
        $st = $row['room_number']==1?'unlocked':'locked';
        $db->query("INSERT IGNORE INTO user_progress (user_id,room_id,status,current_step) VALUES ($uid,{$row['id']},'$st',0)");
    }
}
$total=15;
$completed=(int)$db->query("SELECT COUNT(*) c FROM user_progress WHERE user_id=$uid AND status='completed'")->fetch_assoc()['c'];
$pct=$total>0?round($completed/$total*100):0;
$next=$db->query("SELECT r.* FROM rooms r JOIN user_progress up ON r.id=up.room_id WHERE up.user_id=$uid AND up.status='unlocked' ORDER BY r.room_number LIMIT 1")->fetch_assoc();
$prog=$db->query("SELECT r.room_number,r.title,r.difficulty,r.category,r.xp_reward,COALESCE(up.status,'locked') as status FROM rooms r LEFT JOIN user_progress up ON r.id=up.room_id AND up.user_id=$uid ORDER BY r.room_number");
?><!DOCTYPE html>
<html lang="so"><head><meta charset="UTF-8"><title>Dashboard — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<style>
.dash-hero{background:linear-gradient(135deg,#0e0a1a,#160f2a);border:1px solid var(--border);border-radius:16px;padding:2rem;margin-bottom:1.5rem;position:relative;overflow:hidden}
.dash-hero::before{content:'';position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:radial-gradient(circle,rgba(139,92,246,.15) 0%,transparent 70%);border-radius:50%}
.stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem}
.stat-box{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:1.2rem;text-align:center}
.stat-box:hover{border-color:var(--purple)}
.stat-box .val{font-size:2rem;font-weight:900;color:var(--purple)}
.stat-box .lbl{font-size:.72rem;color:var(--text3)}
.rooms-mini{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:.8rem}
.room-mini{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:1rem;display:flex;align-items:center;gap:.8rem;text-decoration:none;color:inherit;transition:all .2s}
.room-mini:hover{border-color:var(--purple);transform:translateX(3px)}
.room-mini.locked{opacity:.4;pointer-events:none}
</style></head><body>
<nav class="navbar">
  <div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <ul class="navbar-nav">
    <li><a href="<?= SITE_URL ?>/pages/dashboard.php" class="active">Dashboard</a></li>
    <li><a href="<?= SITE_URL ?>/pages/rooms.php">Rooms</a></li>
    <li><a href="<?= SITE_URL ?>/pages/leaderboard.php">Leaderboard</a></li>
    <li><span class="nav-xp">⚡ <?= h($user['xp_points']) ?> XP</span></li>
    <li><a href="<?= SITE_URL ?>/pages/logout.php">Logout</a></li>
  </ul>
</nav>
<div class="container page-content">
  <div class="dash-hero anim">
    <div style="display:inline-flex;align-items:center;gap:8px;background:var(--purple-dim);border:1px solid var(--border2);color:var(--purple);padding:5px 14px;border-radius:20px;font-size:.82rem;font-weight:700;margin-bottom:1rem">
      🔐 <?= h($user['rank_title']) ?></div>
    <div style="font-size:1.6rem;font-weight:900;margin-bottom:.3rem">Soo dhawoow, <span style="color:var(--purple)"><?= h($user['username']) ?></span>! 👋</div>
    <div style="color:var(--text2);font-size:.9rem"><?= $completed>0?"$completed room baad dhamaysatay — sii wad!":"Room 1 bilaaw — JWT Master noqo!" ?></div>
    <div style="background:rgba(255,255,255,.05);border-radius:999px;height:10px;overflow:hidden;margin:1rem 0 .4rem">
      <div id="pbar" style="width:0%;height:100%;background:linear-gradient(90deg,#8b5cf6,#ec4899);border-radius:999px;transition:width 1s ease"></div>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--text3)">
      <span><?= $completed ?>/<?= $total ?> rooms</span><span><?= $pct ?>%</span>
    </div>
  </div>
  <div class="stat-grid anim anim-2">
    <div class="stat-box"><div class="val"><?= $completed ?></div><div class="lbl">Rooms Done</div></div>
    <div class="stat-box"><div class="val" style="color:var(--pink)"><?= number_format($user['xp_points']) ?></div><div class="lbl">XP Points</div></div>
    <div class="stat-box"><div class="val" style="color:var(--green)"><?= $total-$completed ?></div><div class="lbl">Rooms Hadhay</div></div>
  </div>
  <?php if ($next): ?>
  <div class="anim anim-3" style="margin-bottom:1.5rem">
    <div class="section-title">▶ Sii Wad</div>
    <div style="background:var(--purple-dim);border:1px solid var(--border2);border-radius:12px;padding:1.2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap">
      <div>
        <div style="font-size:.72rem;color:var(--text3)">ROOM <?= $next['room_number'] ?></div>
        <div style="font-weight:700;font-size:1.05rem;margin-top:2px"><?= h($next['title']) ?></div>
        <div style="color:var(--text2);font-size:.8rem;margin-top:4px">+<?= $next['xp_reward'] ?> XP</div>
      </div>
      <a href="<?= SITE_URL ?>/rooms/room<?= $next['room_number'] ?>/" class="btn btn-primary">Bilaaw Room <?= $next['room_number'] ?> →</a>
    </div>
  </div>
  <?php endif; ?>
  <div class="anim anim-4">
    <div class="section-title">📋 Rooms-kaaga</div>
    <div class="rooms-mini">
    <?php
    $cat_c=['JWT Basics'=>'var(--purple)','JWT Attacks'=>'var(--pink)','Auth Bypass'=>'var(--cyan)','Advanced'=>'var(--yellow)'];
    while($row=$prog->fetch_assoc()):
      $s=$row['status'];
      $url=SITE_URL.'/rooms/room'.$row['room_number'].'/';
      $icon=$s==='completed'?'✅':($s==='unlocked'?'▶':'🔒');
      $bg=$s==='completed'?'rgba(16,185,129,.15)':($s==='unlocked'?'var(--purple-dim)':'rgba(255,255,255,.03)');
      $clr=$cat_c[$row['category']]??'var(--purple)';
    ?>
    <a href="<?= $s!=='locked'?$url:'#' ?>" class="room-mini <?= $s==='locked'?'locked':'' ?>">
      <div style="width:34px;height:34px;border-radius:8px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;font-size:.82rem;flex-shrink:0"><?= $icon ?></div>
      <div style="flex:1;min-width:0">
        <div style="font-size:.84rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= h($row['title']) ?></div>
        <div style="font-size:.72rem;color:var(--text3);margin-top:2px">R<?= $row['room_number'] ?> · <span style="color:<?= $clr ?>"><?= h($row['category']) ?></span> · +<?= $row['xp_reward'] ?> XP</div>
      </div>
    </a>
    <?php endwhile; ?>
    </div>
  </div>
  <div class="footer">
    <div><div class="footer-brand">🔐 SomJWT Academy</div></div>
    <div class="footer-links">
      <a href="https://t.me/hacking_akhlaaqyin" target="_blank">📱 Telegram</a>
      <a href="https://discord.gg/55GhmhcSY" target="_blank">💬 Discord</a>
    </div>
  </div>
</div>
<script src="<?= SITE_URL ?>/assets/js/app.js"></script>
<script>setTimeout(()=>{document.getElementById('pbar').style.width='<?= $pct ?>%'},100)</script>
</body></html>
