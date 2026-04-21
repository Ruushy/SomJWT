<?php
$__lessons = [];

$__lessons['lesson'] = <<<'HTMLEND'
<div class="ls">
<h3>🔑 OAuth 2.0 — Hordhac</h3>
<p>OAuth 2.0 waa authorization framework (RFC 6749). Apps-ka third-party wuxuu u ogolaan karaa user-ka resources-kiisa access — password la siinin. "Login with Google/Facebook" = OAuth. Access tokens often JWT format!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">OAuth 2.0 Flows</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Authorization Code Flow (most secure):
  1. App → Redirect user to auth server
  2. User → Login + consent
  3. Auth server → Return CODE to app
  4. App → Exchange code for ACCESS TOKEN (server-side)
  5. App → Use access token for API calls

Implicit Flow (deprecated, insecure):
  4. Auth server → Return TOKEN directly in URL!
     https://app.com/callback#access_token=TOKEN
  Problem: Token visible in browser history, logs, referrer!

Client Credentials Flow:
  App → Auth server (client_id + secret)
  → Access token (no user involved)</code></pre></div>
<div class="ls">
<h3>⚠️ OAuth Vulnerabilities</h3>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Common OAuth Attacks</span><button class="cb-copy">⧉ Copy</button></div><pre><code>1. CSRF (missing state parameter):
   Attacker forges authorization request
   Victim logs in → Attacker gains access
   Fix: state parameter (random, unique per request)

2. Open Redirect in redirect_uri:
   redirect_uri=https://evil.com ← steal code!
   Fix: Whitelist redirect_uri server-side

3. Token Leakage (implicit flow):
   Token in URL → referrer header leaks it!
   Fix: Use Authorization Code flow

4. Scope Escalation:
   Request more scopes than approved
   scope=admin → server grants it!
   Fix: Validate scopes server-side</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Lab 10:</b> OAuth flow — state parameter missing → CSRF bypass!</div></div>
HTMLEND;

$__lessons[1] = <<<'HTMLEND'
<div class="ls"><h3>📚 OAuth 2.0</h3>
<p>OAuth 2.0 = authorization delegation. User-ka resources-kiisa third-party apps-ka u ogolaan karaa — password la siinin. "Login with Google" = OAuth. Authorization server (Google) iyo Resource server (Google APIs) = separate.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">OAuth Roles</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Resource Owner:    User (you!)
Client:            App requesting access
Authorization Server: Google, Auth0, Okta
Resource Server:   Google API, GitHub API

Flow summary:
  App → Auth Server (consent)
      ← Authorization Code
  App → Auth Server (exchange code)
      ← Access Token
  App → Resource Server (use token)
      ← User data</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> authorization framework</div></div>
HTMLEND;

$__lessons[2] = <<<'HTMLEND'
<div class="ls"><h3>📚 Access Token</h3>
<p>OAuth access token waa credential oo API access siinaysa. Often JWT format. Bearer token — haddii la xado = full access! Token scopes-ku define garaan maxaa loo isticmaali karo.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Token Usage</span><button class="cb-copy">⧉ Copy</button></div><pre><code>HTTP Request:
  GET /api/user/profile
  Authorization: Bearer eyJhbGc...ACCESS_TOKEN...

Token contains:
  {
    "sub": "user123",
    "scope": "read:profile write:posts",
    "exp": 1700086400,
    "client_id": "app-123"
  }

Token leakage sources:
  - URL fragments (implicit flow)
  - Logs, browser history
  - Referrer header</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> bearer token — API access credential</div></div>
HTMLEND;

$__lessons[3] = <<<'HTMLEND'
<div class="ls"><h3>📚 State Parameter</h3>
<p>state parameter = anti-CSRF protection. Random unique value per OAuth request. Server verifies state matches on callback. Missing state = CSRF attack possible: attacker forges request = victim account linked to attacker!</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">CSRF via Missing State</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Attack (no state):
  1. Attacker starts OAuth flow
  2. Stops before completing
  3. Gets authorization URL
  4. Sends URL to victim
  5. Victim clicks → approves access
  6. Victim's account linked to attacker!

With state parameter (secure):
  state = random_uuid()
  Store state in session
  On callback: verify state matches session
  → CSRF impossible!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> csrf protection — anti-csrf token</div></div>
HTMLEND;

$__lessons[4] = <<<'HTMLEND'
<div class="ls"><h3>📚 Implicit Flow Danger</h3>
<p>OAuth Implicit Flow: access token URL fragment-ka ku soo celisaa (#access_token=...). Token browser history-ga, referrer header-ka, log files-ka ku jiri karaa = leakage! Now deprecated — always use Authorization Code + PKCE.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Implicit Flow Token Leak</span><button class="cb-copy">⧉ Copy</button></div><pre><code>Implicit flow callback URL:
  https://app.com/callback#access_token=SECRET&token_type=bearer

Problems:
  1. Browser history: visible in URL bar!
  2. Referrer header: if page links anywhere:
     Referer: https://app.com/callback#access_token=SECRET
  3. Server logs: access_token in URL logged!
  4. JavaScript access: any JS on page reads fragment

Fix: Use Authorization Code + PKCE instead!</code></pre></div>
<div class="ib ib-info"><span class="ib-icon">💡</span><div class="ib-body"><b>Hint:</b> token in url — exposed in browser</div></div>
HTMLEND;

$__lessons['flag'] = <<<'HTMLEND'
<div class="ls">
<h3>🚩 Lab 10 — Flag Hel</h3>
<p>Casharaka waa dhammaatay! Hadda lab-ka fur, payload geli, flag-ka copy garei.</p>
</div>
<div class="cb"><div class="cb-head"><span class="cb-lang">Payload</span><button class="cb-copy">⧉ Copy</button></div><pre><code>OAuth CSRF: missing state parameter → forge authorization request</code></pre></div>
<div class="ib ib-tip"><span class="ib-icon">🎯</span><div class="ib-body"><b>Tallaabada:</b> Lab 10 → state parameter missing → OAuth CSRF → flag!</div></div>
HTMLEND;

return $__lessons;