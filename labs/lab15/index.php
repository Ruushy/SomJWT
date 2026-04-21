<?php
$__labNum=15;require_once __DIR__.'/../../config/config.php';
$flag='JWT{s0mjwt_m4st3r_gr4d}';$hasFlag=false;$result=null;$err='';
function b64d($s){$s=str_replace(['-','_'],['+','/'],$s);$p=strlen($s)%4;if($p)$s.=str_repeat('=',(4-$p));$d=base64_decode($s);return $d?json_decode($d,true):null;}
function hs256v($t,$s){$p=explode('.',$t);if(count($p)!==3)return false;$c=rtrim(strtr(base64_encode(hash_hmac('sha256',$p[0].'.'.$p[1],$s,true)),'+/=','-_'),'=');return hash_equals($c,$p[2]);}
if(!empty($_POST['token'])){
    $t=trim($_POST['token']);$p=explode('.',$t);
    if(count($p)===3){
        $h=b64d($p[0]);$py=b64d($p[1]);
        $alg=strtolower($h['alg']??'');$role=strtolower($py['role']??'');
        $admin=in_array($role,['admin','administrator']);
        $none=in_array($alg,['none','','null'])&&$admin;
        $s1=hs256v($t,'secret')&&$admin;
        $s2=hs256v($t,'secret123')&&$admin;
        if($none||$s1||$s2){
            $hasFlag=true;
            $m=$none?'alg:none bypass':($s1?"weak secret 'secret'":"weak secret 'secret123'");
            $result="FINAL CTF COMPLETE!\nMethod: ".$m."\nrole: ".$py['role']."\n\nSomJWT Academy — All 15 Rooms Done!\nYou are a JWT Master!";}
        else{$result="alg='".$alg."' role='".$role."'\nTry: alg:none + role:admin\nOr: sign with 'secret'";}
    }else{$err='Token format khaldan!';}
}
?><!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lab 15 — SomJWT FINAL</title>
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Segoe UI',sans-serif;background:#07050f;color:#f5f3ff;min-height:100vh}nav{background:#0e0a1a;border-bottom:1px solid #2a1f4a;padding:.8rem 1.5rem;display:flex;justify-content:space-between;align-items:center}.brand{color:#8b5cf6;font-weight:800}.back{color:#6d28d9;font-size:.82rem;text-decoration:none}.wrap{max-width:860px;margin:2rem auto;padding:0 1.5rem}.hint{background:rgba(139,92,246,.07);border:1px solid rgba(139,92,246,.3);border-radius:10px;padding:.9rem 1.1rem;margin-bottom:1rem;font-size:.82rem;color:#c4b5fd;line-height:1.8}.hint code{background:#160f2a;padding:1px 7px;border-radius:4px;font-family:monospace;font-size:.72rem;color:#a78bfa;cursor:pointer}.card{background:#100d1e;border:1px solid #2a1f4a;border-radius:10px;padding:1.2rem;margin-bottom:.8rem}.card h3{font-size:.88rem;font-weight:700;margin-bottom:.8rem;color:#6d28d9}label{display:block;font-size:.72rem;color:#6d28d9;margin-bottom:4px;text-transform:uppercase}textarea{width:100%;padding:9px 12px;background:#07050f;border:1px solid #2a1f4a;border-radius:7px;color:#f5f3ff;font-family:monospace;font-size:.88rem;outline:none;height:90px;resize:vertical}.btn{margin-top:.6rem;padding:9px 22px;background:#8b5cf6;color:#fff;border:none;border-radius:7px;cursor:pointer;font-weight:600;font-size:.85rem}.result{background:#030208;border:1px solid #2a1f4a;border-radius:8px;padding:1rem;margin-top:.8rem;font-family:monospace;font-size:.84rem;color:#c4b5fd;white-space:pre-wrap;line-height:1.7}.err{background:rgba(139,92,246,.08);border:1px solid rgba(139,92,246,.2);color:#c4b5fd;padding:.6rem 1rem;border-radius:7px;font-size:.82rem;margin-top:.6rem}.flag-box{background:rgba(16,185,129,.1);border:2px solid #10b981;border-radius:10px;padding:1.5rem;margin-top:.8rem;text-align:center}.flag-lbl{color:#065f46;font-size:.78rem;text-transform:uppercase;margin-bottom:8px;font-weight:700}.flag-val{color:#10b981;font-family:monospace;font-size:1.2rem;font-weight:800}</style>
</head><body>
<nav><span class="brand">&#128272; SomJWT Lab 15: FINAL CTF BOSS &#127942;</span><a href="javascript:history.back()" class="back">&#8592; Back</a></nav>
<div class="wrap">
  <div class="hint">&#127942; <b>FINAL BOSS! alg:none ama weak secret "secret". role: admin!</b><br>
    alg:none: <code onclick="document.querySelector('textarea').value=this.textContent">eyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiIxIiwicm9sZSI6ImFkbWluIn0.</code>
  </div>
  <div class="card"><h3>&#127942; Final JWT Token</h3>
    <form method="POST">
      <label>Token (alg:none ama weak secret signed)</label>
      <textarea name="token" placeholder="eyJhbGciOiJub25lIn0.eyJyb2xlIjoiYWRtaW4ifQ."><?= h($_POST['token']??'') ?></textarea>
      <button class="btn">Submit Final Token &#8594;</button>
    </form>
  </div>
  <?php if($err): ?><div class="err">&#10060; <?= h($err) ?></div>
  <?php elseif($result): ?><div class="card"><h3>&#128225; Response</h3>
    <div class="result"><?= nl2br(h($result)) ?></div>
    <?php if($hasFlag): ?><div class="flag-box"><div class="flag-lbl">&#127942; FINAL FLAG — SomJWT Master!</div><div class="flag-val"><?= $flag ?></div></div><?php endif; ?>
  </div><?php endif; ?>
  <div class="card" style="border-color:#160f2a"><h3 style="color:#a78bfa">&#128218; Quick Reference</h3>
    <div class="result">alg:none: eyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiIxIiwicm9sZSI6ImFkbWluIn0.

Python (weak secret):
import jwt
jwt.encode({"role":"admin"}, "secret", "HS256")</div>
  </div>
</div><script>document.cookie="flag=JWT{s0mjwt_m4st3r_gr4d};path=/";</script></body></html>
