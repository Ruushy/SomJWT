# 🔐 SomJWT Academy

> **JWT + Authentication Bypass — Platform-ka ugu horeeysa Soomaaliya**
> 15 Room · 15 Lab · Purple Dark Theme · Somali buuxa

---

## 👨‍💻 Abuuraha

| | |
|---|---|
| **Magac** | Cabdi Wali Axmed Cabdi Salaam |
| **Username** | arkani659 |
| **Telegram** | [t.me/hacking_akhlaaqyin](https://t.me/hacking_akhlaaqyin) |
| **Discord** | [discord.gg/55GhmhcSY](https://discord.gg/55GhmhcSY) |

---

## 🗺️ 15 Rooms

| # | Room | Category | XP |
|---|------|----------|----|
| 1 | JWT Hordhac | JWT Basics | 100 |
| 2 | JWT Structure | JWT Basics | 150 |
| 3 | JWT Decode | JWT Basics | 200 |
| 4 | Signing Algorithms | JWT Basics | 250 |
| 5 | Algorithm None Attack | JWT Attacks | 350 |
| 6 | Weak Secret Crack | JWT Attacks | 400 |
| 7 | Algorithm Confusion | JWT Attacks | 450 |
| 8 | Header Injection (kid/jku) | JWT Attacks | 500 |
| 9 | Null/Empty Secret | JWT Attacks | 500 |
| 10 | OAuth 2.0 | Auth Bypass | 450 |
| 11 | Session Fixation | Auth Bypass | 500 |
| 12 | Password Reset Bypass | Auth Bypass | 550 |
| 13 | MFA Bypass | Auth Bypass | 600 |
| 14 | JWT + IDOR Chain | Advanced | 650 |
| 15 | Final CTF Boss | Advanced | 800 |

---

## ⚙️ Setup (Windows)

**1.** `config/config.php`:
```php
define('SITE_URL', 'http://localhost:8080');
define('DB_PASS',  'mysql-password');
```

**2.** MySQL Workbench → `config/database.sql` Execute ⚡

**3.** `php -S localhost:8080`

**4.** Browser: `http://localhost:8080` — Demo: `demo / Demo@1234`

---

## 🧪 Lab Payloads

| Lab | Technique | Payload |
|-----|-----------|---------|
| 5 | alg:none | `eyJhbGciOiJub25lIn0.eyJyb2xlIjoiYWRtaW4ifQ.` |
| 6 | Weak secret | secret = `secret123` |
| 7 | Alg confusion | RS256 public key as HS256 secret |
| 8 | kid SQLi | `' UNION SELECT 'hacked'--` |
| 9 | Empty secret | `jwt.encode(payload, "", "HS256")` |
| 10 | OAuth CSRF | state parameter madhan iska tag |
| 11 | Session fix | `ATTACKER_SESSION_12345` |
| 12 | Reset bypass | Token: `RESET_TOKEN_ABC123` / Host: `attacker.com` |
| 13 | MFA bypass | manipulate: `true` |
| 14 | JWT+IDOR | sub: `user:1`, user_id: `1` |
| 15 | Final | alg:none ama secret: `secret` |

---

## 🏆 Ranks
`Token Novice → Token Cracker → Bypass Expert → JWT Hunter → Token Master → Auth Elite → SomJWT Legend`

---

*SomJWT Academy © 2025 — 🇸🇴*
