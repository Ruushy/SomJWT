<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🔍 JWT Decode — Token Akhridhida</h3>
<p>JWT decode gareynta waa penetration testing-ka JWT-ga tallaabada 1aad. Payload-ka akhrintisa waxay muujisaa: user ID, role, claims. Decode tool-ka ugu fudud: <b>jwt.io</b> — online, free, instant.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Decode Methods</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. jwt.io (easiest):
   → Paste token → See decoded header + payload!

2. Browser Console:
   const parts = token.split('.');
   JSON.parse(atob(parts[1]));  // decode payload

3. Python:
   import base64, json
   payload = token.split('.')[1]
   # Add padding
   payload += '=' * (4 - len(payload) % 4)
   print(json.loads(base64.b64decode(payload)))

4. Command line:
   echo "eyJzdW..." | base64 -d | python3 -m json.tool</code></pre></div>
<div class="ls">
<h3>🎯 What to Look For</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Interesting Claims</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Security relevant claims:
  "role": "user"    ← Can we change to "admin"?
  "admin": false    ← Can we change to true?
  "sub": "1234"     ← User ID — IDOR possible?
  "permissions": [] ← Can we add permissions?
  "exp": 1700000000 ← When does it expire?

Algorithm to note:
  "alg": "HS256"    ← Symmetric — brute force!
  "alg": "RS256"    ← Asymmetric — confusion attack?
  "alg": "none"     ← DANGER — no signature!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 3:</b> JWT decoder tool — token-ka geli, claims-ka eeg, role-ka arag!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 Decode Tool</h3>
<p>jwt.io waa JWT-ka ugu decoder fudud. Token-ka paste gareey, si toos ah header iyo payload la arkaa. Secret/key olmadeed signature la xaqiijin karaa. Penetration testing-ka first step!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">jwt.io Usage</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. https://jwt.io ku tag
2. Token-ka "Encoded" box-ka ku paste garei
3. Left side: decoded header + payload!
4. Right side: verify signature (optional)

Offline alternative:
  Burp Suite → Decoder tab
  → Paste Base64 → Decode</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> jwt.io — online decoder</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Claims</h3>
<p>Claims waa payload-ka ku jira data fields. Standard claims (IANA defined) iyo custom claims. Attacker-ku claims-ka eegaa si uu u ogaado attack-ka suurtagalka ah: role claim bedel = privilege escalation!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Claims Examples</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Decoded payload:
{
  "iss": "https://app.example.com",  // issuer
  "sub": "user:1234",                // subject (target!)
  "role": "user",                    // role (change to admin!)
  "admin": false,                    // admin flag (change to true!)
  "iat": 1700000000,                 // issued at
  "exp": 1700086400                  // expires (24h later)
}</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> data fields — iss, sub, exp, iat</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 sub Claim</h3>
<p><code class="ci">sub</code> = Subject. User-ka identity-da. User ID, email, ama username noqon kartaa. IDOR attack: sub-ka bedel = other user access! JWT sub-ka = IDOR ka badan traditional params.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">sub Claim IDOR</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Your token: {"sub":"user:1","role":"user"}
Change sub: {"sub":"user:2","role":"admin"}

If server trusts sub without verifying ownership:
  → You access user:2's account!
  → IDOR via JWT manipulation!

Common sub formats:
  "sub": "1234"              (numeric ID)
  "sub": "user@email.com"   (email)
  "sub": "uuid-xxxx"        (UUID)</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> subject — user identifier</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 exp Claim</h3>
<p><code class="ci">exp</code> = Expiration time. Unix timestamp (seconds since 1970). Token-ku marka exp gaadho = invalid. Expired tokens isticmaal si aad server expiry checking-ka u test gareysid!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">exp Manipulation</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Normal exp: 1700086400 (24h from now)
Attack: remove exp field entirely!

{"sub":"1","role":"admin"}  ← no expiry!

Or set far future:
{"exp": 9999999999}  ← year 2286!

Python get timestamp:
  import time
  int(time.time()) + (365*24*3600)  // 1 year</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> expiration — token expiry time</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 3 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>jwt.io → token paste → claims-ka eeg</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 3 → token decode → sub iyo role claims arag → flag!</div></div>
HTMLEND;

return $__lessons;