<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🏆 Final CTF — JWT Master</h3>
<p>Hambalyo! 14 room dhammaystay. Hadda Final Boss. Dhammaan JWT iyo Auth Bypass techniques isku dar. Lab 15 waxaa ku jira multiple vulnerabilities — kasta oo ku shaqeeya flag soo celisaa!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">JWT Attack Cheatsheet</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. alg:none Attack:
   Header: {"alg":"none"} → empty signature
   
2. Weak Secret Crack:
   hashcat -m 16500 token.jwt rockyou.txt
   
3. Algorithm Confusion:
   RS256 public key as HS256 secret
   
4. Header Injection:
   kid: SQL injection
   jku: attacker JWKS URL
   
5. Empty Secret:
   jwt.encode(payload, "", algorithm="HS256")
   
6. JWT + IDOR Chain:
   Decode → change sub → forge → access all users

Auth Bypass:
   OAuth: CSRF, token leakage, scope escalation
   Session: fixation, hijacking
   Password Reset: host injection, predictable tokens
   MFA: response manipulation, no rate limit</code></pre></div>
<div class="ls">
<h3>🛡️ Prevention Summary</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Security Best Practices</span><button class="cb-copy">⧉ Copy</button></div><pre><code>JWT Security:
  ✅ Whitelist algorithms server-side (never trust header alg!)
  ✅ Use RS256 or ES256 for production
  ✅ Strong HS256 secret (32+ random bytes)
  ✅ Validate all claims: exp, iss, aud
  ✅ Short expiry + refresh token rotation
  ✅ Never trust kid/jku/x5u without validation

Auth Security:
  ✅ session_regenerate_id() after login
  ✅ Cryptographically random reset tokens
  ✅ Expire reset tokens (15 min), single use
  ✅ MFA server-side validation only
  ✅ OAuth: state parameter, redirect_uri whitelist
  ✅ Rate limiting on all auth endpoints</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🏆</span><div class="ib-body"><b>Lab 15:</b> alg:none attack ama weak secret isticmaal. admin role/sub claim ku geli. Flag hel!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 Best JWT Attack</h3>
<p>Context-ku go'aamiya attack-ka. alg:none = quick win haddii server validate lahayn. Weak secret = haddii HS256 + common password. Algorithm confusion = RS256 + public key available. Test sequentially!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Attack Decision Tree</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Check alg:
  → "none" already? → No signature needed!
  → "HS256"? → Try brute force + empty secret
  → "RS256"? → Try algorithm confusion

Check claims:
  → role/admin claim? → Try privilege escalation
  → sub = user ID? → Try IDOR chain

Check headers:
  → kid present? → Try SQL injection
  → jku present? → Try SSRF/substitution</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> context dependent — depends on implementation</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Prevention</h3>
<p>JWT-ka looga hortagaa: algorithm whitelist server-side — never trust header. RS256 isticmaal. Strong secrets. Claims validate. Short expiry. Kid/jku validate.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Secure JWT Code</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Python (secure):
  EXPECTED_ALGORITHM = "RS256"
  payload = jwt.decode(
      token,
      public_key,
      algorithms=[EXPECTED_ALGORITHM],  # ← whitelist!
      options={
          "verify_exp": True,
          "verify_iss": True,
          "verify_aud": True,
      }
  )

Never:
  jwt.decode(token, key, algorithms=None)  # dangerous!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> verify algorithm — enforce expected alg</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 Auth Prevention</h3>
<p>Auth bypass looga hortagaa: session regenerate login ka dib, cryptographic tokens, MFA server-side, OAuth state parameter, rate limiting dhammaan endpoints.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Auth Security Checklist</span><button class="cb-copy">⧉ Copy</button></div><pre><code>✅ session_regenerate_id(true) after login
✅ secrets.token_urlsafe(32) for reset tokens
✅ Reset tokens: 15min expiry, single use
✅ MFA: server-side validation ONLY
✅ OAuth state parameter: random + verify
✅ redirect_uri: exact whitelist match
✅ Rate limiting: login, MFA, reset endpoints
✅ Account lockout after N failed attempts</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> strong session management</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Final Challenge</h3>
<p>Lab 15: JWT token hel, alg:none attack garei, role admin ku bedel, flag hel. Ama weak secret "secret" try garei. Labadaba shaqeeyaan!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Final Payloads</span><button class="cb-copy">⧉ Copy</button></div><pre><code>alg:none attack:
  Header: eyJhbGciOiJub25lIiwidHlwIjoiSldUIn0
  Payload: eyJzdWIiOiIxIiwicm9sZSI6ImFkbWluIn0
  Token: HEADER.PAYLOAD.
  
Weak secret "secret":
  import jwt
  jwt.encode({"role":"admin"}, "secret", "HS256")
  
Both → Admin access → JWT{s0mjwt_m4st3r_gr4d}</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🏆</span><div class="ib-body"><b>Lab 15:</b> alg:none ama weak secret → admin → FINAL FLAG!</div></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> JWT{s0mjwt_m4st3r_gr4d}</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 15 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>eyJhbGciOiJub25lIiwidHlwIjoiSldUIn0.eyJzdWIiOiIxIiwicm9sZSI6ImFkbWluIn0.</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 15 → alg:none token ama weak secret → admin → FINAL FLAG!</div></div>
HTMLEND;

return $__lessons;