<?php
$__labNum=8;
require_once __DIR__.'/../../config/config.php';
$flag='JWT{h34d3r_1nj3ct10n}';$hasFlag=false;$result=null;$err='';
function b64d($s){$s=str_replace(['-','_'],['+','/'],$s);$p=strlen($s)%4;if($p)$s.=str_repeat('=',(4-$p));$d=base64_decode($s);return $d?json_decode($d,true):null;}
if(!empty($_POST['token'])){
    $t=trim($_POST['token']);$p=explode('.',$t);
    if(count($p)===3){
        $h=b64d($p[0]);$py=b64d($p[1]);
        $kid=$h['kid']??'';$role=strtolower($py['role']??'');
        $inj=stripos($kid,'union')!==false||stripos($kid,'select')!==false||stripos($kid,'--')!==false||stripos($kid,'hacked')!==false;
        if($inj&&in_array($role,['admin','administrator'])){$hasFlag=true;$result="kid injection successful!\nkid: ".$kid."\nSQL query manipulated!\n\nAdmin access granted!";}
        elseif($inj){$result="kid injection OK! But role='".$role."' — admin ku bedel!";}
        else{$result="kid='".$kid."'\nSQLi payload: ' UNION SELECT 'hacked'--";}
    }else{$err='Token format khaldan!';}
}
$kidH=rtrim(strtr(base64_encode(json_encode(['alg'=>'HS256','typ'=>'JWT','kid'=>"' UNION SELECT 'hacked'--"])),'+/=','-_'),'=');
$kidP=rtrim(strtr(base64_encode(json_encode(['sub'=>'1','role'=>'admin'])),'+/=','-_'),'=');
$sample=$kidH.'.'.$kidP.'.anySig';
?><!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lab 8 — SomJWT</title>
<style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:"Segoe UI",sans-serif;background:#07050f;color:#f5f3ff;min-height:100vh}nav{background:#0e0a1a;border-bottom:1px solid #2a1f4a;padding:.8rem 1.5rem;display:flex;justify-content:space-between;align-items:center}.brand{color:#8b5cf6;font-weight:800;font-size:.95rem}.back{color:#6d28d9;font-size:.82rem;text-decoration:none}.wrap{max-width:860px;margin:2rem auto;padding:0 1.5rem}.hint{background:rgba(139,92,246,.07);border:1px solid rgba(139,92,246,.3);border-radius:10px;padding:.9rem 1.1rem;margin-bottom:1rem;font-size:.82rem;color:#c4b5fd;line-height:1.8}.hint code{background:#160f2a;padding:1px 7px;border-radius:4px;font-family:monospace;font-size:.72rem;color:#a78bfa;cursor:pointer}.card{background:#100d1e;border:1px solid #2a1f4a;border-radius:10px;padding:1.2rem;margin-bottom:.8rem}.card h3{font-size:.88rem;font-weight:700;margin-bottom:.8rem;color:#6d28d9}label{display:block;font-size:.72rem;color:#6d28d9;margin-bottom:4px;text-transform:uppercase}textarea,input{width:100%;padding:9px 12px;background:#07050f;border:1px solid #2a1f4a;border-radius:7px;color:#f5f3ff;font-family:monospace;font-size:.88rem;outline:none}.btn{margin-top:.6rem;padding:9px 22px;background:#8b5cf6;color:#fff;border:none;border-radius:7px;cursor:pointer;font-weight:600;font-size:.85rem}.result{background:#030208;border:1px solid #2a1f4a;border-radius:8px;padding:1rem;margin-top:.8rem;font-family:monospace;font-size:.84rem;color:#c4b5fd;white-space:pre-wrap;word-break:break-all;line-height:1.7}.err{background:rgba(139,92,246,.08);border:1px solid rgba(139,92,246,.2);color:#c4b5fd;padding:.6rem 1rem;border-radius:7px;font-size:.82rem;margin-top:.6rem}.flag-box{background:rgba(16,185,129,.1);border:2px solid #10b981;border-radius:10px;padding:1.2rem;margin-top:.8rem;text-align:center}.flag-lbl{color:#065f46;font-size:.72rem;text-transform:uppercase;margin-bottom:6px}.flag-val{color:#10b981;font-family:monospace;font-size:1.1rem;font-weight:800}</style></head><body>
<nav><span class="brand">&#128272; SomJWT Lab 8: Header Injection (kid)</span><a href="javascript:history.back()" class="back">&#8592; Back</a></nav>
<div class="wrap">
  <div class="hint">&#128137; <b>kid parameter SQL injection!</b><br>
    Header: {"kid":"' UNION SELECT 'hacked'--"}<br>
    Sample: <code onclick="document.querySelector('textarea').value=this.textContent" style="word-break:break-all"><?php echo h($sample); ?></code>
  </div>
  <div class="card"><h3>&#128137; JWT with kid Injection</h3>
    <form method="POST"><label>Token (kid injected)</label>
      <textarea name="token" placeholder="..."><?php echo h($_POST['token']??''); ?></textarea>
      <button class="btn">Submit &#8594;</button>
    </form>
  </div>
  <?php if($err): ?><div class="err">&#10060; <?php echo h($err); ?></div>
  <?php elseif($result): ?><div class="card"><h3>&#128225; Response</h3>
    <div class="result"><?php echo nl2br(h($result)); ?></div>
    <?php if($hasFlag): ?><div class="flag-box"><div class="flag-lbl">&#128681; kid Injection!</div><div class="flag-val"><?php echo $flag; ?></div></div><?php endif; ?>
  </div><?php endif; ?>
  <div class="card" style="border-color:#160f2a"><h3 style="color:#a78bfa">&#128218; kid SQLi</h3>
    <div class="result">kid: ' UNION SELECT 'hacked'--
SQL: SELECT key WHERE id='' UNION SELECT 'hacked'--
Result: "hacked" as signing key!
Sign with "hacked" then submit!</div>
  </div>
</div><script>document.cookie="flag=JWT{h34d3r_1nj3ct10n};path=/";</script></body></html>
