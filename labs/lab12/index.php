<?php
$__labNum=12;require_once __DIR__.'/../../config/config.php';
$flag='JWT{p4ssw0rd_r3s3t_byp4ss}';$hasFlag=false;$result=null;
$valid='RESET_TOKEN_ABC123';
if(!empty($_POST['token'])||!empty($_POST['host'])){
    $hi=!empty($_POST['host'])&&stripos($_POST['host'],'attacker')!==false;
    $tr=!empty($_POST['token'])&&$_POST['token']===$valid;
    if($hi){$hasFlag=true;$result="Host header injection!\nHost: ".$_POST['host']."\nReset link: https://".$_POST['host']."/reset?token=SECRET\n\nToken intercepted by attacker!";}
    elseif($tr){$hasFlag=true;$result="Token reuse successful!\nToken: ".$_POST['token']."\nShould be invalidated after first use!\n\nPassword reset bypassed!";}
    else{$result="Hint: Token = RESET_TOKEN_ABC123 ama Host = attacker.com";}
}
?><!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lab 12 — SomJWT</title>
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Segoe UI',sans-serif;background:#07050f;color:#f5f3ff;min-height:100vh}nav{background:#0e0a1a;border-bottom:1px solid #2a1f4a;padding:.8rem 1.5rem;display:flex;justify-content:space-between;align-items:center}.brand{color:#8b5cf6;font-weight:800}.back{color:#6d28d9;font-size:.82rem;text-decoration:none}.wrap{max-width:860px;margin:2rem auto;padding:0 1.5rem}.hint{background:rgba(139,92,246,.07);border:1px solid rgba(139,92,246,.3);border-radius:10px;padding:.9rem 1.1rem;margin-bottom:1rem;font-size:.82rem;color:#c4b5fd;line-height:1.8}.hint code{background:#160f2a;padding:1px 7px;border-radius:4px;font-family:monospace;font-size:.78rem;color:#a78bfa}.card{background:#100d1e;border:1px solid #2a1f4a;border-radius:10px;padding:1.2rem;margin-bottom:.8rem}.card h3{font-size:.88rem;font-weight:700;margin-bottom:.8rem;color:#6d28d9}label{display:block;font-size:.72rem;color:#6d28d9;margin-bottom:4px;text-transform:uppercase}input[type=text]{width:100%;padding:9px 12px;background:#07050f;border:1px solid #2a1f4a;border-radius:7px;color:#f5f3ff;font-family:monospace;font-size:.88rem;outline:none;margin-bottom:.5rem}.btn{margin-top:.6rem;padding:9px 22px;background:#8b5cf6;color:#fff;border:none;border-radius:7px;cursor:pointer;font-weight:600;font-size:.85rem}.result{background:#030208;border:1px solid #2a1f4a;border-radius:8px;padding:1rem;margin-top:.8rem;font-family:monospace;font-size:.84rem;color:#c4b5fd;white-space:pre-wrap;line-height:1.7}.flag-box{background:rgba(16,185,129,.1);border:2px solid #10b981;border-radius:10px;padding:1.2rem;margin-top:.8rem;text-align:center}.flag-lbl{color:#065f46;font-size:.72rem;text-transform:uppercase;margin-bottom:6px}.flag-val{color:#10b981;font-family:monospace;font-size:1.1rem;font-weight:800}</style>
</head><body>
<nav><span class="brand">&#128272; SomJWT Lab 12: Password Reset Bypass</span><a href="javascript:history.back()" class="back">&#8592; Back</a></nav>
<div class="wrap">
  <div class="hint">&#128273; <b>Token reuse ama Host header injection!</b><br>
    Token: <code>RESET_TOKEN_ABC123</code> | Host: <code>attacker.com</code></div>
  <div class="card"><h3>&#128273; Password Reset</h3>
    <form method="POST">
      <label>Reset Token (reuse)</label>
      <input type="text" name="token" placeholder="RESET_TOKEN_ABC123" value="<?= h($_POST['token']??'') ?>">
      <label>Host Header (inject attacker domain)</label>
      <input type="text" name="host" placeholder="attacker.com" value="<?= h($_POST['host']??'') ?>">
      <button class="btn">Submit &#8594;</button>
    </form>
  </div>
  <?php if($result): ?><div class="card"><h3>&#128225; Response</h3>
    <div class="result"><?= nl2br(h($result)) ?></div>
    <?php if($hasFlag): ?><div class="flag-box"><div class="flag-lbl">&#128681; Password Reset Bypass!</div><div class="flag-val"><?= $flag ?></div></div><?php endif; ?>
  </div><?php endif; ?>
</div><script>document.cookie="flag=JWT{p4ssw0rd_r3s3t_byp4ss};path=/";</script></body></html>
