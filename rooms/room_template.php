<?php
require_once __DIR__ . '/../config/config.php';
jwt_require_login();
$user    = jwt_current_user();
$uid     = (int)$user['id'];
$room_row = $db->query("SELECT * FROM rooms WHERE room_number=$__roomNum LIMIT 1")->fetch_assoc();
if (!$room_row) { http_response_code(404); exit('Room not found'); }
$room_id = (int)$room_row['id'];
$status  = get_room_status($uid, $room_id);
if ($status === 'locked') { header('Location: ' . SITE_URL . '/pages/rooms.php'); exit; }
$real_step   = get_current_step($uid, $room_id);
$is_completed = ($status === 'completed');
if ($is_completed) {
    $step = isset($_GET['step'])&&is_numeric($_GET['step'])?max(0,min((int)$_GET['step'],5)):5;
} else {
    $step = $real_step;
    if (isset($_GET['step'])&&is_numeric($_GET['step'])) $step=min((int)$_GET['step'],$real_step);
}
$__lessons = require dirname(__FILE__) . '/room' . $__roomNum . '/lesson.php';
$tasks_q = $db->query("SELECT * FROM tasks WHERE room_id=$room_id ORDER BY task_number");
$tasks = [];
while ($t = $tasks_q->fetch_assoc()) $tasks[] = $t;
$cat_c = ['JWT Basics'=>'var(--purple)','JWT Attacks'=>'var(--pink)','Auth Bypass'=>'var(--cyan)','Advanced'=>'var(--yellow)'];
$clr = $cat_c[$room_row['category']] ?? 'var(--purple)';
$step_labels = ['📖 Casharka','📝 Task 1','📝 Task 2','📝 Task 3','📝 Task 4','🚩 Flag'];
?><!DOCTYPE html>
<html lang="so"><head>
<meta charset="UTF-8">
<title>Room <?= $__roomNum ?> — <?= h($room_row['title']) ?> — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head><body>
<nav class="navbar">
  <div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <ul class="navbar-nav">
    <li><a href="<?= SITE_URL ?>/pages/dashboard.php">Dashboard</a></li>
    <li><a href="<?= SITE_URL ?>/pages/rooms.php">Rooms</a></li>
    <li><a href="<?= SITE_URL ?>/pages/leaderboard.php">Leaderboard</a></li>
    <li><span class="nav-xp">⚡ <?= h($user['xp_points']) ?> XP</span></li>
    <li><a href="<?= SITE_URL ?>/pages/logout.php">Logout</a></li>
  </ul>
