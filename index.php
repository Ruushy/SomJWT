<?php
require_once __DIR__ . '/config/config.php';
if (jwt_logged_in()) { header('Location: ' . SITE_URL . '/pages/dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="so">

<head>
    <meta charset="UTF-8">
    <title>SomJWT Academy — JWT + Auth Bypass</title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <style>
    .hero {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        position: relative;
        overflow: hidden
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(139, 92, 246, .12) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none
    }

    .hero::after {
        content: '';
        position: absolute;
        bottom: -80px;
        right: -80px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(236, 72, 153, .06) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--purple-dim);
        border: 1px solid var(--border2);
        color: var(--purple);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: .78rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        letter-spacing: .06em
    }

    .hero h1 {
        font-size: clamp(2.4rem, 6vw, 4.2rem);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 1rem
    }

    .hero h1 .p {
        color: var(--purple)
    }

    .hero h1 .pk {
        color: var(--pink)
    }

    .hero p {
        color: var(--text2);
        font-size: 1rem;
        max-width: 580px;
        margin-bottom: 2rem;
        line-height: 1.8
    }

    .token-hero {
        font-family: 'Courier New', monospace;
        font-size: .78rem;
        background: #030208;
        border: 1px solid var(--border2);
        border-radius: 12px;
        padding: 1rem 1.4rem;
        max-width: 640px;
        width: 100%;
        margin: 1.5rem auto;
        word-break: break-all;
        line-height: 2;
        text-align: left
    }

    .th {
        color: #f59e0b
    }

    .tp {
        color: #10b981
    }

    .ts {
        color: #ec4899
    }

    .td {
        color: #6d28d9;
        font-weight: 900
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        max-width: 820px;
        margin: 2rem auto
    }

    .feat {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.2rem;
        text-align: left
    }

    .feat-icon {
        font-size: 1.4rem;
        margin-bottom: .5rem
    }

    .feat h3 {
        font-size: .88rem;
        font-weight: 700;
        margin-bottom: .3rem;
        color: var(--text1)
    }

    .feat p {
        font-size: .78rem;
        color: var(--text2)
    }

    .pills {
        display: flex;
        gap: .5rem;
        flex-wrap: wrap;
        justify-content: center;
        margin: 1.5rem 0
    }

    .pill {
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 14px;
        font-size: .74rem;
        color: var(--text2)
    }

    .pill.j {
        border-color: var(--purple);
        color: var(--purple)
    }

    .pill.a {
        border-color: var(--pink);
        color: var(--pink)
    }

    .pill.x {
        border-color: #f59e0b;
        color: #f59e0b
    }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand">🔐 Som<span>JWT</span> Academy</div>
        <div style="display:flex;gap:.5rem">
            <a href="<?= SITE_URL ?>/pages/login.php" class="btn btn-outline" style="font-size:.82rem">Login</a>
            <a href="<?= SITE_URL ?>/pages/register.php" class="btn btn-primary" style="font-size:.82rem">Bilaaw →</a>
        </div>
    </nav>
    <div class="hero">
        <div class="hero-tag">🔐 JWT + Authentication Bypass Platform</div>
        <h1>Som<span class="p">JWT</span> <span class="pk">Academy</span></h1>
        <p>Platform ku baraayo <strong>JSON Web Tokens</strong> iyo <strong>Authentication Bypass</strong> . 15
            Room, 15 Lab, Somali buuxa.</p>

        <div class="token-hero">
            <span style="color:var(--text2);font-size:.72rem">// JWT Token — saddex qayb dots kala qaybiyaan</span><br>
            <span class="th">eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9</span><span class="td">.</span><br>
            <span class="tp">eyJzdWIiOiIxMjM0NTY3ODkwIiwicm9sZSI6InVzZXIiLCJpYXQiOjE3MDAwMDAwMDB9</span><span
                class="td">.</span><br>
            <span class="ts">SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c</span>
            <br><br>
            <span style="color:#f59e0b">Header</span><span style="color:var(--text3)"> · </span>
            <span style="color:#10b981">Payload (Claims)</span><span style="color:var(--text3)"> · </span>
            <span style="color:#ec4899">Signature</span>
        </div>

        <div style="display:flex;gap:.8rem;flex-wrap:wrap;justify-content:center">
            <a href="<?= SITE_URL ?>/pages/register.php" class="btn btn-primary"
                style="font-size:1rem;padding:12px 28px">Bilaaw Haddeer →</a>
            <a href="<?= SITE_URL ?>/pages/login.php" class="btn btn-outline"
                style="font-size:1rem;padding:12px 28px">Login</a>
        </div>

        <div class="pills" style="margin-top:2rem">
            <span class="pill j">R1 JWT Hordhac</span>
            <span class="pill j">R2 JWT Structure</span>
            <span class="pill j">R3 JWT Decode</span>
            <span class="pill j">R4 Algorithms</span>
            <span class="pill x">R5 alg:none Attack</span>
            <span class="pill x">R6 Weak Secret Crack</span>
            <span class="pill x">R7 Algorithm Confusion</span>
            <span class="pill x">R8 Header Injection</span>
            <span class="pill x">R9 Null Secret</span>
            <span class="pill a">R10 OAuth 2.0</span>
            <span class="pill a">R11 Session Fixation</span>
            <span class="pill a">R12 Password Reset</span>
            <span class="pill a">R13 MFA Bypass</span>
            <span class="pill a">R14 JWT+IDOR Chain</span>
            <span class="pill a">R15 Final CTF</span>
        </div>

        <div class="features">
            <div class="feat">
                <div class="feat-icon">🔑</div>
                <h3>JWT Attacks</h3>
                <p>alg:none, weak secrets, algorithm confusion, header injection</p>
            </div>
            <div class="feat">
                <div class="feat-icon">🔓</div>
                <h3>Auth Bypass</h3>
                <p>OAuth, session fixation, password reset, MFA bypass</p>
            </div>
            <div class="feat">
                <div class="feat-icon">🔬</div>
                <h3>15 Labs</h3>
                <p>Interactive JWT manipulator — real-time</p>
            </div>
            <div class="feat">
                <div class="feat-icon">🚩</div>
                <h3>CTF Flags</h3>
                <p>JWT{...} format — room kasta flag</p>
            </div>
        </div>
        <div style="margin-top:.5rem;color:var(--text3);font-size:.8rem">Demo: <code
                style="color:var(--purple)">demo / Demo@1234</code></div>
    </div>
    <div class="container">
        <div class="footer">
            <div>
                <div class="footer-brand">🔐 SomJWT Academy</div>
                <div style="font-size:.75rem;color:var(--text3);margin-top:2px">Waxbarasho · Ethical Hacking · 🇸🇴
                </div>
            </div>
            <div class="footer-links">
                <a href="https://t.me/hacking_akhlaaqyin" target="_blank">📱 Telegram</a>
                <a href="https://discord.gg/55GhmhcSY" target="_blank">💬 Discord</a>
            </div>
        </div>
    </div>
</body>

</html>