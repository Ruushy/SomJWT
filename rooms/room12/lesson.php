<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🔑 Password Reset Bypass</h3>
<p>Password reset vulnerabilities waxay kaga kooban yihiin: predictable tokens, tokens la reuse gareyn kara, host header injection, email parameter pollution. Attacker wuxuu reset link-ka victim-ka account-kiisa gaadha!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Password Reset Vulnerabilities</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. Predictable Reset Token:
   Token: timestamp + user_id (guessable!)
   Token: MD5(email) (guessable!)
   Fix: cryptographically random 32+ byte token

2. Token Never Expires:
   Old reset tokens still work days later!
   Fix: expire after 15 minutes, single use

3. Host Header Injection:
   Request:  Host: attacker.com
   Email sent: "Reset: https://attacker.com/reset?token=ABC"
   Victim clicks → attacker gets token!
   Fix: Whitelist allowed hosts

4. Token Reuse:
   Password reset, then use old token again
   Fix: Invalidate token after use

5. Weak Token Entropy:
   Token = random.randint(100000, 999999)  // 6 digits!
   Brute force: 900,000 attempts max!
   Fix: use secrets.token_urlsafe(32)</code></pre></div>
<div class="ls">
<h3>🌐 Host Header Injection</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Host Header Attack</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Normal request:
  POST /forgot-password
  Host: legitimate-app.com
  
  Email sent: "Reset: https://legitimate-app.com/reset?token=ABC"

Attack:
  POST /forgot-password
  Host: attacker.com
  
  Email sent: "Reset: https://attacker.com/reset?token=ABC"!
  Victim clicks → attacker.com receives → steal token!
  
Real bug: Shopify, HackerOne, Uber all had this!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 12:</b> Password reset token reuse ama Host header injection!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 Reset Token</h3>
<p>Password reset token waa temporary credential oo user-ka identity proof garaa email kor. One-time use, short expiry. Vulnerability: predictable, reusable, ama redirect-able!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Token Generation Examples</span><button class="cb-copy">⧉ Copy</button></div><pre><code>WEAK (predictable):
  token = str(int(time.time())) + user_id  // timestamp!
  token = md5(email + salt)  // reversible!
  token = str(random.randint(100000, 999999))  // 6 digits!

SECURE:
  import secrets
  token = secrets.token_urlsafe(32)  // 256-bit random!
  store with 15-minute expiry!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> temporary credential — one-time link</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 Predictable Token</h3>
<p>Haddii reset token timestamp, user ID, ama email-based yahay = attacker wuxuu generate gareyn karaa. Token = MD5(email) = attacker MD5 calculate garaa! Token = time.time() = window-ka guess gareyn karaa!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Predictable Token Examples</span><button class="cb-copy">⧉ Copy</button></div><pre><code>MD5 based:
  token = md5("victim@email.com")
  = 5658ffccee7f0ebfda2b226238b1eb6e
  Attacker: knows email → calculates token → resets password!

Timestamp based:
  token = str(int(time.time()))
  = 1700000000
  Attacker: approximate time → brute force 1000s of values!

Sequential:
  token = str(user_id) + str(counter)
  = "12341"  ← predictable!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> guessable token — no randomness</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 Host Header Injection</h3>
<p>Application-ka Host header-ka isticmaala password reset link-ka samaysigga. Attacker-ku Host header-ka beddelaan = reset link-ka attacker domain-ka u gudba = victim clicks = token la xado!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Host Header Attack</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Intercept request (Burp Suite):
  POST /forgot-password HTTP/1.1
  Host: legitimate-app.com   ← Change this!
  Content-Type: application/x-www-form-urlencoded
  
  email=victim@email.com

Changed to:
  Host: attacker.com

Email sent to victim:
  "Click to reset: https://attacker.com/reset?token=ABC"
  Victim clicks → attacker.com/reset?token=ABC → stolen!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> redirect reset link — attacker domain</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Token Reuse</h3>
<p>Haddii server-ku reset token-ka password change ka dib invalidate la'aanteed = attacker-ku old token isticmaali karaa mar labaad! Test: reset password, use token, reset password again with same token.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Token Reuse Test</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Step 1: Request password reset → token=ABC123
Step 2: Use token → reset password
Step 3: Try token again: /reset?token=ABC123
         → Does it still work? = vulnerable!

Also test:
  - Token after long time (no expiry?)
  - Multiple reset requests (all tokens valid?)
  - Old token after new one requested (not invalidated?)</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 12:</b> Token reuse ama Host header injection!</div></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> reuse old token — not invalidated after use</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 12 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Host: attacker.com
Reset link → attacker.com receives token</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 12 → Host header injection ama token reuse → flag!</div></div>
HTMLEND;

return $__lessons;