<?php
require_once __DIR__ . '/../config/config.php';
jwt_require_login();
$user = jwt_current_user();
$uid  = (int)$user['id'];
$rooms=$db->query("SELECT r.*,COALESCE(up.status,'locked') as status FROM rooms r LEFT JOIN user_progress up ON r.id=up.room_id AND up.user_id=$uid ORDER BY r.room_number");
$all=[];while($r=$rooms->fetch_assoc())$all[]=$r;
$done=count(array_filter($all,fn($r)=>$r['status']==='completed'));
$sections=[
  'JWT Basics'  =>['🟣','var(--purple)','rgba(139,92,246,.08)','Rooms 1–4 — JWT Aasaaska'],
  'JWT Attacks' =>['🔴','var(--pink)',  'rgba(236,72,153,.08)', 'Rooms 5–9 — Token Manipulation'],
  'Auth Bypass' =>['🔵','var(--cyan)',  'rgba(34,211,238,.08)', 'Rooms 10–14 — Authentication'],
  'Advanced'    =>['🟡','var(--yellow)','rgba(245,158,11,.08)', 'Room 15 — Final CTF'],
];
$diff_c=['Beginner'=>'var(--green)','Expert'=>'var(--yellow)','Master'=>'var(--pink)'];
?><!DOCTYPE html>
<html lang="so"><head><meta charset="UTF-8"><title>Rooms — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<style>
.rooms-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;margin-bottom:2rem}
.rcard{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:1.3rem;display:block;text-decoration:none;color:inherit;position:relative;overflow:hidden;transition:all .25s;animation:fadeUp .3s ease both}
.rcard::after{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--border);transition:background .25s}
.rcard:hover{border-color:var(--border2);transform:translateY(-2px);box-shadow:0 8px 28px rgba(139,92,246,.12)}
.rcard:hover::after,.rcard.unlocked::after{background:var(--purple)}
.rcard.completed::after{background:var(--green)}
.rcard.locked{opacity:.45;cursor:not-allowed;pointer-events:none}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
</style></head><body>
<nav class="navbar">
  <div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <ul class="navbar-nav">
    <li><a href="<?= SITE_URL ?>/pages/dashboard.php">Dashboard</a></li>
    <li><a href="<?= SITE_URL ?>/pages/rooms.php" class="active">Rooms</a></li>
    <li><a href="<?= SITE_URL ?>/pages/leaderboard.php">Leaderboard</a></li>
    <li><span class="nav-xp">⚡ <?= h($user['xp_points']) ?> XP</span></li>
    <li><a href="<?= SITE_URL ?>/pages/logout.php">Logout</a></li>
  </ul>
</nav>
<div class="container page-content">
  <div style="background:linear-gradient(135deg,#0e0a1a,#160f2a);border:1px solid var(--border);border-radius:16px;padding:1.8rem 2rem;margin-bottom:2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
    <div><div style="font-size:1.4rem;font-weight:900">🗺️ Rooms-ka</div>
      <div style="color:var(--text2);font-size:.85rem;margin-top:4px">15 Room · JWT + Auth Bypass</div></div>
    <div style="display:flex;gap:1.5rem">
      <div style="text-align:center"><div style="font-size:1.5rem;font-weight:900;color:var(--purple)"><?= $done ?>/15</div><div style="font-size:.7rem;color:var(--text3)">Done</div></div>
      <div style="text-align:center"><div style="font-size:1.5rem;font-weight:900;color:var(--pink)"><?= number_format($user['xp_points']) ?></div><div style="font-size:.7rem;color:var(--text3)">XP</div></div>
    </div>
  </div>
  <?php foreach($sections as $cat=>[$icon,$clr,$bg,$desc]):
    $group=array_filter($all,fn($r)=>$r['category']===$cat);
    $gdone=count(array_filter($group,fn($r)=>$r['status']==='completed'));
  ?>
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:1rem;padding-bottom:.8rem;border-bottom:1px solid var(--border)">
    <div style="width:40px;height:40px;border-radius:10px;background:<?= $bg ?>;display:flex;align-items:center;justify-content:center;font-size:1.2rem"><?= $icon ?></div>
    <div style="flex:1"><div style="font-weight:800;color:<?= $clr ?>;font-size:1rem"><?= $cat ?></div>
      <div style="font-size:.78rem;color:var(--text2)"><?= $desc ?></div></div>
    <div style="font-size:.82rem;color:var(--text3)"><?= $gdone ?>/<?= count($group) ?></div>
  </div>
  <div class="rooms-grid">
  <?php foreach($group as $idx=>$r):
    $s=$r['status'];$url=SITE_URL.'/rooms/room'.$r['room_number'].'/';
    $sc=$s==='completed'?'var(--green)':($s==='unlocked'?'var(--purple)':'var(--text3)');
    $st=$s==='completed'?'✅ Done':($s==='unlocked'?'▶ Bilaaw':'🔒');
    $dc=$diff_c[$r['difficulty']]??'var(--purple)';
    $delay=($idx%4)*0.07;
  ?>
  <a href="<?= $s!=='locked'?$url:'#' ?>" class="rcard <?= $s ?>" style="animation-delay:<?= $delay ?>s">
    <div style="display:flex;justify-content:space-between;margin-bottom:.7rem">
      <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text3)">Room <?= $r['room_number'] ?></div>
      <div style="font-size:.75rem;font-weight:700;color:<?= $sc ?>"><?= $st ?></div>
    </div>
    <div style="font-size:.95rem;font-weight:700;margin-bottom:.4rem"><?= h($r['title']) ?></div>
    <div style="font-size:.78rem;color:var(--text2);margin-bottom:.8rem;line-height:1.5"><?= h($r['description']) ?></div>
    <div style="display:flex;align-items:center;justify-content:space-between">
      <span style="color:<?= $dc ?>;font-size:.68rem;font-weight:700;border:1px solid <?= $dc ?>;padding:2px 10px;border-radius:20px"><?= $r['difficulty'] ?></span>
      <span style="color:var(--purple);font-size:.78rem;font-weight:700">+<?= $r['xp_reward'] ?> XP</span>
    </div>
  </a>
  <?php endforeach;?>
  </div>
  <?php endforeach;?>
  <div class="footer">
    <div class="footer-brand">🔐 SomJWT Academy</div>
    <div class="footer-links">
      <a href="https://t.me/hacking_akhlaaqyin" target="_blank">📱 Telegram</a>
      <a href="https://discord.gg/55GhmhcSY" target="_blank">💬 Discord</a>
    </div>
  </div>
</div></body></html>
