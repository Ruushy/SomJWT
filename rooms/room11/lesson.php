<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>📌 Session Fixation</h3>
<p>Session Fixation: attacker wuxuu victim-ka pre-set session ID u diraa. Victim-ku session ID-kaas isticmaalaa si uu login gareeyo. Server session ID-ka lama badelin waayo login ka dib un weeye= attacker iyo victim isla session ID wadaagaan = hijack!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Session Fixation Attack Flow</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Step 1: Attacker visits site, gets session ID
  Session-ID: ABC123

Step 2: Attacker sends session ID to victim
  Phishing link: https://app.com/login?PHPSESSID=ABC123
  Or email with link containing session ID

Step 3: Victim clicks link, logs in with ABC123 session
  Server authenticates victim with ABC123
  (if server doesn't regenerate session!)

Step 4: Attacker uses ABC123
  Now AUTHENTICATED as victim!

Fix: session_regenerate_id(true) after login!</code></pre></div>
<div class="ls">
<h3>🔄 Session Hijacking vs Fixation</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Comparison</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Session Hijacking:
  → Steal existing authenticated session
  → XSS, network sniff, server compromise
  → Victim already logged in

Session Fixation:
  → Set session BEFORE victim logs in
  → Attacker controls session ID from start
  → Then victim logs in = attacker authenticated too!

Both lead to account takeover!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 11:</b> Session fixation — attacker session ID → victim login → hijack!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 Session Fixation</h3>
<p>Attacker marka hore session ID-kiisa heli karaa (unauthenticated visit). Ka dibna victim-ka session ID-kaas isticmaalo (phishing link). Victim-ku login garaa = session-kaas authenticated noqota = attacker access hela!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Attack Mechanics</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Vulnerable:
  1. GET /login → Server sends Set-Cookie: SESS=ABC123
  2. Attacker saves ABC123
  3. Victim visits: https://app.com/login (with SESS=ABC123 in URL)
  4. Victim enters credentials, presses Login
  5. Server: authenticates user, keeps SESS=ABC123
  6. Attacker sends SESS=ABC123 → authenticated!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> pre-set session id — attacker sets session</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 Attack Flow</h3>
<p>Session fixation full attack: 1) Attacker session ID helo 2) Victim-ka URL ama cookie ugu dir 3) Victim login gareey 4) Server session ID-ka lama bedelin waayo 5) Attacker authenticated noqda!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Delivery Methods</span><button class="cb-copy">⧉ Copy</button></div><pre><code>URL parameter:
  https://app.com/login?PHPSESSID=attacker123

Meta tag injection (if XSS possible):
  <meta http-equiv="Set-Cookie" content="SESS=attacker123">

Response header injection:
  Set-Cookie: SESS=attacker123

Log injection → log file read → session ID stolen</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> send victim fixed session — login with attacker id</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 Prevention</h3>
<p>Session fixation prevention: <b>session_regenerate_id(true)</b> marka login successful. Old session ID destroy garei, cusub samee. PHP: session_regenerate_id(true) = one line fix!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Prevention Code</span><button class="cb-copy">⧉ Copy</button></div><pre><code>PHP Fix (one line!):
  // After successful login:
  session_regenerate_id(true);  // delete old, create new
  $_SESSION['user_id'] = $user_id;

Node.js:
  req.session.regenerate(function(err) {
    req.session.userId = userId;
  });

Python (Flask):
  from flask import session
  session.clear()  // clear old session
  session['user_id'] = user_id</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> regenerate session after login</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Hijacking vs Fixation</h3>
<p>Session Hijacking: authenticated session-ka xado (XSS cookie steal, network sniff). Session Fixation: login ka hor session-ka set garei. Labaduba account takeover keenaan laakiin method-ku kala duwan yahay.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Quick Comparison</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Hijacking:
  Attacker → Steal session → Use it
  (victim already logged in)

Fixation:
  Attacker → Set session → Wait → Victim logs in
  (attacker sets it before login)

Prevention:
  Hijacking: HttpOnly, Secure, SameSite cookies
  Fixation: Regenerate session ID after login!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> stealing vs setting — different methods</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 11 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Session ID: ATTACKER_SESSION
Victim logs in with ATTACKER_SESSION
Attacker uses same session = hijacked!</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 11 → session fixation → victim login → session hijack → flag!</div></div>
HTMLEND;

return $__lessons;