</nav>
<div class="container page-content">

  <div class="card card-glow" style="margin-bottom:1.2rem;background:linear-gradient(135deg,var(--bg2),var(--bg3))">
    <div class="flex-between">
      <div>
        <div style="font-size:.72rem;color:var(--text3);margin-bottom:4px">ROOM <?= $__roomNum ?></div>
        <h1 style="font-size:1.3rem;font-weight:800"><?= h($room_row['title']) ?></h1>
        <div style="margin-top:6px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
          <span style="color:<?= $clr ?>;border:1px solid <?= $clr ?>;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:700"><?= h($room_row['category']) ?></span>
          <span style="color:var(--purple);font-size:.8rem;font-weight:700">+<?= $room_row['xp_reward'] ?> XP</span>
          <?php if ($is_completed): ?><span style="color:var(--green);font-size:.8rem;font-weight:700">✅ Dhammaystay</span><?php endif; ?>
        </div>
      </div>
      <div style="display:flex;gap:.6rem;align-items:center;flex-wrap:wrap">
        <?php if ($is_completed): ?>
          <button class="btn-reset" onclick="resetRoom(<?= $room_id ?>)">🔄 Reset</button>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/labs/lab<?= $__roomNum ?>/" target="_blank" class="btn btn-outline" style="font-size:.82rem">🔬 Lab Fur →</a>
      </div>
    </div>
  </div>

  <?php if ($is_completed): ?>
  <div class="review-banner">
    <span>👁️ <b>Review Mode</b> — Casharka dib u arag ama Reset bilaaw.</span>
    <div style="display:flex;gap:6px">
      <a href="?step=0" class="btn btn-outline" style="font-size:.78rem;padding:5px 12px">📖 Casharka</a>
      <button class="btn-reset" onclick="resetRoom(<?= $room_id ?>)" style="font-size:.78rem;padding:5px 12px">🔄 Reset</button>
    </div>
  </div>
  <div class="step-nav">
    <?php foreach ($step_labels as $i=>$lbl): ?>
    <a href="?step=<?= $i ?>" class="<?= $step===$i?'active':'done' ?>">✓ <?= $lbl ?></a>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="step-bar" style="margin-bottom:1.5rem">
    <?php foreach ($step_labels as $i=>$lbl): ?>
    <div class="step-item <?= $i<$real_step?'done':($i===$real_step?'active':'') ?>"><?= $i<$real_step?'✓ ':'' ?><?= $lbl ?></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($step === 0): ?>
    <div class="card"><?= $__lessons['lesson'] ?></div>
    <?php if (!$is_completed): ?>
    <div style="text-align:right;margin-top:1rem">
      <button onclick="nextStep()" class="btn btn-primary">Tasks bilaaw →</button>
    </div>
    <?php endif; ?>

  <?php elseif ($step >= 1 && $step <= 4): ?>
    <?php $t = $tasks[$step-1] ?? null; if ($t): ?>
    <div class="card">
      <?= $__lessons[$step] ?? '' ?>
      <div style="border-top:1px solid var(--border);margin-top:1.5rem;padding-top:1.5rem">
        <div style="font-size:.72rem;color:var(--text3);text-transform:uppercase;margin-bottom:6px">📝 Task <?= $step ?></div>
        <div style="font-weight:700;font-size:1rem;margin-bottom:1rem"><?= h($t['question']) ?></div>
        <?php if ($is_completed): ?>
          <div style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.2);border-radius:8px;padding:.8rem 1rem">
            <span style="color:var(--text3);font-size:.75rem">✅ Jawaab: </span>
            <span style="color:var(--green);font-weight:700;font-family:monospace"><?= h($t['correct_answer']) ?></span>
          </div>
          <div class="locked-note">🔒 Review mode — Reset ku bilaab.</div>
        <?php else: ?>
          <div style="display:flex;gap:.8rem">
            <input class="form-input mono" id="task-answer-<?= $step ?>" placeholder="Jawaabta halkan geli..." style="flex:1">
            <button class="btn btn-primary" id="task-btn-<?= $step ?>" onclick="submitTask(<?= $room_id ?>,<?= $step ?>,<?= $step ?>)">Hubi →</button>
          </div>
          <div id="task-feedback-<?= $step ?>"></div>
          <?php if ($t['hint']): ?>
          <div style="margin-top:.8rem">
            <button onclick="this.nextElementSibling.style.display='block';this.style.display='none'" style="background:none;border:none;color:var(--text3);font-size:.78rem;cursor:pointer">💡 Hint muuji</button>
            <div style="display:none;color:var(--yellow);font-size:.82rem;margin-top:4px">💡 <?= h($t['hint']) ?></div>
          </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  <?php elseif ($step >= 5): ?>
    <div class="card">
      <?= $__lessons['flag'] ?? '<p>Lab-ka flag-ka raadi!</p>' ?>
      <div style="border-top:1px solid var(--border);margin-top:1.5rem;padding-top:1.5rem">
        <div style="font-size:.72rem;color:var(--text3);text-transform:uppercase;margin-bottom:6px">🚩 Flag Submit</div>
        <?php if ($is_completed): ?>
          <div style="background:rgba(16,185,129,.08);border:2px solid var(--green);border-radius:12px;padding:1.2rem;text-align:center;margin-bottom:1rem">
            <div style="color:var(--text3);font-size:.72rem;margin-bottom:6px">🚩 FLAG</div>
            <div style="color:var(--green);font-family:monospace;font-size:1.2rem;font-weight:800"><?= h($room_row['flag']) ?></div>
          </div>
          <div class="locked-note">🔒 Reset-ka ku bilaab haddaad mar kale rabto.</div>
        <?php else: ?>
          <div style="font-weight:700;margin-bottom:1rem">Lab-ka ku xal, flag-ka halkan geli:</div>
          <div style="display:flex;gap:.8rem">
            <input class="form-input mono" id="flag-input" placeholder="JWT{...}" style="flex:1">
            <button class="btn btn-success" id="flag-btn" onclick="submitFlag(<?= $room_id ?>)">🚩 Submit</button>
          </div>
          <div id="flag-feedback"></div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<div class="container">
  <div class="footer">
    <div class="footer-brand">🔐 SomJWT Academy</div>
    <div class="footer-links">
      <a href="https://t.me/hacking_akhlaaqyin" target="_blank">📱 Telegram</a>
      <a href="https://discord.gg/55GhmhcSY" target="_blank">💬 Discord</a>
      <a href="<?= SITE_URL ?>/pages/rooms.php">← Rooms</a>
    </div>
  </div>
</div>
<script src="<?= SITE_URL ?>/assets/js/app.js"></script>
<script>
function nextStep() {
  fetch(window.location.origin + '/ajax/check_task.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({room_id:<?= $room_id ?>, task_num:0, answer:'lesson', step:0})
  }).catch(()=>{});
  window.location.href = '?step=1';
}
</script>
</body></html>
