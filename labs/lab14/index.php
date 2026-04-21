<?php
$__labNum=14;require_once __DIR__.'/../../config/config.php';
$flag='JWT{jwt_1d0r_ch41n}';$hasFlag=false;$result=null;
function b64d($s){$s=str_replace(['-','_'],['+','/'],$s);$p=strlen($s)%4;if($p)$s.=str_repeat('=',(4-$p));$d=base64_decode($s);return $d?json_decode($d,true):null;}
if(!empty($_POST['token'])&&!empty($_POST['user_id'])){
    $t=trim($_POST['token']);$p=explode('.',$t);
    if(count($p)===3){
        $py=b64d($p[1]);
        $sub=strtolower($py['sub']??'');$role=strtolower($py['role']??'');
        $uid=$_POST['user_id'];
        $admin_sub=in_array($sub,['1','user:1','admin']);
        $admin_role=in_array($role,['admin','administrator']);
        $admin_uid=in_array($uid,['1','admin']);
        if(($admin_sub||$admin_role)&&$admin_uid){
            $hasFlag=true;$result="JWT + IDOR Chain successful!\nsub: ".$py['sub']."\nuser_id: ".$uid."\n\nAdmin account data accessed!\nChain: JWT manipulation + IDOR = P1 Critical!";}
        else{$result="sub='".$py['sub']."' role='".$role."' user_id='".$uid."'\nHint: sub='user:1', role='admin', user_id='1'";}
    }else{$result='Token format khaldan!';}
}
?><!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lab 14 — SomJWT</title>
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Segoe UI',sans-serif;background:#07050f;color:#f5f3ff;min-height:100vh}nav{background:#0e0a1a;border-bottom:1px solid #2a1f4a;padding:.8rem 1.5rem;display:flex;justify-content:space-between;align-items:center}.brand{color:#8b5cf6;font-weight:800}.back{color:#6d28d9;font-size:.82rem;text-decoration:none}.wrap{max-width:860px;margin:2rem auto;padding:0 1.5rem}.hint{background:rgba(139,92,246,.07);border:1px solid rgba(139,92,246,.3);border-radius:10px;padding:.9rem 1.1rem;margin-bottom:1rem;font-size:.82rem;color:#c4b5fd;line-height:1.8}.hint code{background:#160f2a;padding:1px 7px;border-radius:4px;font-family:monospace;font-size:.72rem;color:#a78bfa;cursor:pointer}.card{background:#100d1e;border:1px solid #2a1f4a;border-radius:10px;padding:1.2rem;margin-bottom:.8rem}.card h3{font-size:.88rem;font-weight:700;margin-bottom:.8rem;color:#6d28d9}label{display:block;font-size:.72rem;color:#6d28d9;margin-bottom:4px;text-transform:uppercase}textarea,input[type=text]{width:100%;padding:9px 12px;background:#07050f;border:1px solid #2a1f4a;border-radius:7px;color:#f5f3ff;font-family:monospace;font-size:.88rem;outline:none}textarea{height:80px;resize:vertical;margin-bottom:.5rem}.btn{margin-top:.6rem;padding:9px 22px;background:#8b5cf6;color:#fff;border:none;border-radius:7px;cursor:pointer;font-weight:600;font-size:.85rem}.result{background:#030208;border:1px solid #2a1f4a;border-radius:8px;padding:1rem;margin-top:.8rem;font-family:monospace;font-size:.84rem;color:#c4b5fd;white-space:pre-wrap;line-height:1.7}.flag-box{background:rgba(16,185,129,.1);border:2px solid #10b981;border-radius:10px;padding:1.2rem;margin-top:.8rem;text-align:center}.flag-lbl{color:#065f46;font-size:.72rem;text-transform:uppercase;margin-bottom:6px}.flag-val{color:#10b981;font-family:monospace;font-size:1.1rem;font-weight:800}</style>
</head><body>
<nav><span class="brand">&#128272; SomJWT Lab 14: JWT + IDOR Chain</span><a href="javascript:history.back()" class="back">&#8592; Back</a></nav>
<div class="wrap">
  <div class="hint">&#9935; <b>JWT sub claim bedel + IDOR chain!</b><br>
    Token: <code onclick="document.querySelector('textarea').value=this.textContent">eyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiJ1c2VyOjEiLCJyb2xlIjoiYWRtaW4ifQ.</code><br>
    user_id: <code>1</code></div>
  <div class="card"><h3>&#9935; JWT + IDOR Chain Attack</h3>
    <form method="POST">
      <label>Forged JWT (sub: user:1, role: admin)</label>
      <textarea name="token" placeholder="eyJhbGciOiJub25lIn0.eyJzdWIiOiJ1c2VyOjEiLCJyb2xlIjoiYWRtaW4ifQ."><?= h($_POST['token']??'') ?></textarea>
      <label>User ID (IDOR target)</label>
      <input type="text" name="user_id" placeholder="1" value="<?= h($_POST['user_id']??'') ?>">
      <button class="btn">Access User Data &#8594;</button>
    </form>
  </div>
  <?php if($result): ?><div class="card"><h3>&#128225; Response</h3>
    <div class="result"><?= nl2br(h($result)) ?></div>
    <?php if($hasFlag): ?><div class="flag-box"><div class="flag-lbl">&#128681; JWT + IDOR Chain!</div><div class="flag-val"><?= $flag ?></div></div><?php endif; ?>
  </div><?php endif; ?>
</div><script>document.cookie="flag=JWT{jwt_1d0r_ch41n};path=/";</script></body></html>
