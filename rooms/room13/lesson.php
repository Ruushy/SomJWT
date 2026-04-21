<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🛡️ MFA Bypass</h3>
<p>Multi-Factor Authentication (MFA) waxay ku dartaa security layer extra. Laakiin implementation bugs waxay bypass possible ka dhigaan: response manipulation, rate limit absent, backup codes, SIM swapping.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">MFA Bypass Techniques</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. Response Manipulation (easiest!):
   Intercept MFA verification response
   Change: {"verified": false} → {"verified": true}
   Or: 403 Forbidden → 200 OK
   Or: {"mfa_required": true} → {"mfa_required": false}

2. No Rate Limiting:
   TOTP codes = 6 digits = 1,000,000 possibilities
   If no rate limit: brute force! (auto-try all 6-digit codes)
   Tool: Burp Suite Intruder

3. Code Reuse:
   TOTP code used once → try same code again
   If accepted = vulnerable (should be invalidated!)

4. Skip MFA Step:
   Navigate directly to post-MFA endpoint
   /api/mfa → pass → /dashboard
   Try: go directly to /dashboard (skip MFA entirely!)

5. Backup Codes:
   Poorly generated backup codes (sequential, short)
   Backup codes not invalidated after use</code></pre></div>
<div class="ls">
<h3>🎭 Response Manipulation</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Intercept and Modify</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Normal MFA flow:
  POST /api/verify-mfa
  {"code": "123456"}
  
  Response: {"success": false, "error": "Invalid code"}
  
Attack (Burp Intercept response):
  Response: {"success": true}   ← Changed!
  App redirects to dashboard = MFA bypassed!

Or change HTTP status:
  403 Forbidden → 200 OK
  App assumes success = bypassed!

Also try:
  Remove MFA parameter from request entirely
  {"username":"victim","password":"pass"}  // no mfa field!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 13:</b> MFA response manipulation — false → true!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 MFA Types</h3>
<p>MFA = Multi-Factor Authentication. Factors: something you know (password), something you have (phone/token), something you are (biometrics). TOTP (Google Authenticator), SMS OTP, hardware keys (YubiKey), backup codes.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">MFA Types</span><button class="cb-copy">⧉ Copy</button></div><pre><code>TOTP (Time-based One-Time Password):
  Google Authenticator, Authy
  6-digit code changes every 30 seconds
  Algorithm: HMAC-SHA1(secret, time/30)

SMS OTP:
  Code via text message
  Vulnerable: SIM swapping, SS7 attacks!

Hardware token:
  YubiKey, RSA SecurID
  Physical key required

Backup codes:
  One-time use emergency codes
  Often poorly generated!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> totp sms app — authenticator types</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 Rate Limiting</h3>
<p>TOTP 6-digit = 1,000,000 possibilities. Haddii rate limit jirin = Burp Intruder automatic brute force. 30-second window + no limit = 1M requests 30 seconds inside = code found! Rate limiting required!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Brute Force MFA</span><button class="cb-copy">⧉ Copy</button></div><pre><code>TOTP 6-digit: 000000 to 999999
No rate limit = brute forceable!

Burp Suite Intruder:
  POST /verify-mfa
  {"code": §000000§}
  Payload: Numbers 000000-999999
  → Find matching code!

At 100 req/sec:
  1,000,000 / 100 = 10,000 seconds = 2.7 hours
  But TOTP changes every 30s → need to be faster!
  
If same code works multiple windows = easier!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> rate limiting — attempt limits</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 Response Manipulation</h3>
<p>MFA bypass easiest method: Burp Suite response intercept. Wrong code → server returns false → attacker changes to true → app thinks MFA passed! Client-side validation only = bypass!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Burp Response Modification</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Burp Suite setup:
  Proxy → Options → "Intercept responses"
  
Submit wrong MFA code:
  Response intercepted:
  {"mfa_valid": false, "redirect": null}
  
Modify in Burp:
  {"mfa_valid": true, "redirect": "/dashboard"}
  
Forward modified response:
  App sees: MFA valid! → Redirect to dashboard!
  MFA bypassed!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> intercept modify response — change false to true</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Backup Codes</h3>
<p>Backup codes waa emergency MFA bypass. Haddii poorly generated = guessable. Haddii single-use validation la'aanteed = reuse possible. Haddii sequential = brute force easy!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Backup Code Attacks</span><button class="cb-code">⧉ Copy</button></div><pre><code>Weak backup codes:
  Sequential: 12345678, 12345679...  ← guessable!
  Short: 4-digit = only 10,000 possibilities!
  Timestamp-based: predictable!

Test for reuse:
  Use backup code → reset → use same code again
  If accepted = single-use check missing!

Enumeration (if username known):
  Other user's backup codes → same generation algorithm?
  → Generate all likely codes!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 13:</b> MFA response manipulation — response bedel!</div></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> one time bypass — backup codes</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 13 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Intercept MFA response:
{"mfa_verified": false} → {"mfa_verified": true}</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 13 → MFA response intercept → false to true → bypass + flag!</div></div>
HTMLEND;

return $__lessons;