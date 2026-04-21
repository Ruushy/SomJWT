<?php
require_once __DIR__ . '/../config/config.php';
if (jwt_logged_in()) { header('Location: ' . SITE_URL . '/pages/dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = jwt_register($_POST['username'] ?? '', $_POST['password'] ?? '', $_POST['email'] ?? '');
    if ($res['ok']) { jwt_login($_POST['username'], $_POST['password']); header('Location: ' . SITE_URL . '/pages/dashboard.php'); exit; }
    $err = $res['msg'];
}
?><!DOCTYPE html><html lang="so"><head><meta charset="UTF-8"><title>Register — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css"></head><body>
<nav class="navbar"><div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <a href="<?= SITE_URL ?>/" style="color:var(--text2);font-size:.82rem">← Home</a></nav>
<div class="auth-wrap"><div class="auth-card">
  <div style="text-align:center;margin-bottom:2rem">
    <div style="font-size:2rem;margin-bottom:.5rem">🔐</div>
    <h1 style="font-size:1.4rem;font-weight:800">Account Samee</h1></div>
  <?php if ($err): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>
  <form method="POST" style="margin-top:1rem">
    <div style="margin-bottom:1rem"><label class="form-label">Username</label>
      <input class="form-input" name="username" placeholder="username"></div>
    <div style="margin-bottom:1rem"><label class="form-label">Email (optional)</label>
      <input class="form-input" name="email" type="email" placeholder="email@example.com"></div>
    <div style="margin-bottom:1.5rem"><label class="form-label">Password</label>
      <input class="form-input" name="password" type="password" placeholder="6+ xaraf"></div>
    <button class="btn btn-primary" style="width:100%;justify-content:center;padding:11px">Account Samee →</button>
  </form>
  <p style="text-align:center;margin-top:1.2rem;font-size:.83rem;color:var(--text3)">
    Account ma lihid? <a href="<?= SITE_URL ?>/pages/login.php">Login</a></p>
</div></div></body></html>
