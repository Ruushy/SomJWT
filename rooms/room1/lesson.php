<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🔐 JWT — JSON Web Token</h3>
<p>JWT (JSON Web Token) waa standard (RFC 7519) oo loo isticmaalo si ammaan loo gudbiyo macluumaadka labo xidid u dhexeeya. JWT waxaa loo isticmaalaa <b>authentication</b> iyo <b>information exchange</b>. Server-ka marka user-ku login gareeyo, JWT token ayuu soo celiyaa. User-ku marka hore token-ka waxay u diraan requests-ka.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">JWT Flow</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. User → Login (username + password) → Server
2. Server → Verify credentials → Create JWT
3. Server → Send JWT → User (stored in browser)
4. User → Every request: "Authorization: Bearer JWT"
5. Server → Verify JWT → Allow/Deny

No session storage needed on server!
JWT is STATELESS — server verifies signature only.</code></pre></div>
<div class="ls">
<h3>🏗️ JWT Structure</h3>
<p>JWT waxay ka kooban tahay saddex qayb oo dot (.) kala qeybiya:</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">JWT Format</span><button class="cb-copy">⧉ Copy</button></div><pre><code>eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9    ← Header (base64url)
.
eyJzdWIiOiIxMjM0IiwibmFtZSI6IkFobWVkIn0  ← Payload (base64url)
.
SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQ   ← Signature (HMAC/RSA)</code></pre></div>
<div class="ls">
<h3>🌍 Real World Usage</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Where JWT is Used</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Web Apps:    React, Angular, Vue frontends
Mobile:      iOS, Android apps
APIs:        REST APIs, GraphQL
Microservices: Service-to-service auth
SSO:         Single Sign-On (Auth0, Okta)
OAuth 2.0:   Access tokens (often JWT format)

Bug Bounty: JWT vulnerabilities = P1 Critical findings!
Real cases: Auth0 ($50k), Shopify ($25k), GitHub ($20k)</code></pre></div>
<div class="ib ib-warn"><span class="ib-icon">⚠️</span><div class="ib-body"><b>Muhiim:</b> JWT signature-ku data-ka protect gareeyaa laakiin ma <b>encrypt</b>  gareeyo — payload-ka qofkasta akhrin kara! Sensitive data JWT-ka ku dhicin!</div></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 1:</b> JWT decode simulator — token-ka geli, structure arag!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Full Name</h3>
<p>JWT = <b>J</b>SON <b>W</b>eb <b>T</b>oken. Saddex eray. JSON = data format. Web = internet isticmaal. Token = credential/identity proof. RFC 7519 standard — 2015-ka la soo saaray.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">JSON vs JWT</span><button class="cb-copy">⧉ Copy</button></div><pre><code>JSON (plain data):
  {"user": "ahmed", "role": "admin"}
  → No signature, anyone can forge!

JWT (signed data):
  header.payload.signature
  → Signature proves server created it!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> json web token</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Purpose</h3>
<p>JWT primary use case: <b>authentication</b>. User login gareey → server JWT soo celiyaa → user every request JWT ku jirta → server verifies. Session storage server-ka kuma baahna — stateless!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Authentication Flow</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Traditional Sessions:
  Login → Server stores session → Cookie with session ID
  Problem: Server must store state for every user!

JWT (Stateless):
  Login → Server creates JWT → Client stores JWT
  Request → Client sends JWT → Server verifies signature
  No server-side storage needed!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> authentication — user identity prove garaa</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Format</h3>
<p>JWT waxay leeyahay saddex qayb oo dot (.) kala qeybiya: Header, Payload, Signature. Waxaa loo yaqaan "JWS" — JSON Web Signature. Qayb kasta Base64URL-encoded.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Three Parts</span><button class="cb-copy">⧉ Copy</button></div><pre><code>HEADER . PAYLOAD . SIGNATURE

eyJhbGc... . eyJzdWI... . SflKxwRJ...

Count dots: header DOT payload DOT signature
           1st dot        2nd dot
= 3 parts, 2 dots total</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> three parts separated by dots</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 JWT Separator</h3>
<p>JWT parts-ka kala qaybiya waa <code class="ci">.</code> (dot/period). Laba dot waxay sameeystaan saddex qayb. Marka aad JWT decode gareysid, first dot = end of header, second dot = end of payload.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Dot Separator</span><button class="cb-copy">⧉ Copy</button></div><pre><code>eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiIxIn0.abc123
                    ^                  ^
                  1st dot           2nd dot
[    HEADER     ].[   PAYLOAD    ].[  SIG  ]

Split by ".":
  parts[0] = header
  parts[1] = payload
  parts[2] = signature</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> dot — period character (.)</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 1 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0IiwicGFzcyI6ImFkbWluIn0.flag</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 1 → token decode garei → JWT structure arag → flag soo baxa!</div></div>
HTMLEND;

return $__lessons;