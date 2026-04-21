<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🏗️ JWT Structure — Saddexda Qayb</h3>
<p>JWT waxay ka kooban tahay saddex qayb: <b>Header</b> (algorithm), <b>Payload</b> (claims/data), <b>Signature</b> (integrity check). Qayb kasta Base64URL encoded. Signature-ku header + payload ka samaysamaa.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Header Decoded</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Base64URL: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9
Decoded JSON:
{
  "alg": "HS256",   ← Signing algorithm
  "typ": "JWT"      ← Token type
}

Common algorithms:
  HS256 = HMAC-SHA256 (symmetric)
  RS256 = RSA-SHA256  (asymmetric)
  ES256 = ECDSA-SHA256 (asymmetric)
  none  = NO SIGNATURE (dangerous!)</code></pre></div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload Decoded</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Base64URL: eyJzdWIiOiIxMjM0IiwibmFtZSI6IkFobWVkIn0
Decoded JSON:
{
  "sub": "1234",         ← Subject (user ID)
  "name": "Ahmed",       ← Custom claim
  "role": "user",        ← Role claim (attackers target this!)
  "iat": 1700000000,     ← Issued At (timestamp)
  "exp": 1700086400      ← Expiration (timestamp)
}

⚠️ Payload is NOT encrypted — only encoded!
Anyone can decode and READ the payload!</code></pre></div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Signature Creation</span><button class="cb-copy">⧉ Copy</button></div><pre><code>HMACSHA256(
  base64url(header) + "." + base64url(payload),
  secret_key
)

= Signature

If attacker changes payload (e.g., role: "admin"):
  → Signature no longer matches → REJECTED!
  
Unless... signature verification is broken 🎯</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 2:</b> JWT decoder — token-ka paste garei, header iyo payload si aad u aragtid!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Header</h3>
<p>Header waxaa ku jira: <code class="ci">alg</code> (signing algorithm) iyo <code class="ci">typ</code> (token type = "JWT"). Algorithm-ku wuu muhiim yahay — attack-yada badan header alg-ka beddelaan!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Header Examples</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Normal:   {"alg":"HS256","typ":"JWT"}
Attack 1: {"alg":"none","typ":"JWT"}   ← NO SIG!
Attack 2: {"alg":"HS256","typ":"JWT",
           "kid":"../../etc/passwd"}   ← Injection!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> algorithm and token type</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Payload (Claims)</h3>
<p>Payload = claims. Claims waa statements about user + metadata. Standard claims: sub, iss, exp, iat, nbf. Custom claims: role, email, permissions. Payload base64 kaliya — NOT encrypted!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Standard Claims</span><button class="cb-copy">⧉ Copy</button></div><pre><code>iss: Issuer       (who created token?)
sub: Subject      (user identifier)
aud: Audience     (who is token for?)
exp: Expiration   (when does it expire?)
iat: Issued At    (when was it created?)
nbf: Not Before   (valid after this time)
jti: JWT ID       (unique token ID)</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> claims — user data + metadata</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Signature</h3>
<p>Signature waxaa laga sameeyaa: base64url(header) + "." + base64url(payload) + secret_key. Signature waxay xaqiijisaa token-ka server-ku abuuray, in aan la badalin. Haddii payload-ka la bedelo = signature invalid!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Signature Formula</span><button class="cb-copy">⧉ Copy</button></div><pre><code>HS256:
  HMAC-SHA256(
    base64url(header) + "." + base64url(payload),
    secret_key
  )

RS256:
  RSA-SHA256(
    base64url(header) + "." + base64url(payload),
    private_key
  )

Verify (RS256):
  Verify with public_key (anyone can verify!)</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> verify integrity — tamper check</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Base64URL Encoding</h3>
<p>JWT waxay isticmaashaa <b>Base64URL</b> (ma aha standard Base64). Farqiga: + → -, / → _, = (padding) la saaraa. URL-safe encoding si URL parameters ku shaqeeya.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Base64 vs Base64URL</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Base64:    ABCabc+/==
Base64URL: ABCabc-_   (no padding, URL safe)

Decode JWT payload in browser:
  atob("eyJzdWIiOiIxMjM0In0=")
  → '{"sub":"1234"}'

Or online: jwt.io → paste token → decoded!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> base64url — URL-safe base64 encoding</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 2 — Flag Hel</h3>
<p>Casharaka waa dhammaaday! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxIiwicm9sZSI6InVzZXIifQ.sig</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 2 → token decode → header iyo payload u qaybso → flag!</div></div>
HTMLEND;

return $__lessons;