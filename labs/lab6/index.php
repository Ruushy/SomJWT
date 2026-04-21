<?php
$__labNum=6;
require_once __DIR__.'/../../config/config.php';
$flag='JWT{w34k_s3cr3t_cr4ck3d}';$secret='secret123';
$hasFlag=false;$result=null;$err='';
function b64d($s){$s=str_replace(['-','_'],['+','/'],$s);$p=strlen($s)%4;if($p)$s.=str_repeat('=',(4-$p));$d=base64_decode($s);return $d?json_decode($d,true):null;}
function hs256v($t,$s){$p=explode('.',$t);if(count($p)!==3)return false;$c=rtrim(strtr(base64_encode(hash_hmac('sha256',$p[0].'.'.$p[1],$s,true)),'+/=','-_'),'=');return hash_equals($c,$p[2]);}
if(!empty($_POST['token'])){
    $t=trim($_POST['token']);$p=explode('.',$t);
    if(count($p)===3){
        $py=b64d($p[1]);$role=strtolower($py['role']??'');
        if(hs256v($t,$secret)&&in_array($role,['admin','administrator'])){
            $hasFlag=true;$result="Signature valid! Secret = 'secret123'\nRole: ".$py['role']."\n\nAdmin access granted!";
        }elseif(hs256v($t,$secret)){
            $result="Signature valid! But role='".$role."' -- admin ku bedel!";
        }else{
            $result="Signature invalid.\nSecret = 'secret123'\nPython: jwt.encode({'role':'admin'}, 'secret123', 'HS256')";
        }
    }else{$err='Token format khaldan!';}
}
?><!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lab 6 — SomJWT</title>
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Segoe UI',sans-serif;background:#07050f;color:#f5f3ff;min-height:100vh}nav{background:#0e0a1a;border-bottom:1px solid #2a1f4a;padding:.8rem 1.5rem;display:flex;justify-content:space-between;align-items:center}.brand{color:#8b5cf6;font-weight:800;font-size:.95rem}.back{color:#6d28d9;font-size:.82rem;text-decoration:none}.wrap{max-width:860px;margin:2rem auto;padding:0 1.5rem}.hint{background:rgba(139,92,246,.07);border:1px solid rgba(139,92,246,.3);border-radius:10px;padding:.9rem 1.1rem;margin-bottom:1rem;font-size:.82rem;color:#c4b5fd;line-height:1.8}.hint code{background:#160f2a;padding:1px 7px;border-radius:4px;font-family:monospace;font-size:.78rem;color:#a78bfa}.card{background:#100d1e;border:1px solid #2a1f4a;border-radius:10px;padding:1.2rem;margin-bottom:.8rem}.card h3{font-size:.88rem;font-weight:700;margin-bottom:.8rem;color:#6d28d9}label{display:block;font-size:.72rem;color:#6d28d9;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em}textarea{width:100%;padding:9px 12px;background:#07050f;border:1px solid #2a1f4a;border-radius:7px;color:#f5f3ff;font-family:monospace;font-size:.88rem;outline:none;height:90px;resize:vertical}.btn{margin-top:.6rem;padding:9px 22px;background:#8b5cf6;color:#fff;border:none;border-radius:7px;cursor:pointer;font-weight:600;font-size:.85rem}.result{background:#030208;border:1px solid #2a1f4a;border-radius:8px;padding:1rem;margin-top:.8rem;font-family:monospace;font-size:.84rem;color:#c4b5fd;white-space:pre-wrap;word-break:break-all;line-height:1.7}.err{background:rgba(139,92,246,.08);border:1px solid rgba(139,92,246,.2);color:#c4b5fd;padding:.6rem 1rem;border-radius:7px;font-size:.82rem;margin-top:.6rem}.flag-box{background:rgba(16,185,129,.1);border:2px solid #10b981;border-radius:10px;padding:1.2rem;margin-top:.8rem;text-align:center}.flag-lbl{color:#065f46;font-size:.72rem;text-transform:uppercase;margin-bottom:6px}.flag-val{color:#10b981;font-family:monospace;font-size:1.1rem;font-weight:800}</style>
</head><body>
<nav><span class="brand">🔐 SomJWT Lab 6: Weak Secret Crack</span><a href="javascript:history.back()" class="back">← Back</a></nav>
<div class="wrap">
  <div class="hint">🔓 <b>Cracked secret = "secret123". Token forge garei, role admin ku geli!</b><br>
    Python: <code>jwt.encode({"role":"admin"}, "secret123", "HS256")</code></div>
  <div class="card"><h3>🔑 Forged Token (secret123)</h3>
    <form method="POST"><label>Token</label>
      <textarea name="token" placeholder="eyJhbGciOiJIUzI1NiJ9.eyJyb2xlIjoiYWRtaW4ifQ.sig"><?= h($_POST['token']??'') ?></textarea>
      <button class="btn">Submit →</button>
    </form>
  </div>
  <?php if($err):?><div class="err">❌ <?= h($err) ?></div>
  <?php elseif($result):?><div class="card"><h3>📡 Response</h3>
    <div class="result"><?= nl2br(h($result)) ?></div>
    <?php if($hasFlag):?><div class="flag-box"><div class="flag-lbl">🚩 Weak Secret Cracked!</div><div class="flag-val"><?= $flag ?></div></div><?php endif;?>
  </div><?php endif;?>
  <div class="card" style="border-color:#160f2a"><h3 style="color:#a78bfa">📖 Python Code</h3>
    <div class="result">import jwt
token = jwt.encode(
    {"sub":"1","role":"admin"},
    "secret123",
    algorithm="HS256"
)
print(token)  # paste above!</div>
  </div>
</div><script>document.cookie="flag=JWT{w34k_s3cr3t_cr4ck3d};path=/";</script></body></html>
