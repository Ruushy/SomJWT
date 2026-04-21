<?php
require_once __DIR__ . '/../config/config.php';
if (jwt_logged_in()) { header('Location: ' . SITE_URL . '/pages/dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = jwt_login($_POST['username'] ?? '', $_POST['password'] ?? '');
    if ($res['ok']) { header('Location: ' . SITE_URL . '/pages/dashboard.php'); exit; }
    $err = $res['msg'];
}
?><!DOCTYPE html><html lang="so"><head><meta charset="UTF-8"><title>Login — SomJWT</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css"></head><body>
<nav class="navbar"><div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
  <a href="<?= SITE_URL ?>/" style="color:var(--text2);font-size:.82rem">← Home</a></nav>
<div class="auth-wrap"><div class="auth-card">
  <div style="text-align:center;margin-bottom:2rem">
    <div style="font-size:2rem;margin-bottom:.5rem">🔐</div>
    <h1 style="font-size:1.4rem;font-weight:800">SomJWT Academy</h1>
    <p style="color:var(--text3);font-size:.85rem;margin-top:4px">Account-kaaga ku gal</p></div>
  <?php if ($err): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>
  <form method="POST" style="margin-top:1rem">
    <div style="margin-bottom:1rem"><label class="form-label">Username</label>
      <input class="form-input" name="username" placeholder="username-kaaga" autocomplete="username"></div>
    <div style="margin-bottom:1.5rem"><label class="form-label">Password</label>
      <input class="form-input" name="password" type="password" placeholder="••••••••"></div>
    <button class="btn btn-primary" style="width:100%;justify-content:center;padding:11px">Login →</button>
  </form>
  <p style="text-align:center;margin-top:1.2rem;font-size:.83rem;color:var(--text3)">
    Account ma lihid? <a href="<?= SITE_URL ?>/pages/register.php">Register</a></p>
  <p style="text-align:center;margin-top:.5rem;font-size:.78rem;color:var(--text3)">Demo: demo / Demo@1234</p>
</div></div></body></html>
