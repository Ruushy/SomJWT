<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🔑 JWT Signing Algorithms</h3>
<p>JWT signing algorithms laba nooc: <b>Symmetric</b> (HS256/384/512) iyo <b>Asymmetric</b> (RS256, ES256). Symmetric = hal key labadaba sign iyo verify. Asymmetric = private key sign garaa, public key verify garaa.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Algorithm Comparison</span><button class="cb-copy">⧉ Copy</button></div><pre><code>HS256 (HMAC-SHA256) — Symmetric:
  Sign:   HMAC(header.payload, secret_key)
  Verify: HMAC(header.payload, secret_key) == signature?
  Risk:   Secret leaked = anyone forges tokens!
  Risk:   Weak secret = brute force possible!

RS256 (RSA-SHA256) — Asymmetric:
  Sign:   RSA(header.payload, PRIVATE_key)
  Verify: RSA(header.payload, PUBLIC_key) == signature?
  Safer:  Public key shared, private key secret
  Risk:   Algorithm confusion attack!

ES256 (ECDSA-SHA256) — Asymmetric:
  Same as RS256 but uses Elliptic Curve
  Smaller keys, faster, modern choice

none — NO SIGNATURE:
  Danger: No verification at all!
  Never use in production!</code></pre></div>
<div class="ib ib-danger"><span class="ib-icon">🔴</span><div class="ib-body"><b>Security:</b> RS256 waa production-ka ugu secure. HS256 weak secret-ku waa brute force possible. "none" = NEVER use!</div></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 4:</b> Algorithm-ka arag, farqiga fahmo, flag hel!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 HS256</h3>
<p>HS256 = HMAC-SHA256. <b>Symmetric</b> algorithm — hal key labadaba sign iyo verify. Server secret-ka private wuxuu haystaa. Haddii secret-ka la garanayo = tokens forge gareyn karaa! Brute force possible haddii secret daciif yahay.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">HS256 Attack Surface</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Vulnerabilities:
  1. Weak secret: "secret", "password123", "jwt-secret"
     → Brute force with hashcat!
  2. Secret in source code (GitHub leak)
  3. Algorithm confusion: RS256 → HS256
     (use public key as HS256 secret)

Brute force:
  hashcat -a 0 -m 16500 token.jwt wordlist.txt</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> hmac sha256 — symmetric algorithm</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 RS256</h3>
<p>RS256 = RSA-SHA256. <b>Asymmetric</b> algorithm — private key sign, public key verify. Public key la wadaagi karaa (anyone can verify). Private key server-ka private haystaa. Algorithm confusion attack: public key HS256 secret ahaan isticmaal!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">RS256 Keys</span><button class="cb-copy">⧉ Copy</button></div><pre><code>-----BEGIN RSA PRIVATE KEY-----   ← Sign tokens (server secret!)
MIIEowIBAAKCAQEA...
-----END RSA PRIVATE KEY-----

-----BEGIN PUBLIC KEY-----         ← Verify tokens (public!)
MIIBIjANBgkqhkiG9w...
-----END PUBLIC KEY-----

Algorithm Confusion Attack:
  Server uses RS256
  Attacker gets PUBLIC key (it's public!)
  Attacker signs HS256 token using PUBLIC key as secret
  Server (if confused): uses PUBLIC key to verify HS256
  → Attacker's token accepted!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> rsa sha256 — asymmetric algorithm</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 Symmetric vs Asymmetric</h3>
<p>Symmetric: HA key — same key sign iyo verify. Asymmetric: laba key — private sign, public verify. Symmetric = simpler laakiin risky (secret share). Asymmetric = secure laakiin complex.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Key Difference</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Symmetric (HS256):
  🔑 secret_key → Sign ──────→ Verify 🔑 same key!
  Problem: microservices must ALL share secret

Asymmetric (RS256):
  🔐 private_key → Sign
  🔓 public_key  → Verify (safe to share!)
  Better for: distributed systems, microservices</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> same key signs and verifies</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Most Secure Algorithm</h3>
<p>Production-ka ugu algorithm-ka secure: <b>RS256</b> ama <b>ES256</b>. Private key server-ka server secret ahaan, public key anyone-ku verify. HS256 haddii isticmaasho = strong random secret isticmaal (32+ chars).</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Algorithm Recommendations</span><button class="cb-copy">⧉ Copy</button></div><pre><code>AVOID:
  ❌ none    → No signature at all!
  ❌ HS256 + weak secret → Brute forceable

OK:
  ✅ HS256 + strong random secret (32+ chars)
  ✅✅ RS256 (recommended for production)
  ✅✅ ES256 (modern, smaller keys)

Generate strong HS256 secret:
  python3 -c "import secrets; print(secrets.token_hex(32))"</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> RS256 — asymmetric = more secure</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 4 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>{"alg":"RS256"} → {"alg":"HS256"} → sign with public key</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 4 → algorithm-ka bedel → flag hel!</div></div>
HTMLEND;

return $__lessons;