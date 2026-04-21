-- ═══════════════════════════════════════════════════════════════
-- SomJWT Academy — Database
-- JWT + Authentication Bypass Platform
-- Author: Cabdi Wali Axmed Cabdi Salaam (arkani659)
-- ═══════════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS somjwt_academy CHARACTER SET utf8mb4;
USE somjwt_academy;

-- ── Users ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(80)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  email      VARCHAR(120),
  xp_points  INT DEFAULT 0,
  rank_title VARCHAR(60)  DEFAULT 'Token Novice',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Rooms ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS rooms (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  room_number INT NOT NULL UNIQUE,
  title       VARCHAR(120) NOT NULL,
  description TEXT,
  category    ENUM('JWT Basics','JWT Attacks','Auth Bypass','Advanced') DEFAULT 'JWT Basics',
  difficulty  ENUM('Beginner','Expert','Master') DEFAULT 'Beginner',
  xp_reward   INT DEFAULT 100,
  flag        VARCHAR(80)
);

-- ── Tasks ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS tasks (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  room_id        INT NOT NULL,
  task_number    INT NOT NULL,
  title          VARCHAR(120),
  question       TEXT,
  correct_answer VARCHAR(200),
  hint           VARCHAR(200),
  task_type      ENUM('theory','practical') DEFAULT 'theory'
);

-- ── User Progress ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS user_progress (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  room_id      INT NOT NULL,
  status       ENUM('locked','unlocked','completed') DEFAULT 'locked',
  current_step INT DEFAULT 0,
  completed_at TIMESTAMP NULL,
  UNIQUE KEY uq_user_room (user_id, room_id)
);

-- ════════════════════════════════════════════════════════════════
-- SEED DATA
-- ════════════════════════════════════════════════════════════════

-- Demo user (password: Demo@1234)
INSERT IGNORE INTO users (username,password,email,xp_points,rank_title)
VALUES ('demo','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','demo@somjwt.so',0,'Token Novice');

-- ── Rooms Seed ──────────────────────────────────────────────────
INSERT IGNORE INTO rooms (room_number,title,description,category,difficulty,xp_reward,flag) VALUES
-- JWT Basics (1-4)
(1,  'JWT Hordhac',              'JWT waa maxay iyo sida uu u shaqeeyo',                      'JWT Basics','Beginner',100, 'JWT{w3lc0m3_t0_jwt_w0rld}'),
(2,  'JWT Structure',            'Header, Payload, Signature — saddexda qayb',                 'JWT Basics','Beginner',150, 'JWT{jwt_str4ctur3_m4st3r}'),
(3,  'JWT Decode',               'JWT decode garida iyo claims-ka akhridhida',                 'JWT Basics','Beginner',200, 'JWT{d3c0d3_th3_t0k3n}'),
(4,  'JWT Signing Algorithms',   'HS256, RS256, ES256 — algorithms-ka kala duwan',             'JWT Basics','Beginner',250, 'JWT{4lg0r1thm_4w4r3n3ss}'),
-- JWT Attacks (5-9)
(5,  'Algorithm None Attack',    'alg:none bypass — signature verification skip',              'JWT Attacks','Expert', 350, 'JWT{4lg_n0n3_byp4ss}'),
(6,  'Weak Secret Brute Force',  'Weak HS256 secret brute force cracking',                    'JWT Attacks','Expert', 400, 'JWT{w34k_s3cr3t_cr4ck3d}'),
(7,  'Algorithm Confusion RS→HS','RS256 public key HS256 secret ahaan isticmaal',             'JWT Attacks','Expert', 450, 'JWT{4lg_c0nfus10n_pwn3d}'),
(8,  'JWT Header Injection',     'kid, jku, x5u header parameters injection',                 'JWT Attacks','Expert', 500, 'JWT{h34d3r_1nj3ct10n}'),
(9,  'JWT Secret Null/Empty',    'Empty secret iyo null byte attacks',                        'JWT Attacks','Expert', 500, 'JWT{null_s3cr3t_byp4ss}'),
-- Auth Bypass (10-13)
(10, 'OAuth 2.0 Hordhac',        'OAuth flows iyo access token misuse',                       'Auth Bypass','Expert', 450, 'JWT{0auth_fl0w_pwn3d}'),
(11, 'Session Fixation',         'Session fixation iyo session hijacking',                    'Auth Bypass','Expert', 500, 'JWT{s3ss10n_f1x4t10n}'),
(12, 'Password Reset Bypass',    'Insecure password reset token bypass',                      'Auth Bypass','Expert', 550, 'JWT{p4ssw0rd_r3s3t_byp4ss}'),
(13, 'MFA Bypass Techniques',    'Multi-factor authentication bypass methods',                'Auth Bypass','Master', 600, 'JWT{mf4_byp4ss_m4st3r}'),
-- Advanced (14-15)
(14, 'JWT + IDOR Chain',         'JWT manipulation + IDOR combined attack',                   'Advanced','Master', 650, 'JWT{jwt_1d0r_ch41n}'),
(15, 'Final CTF Boss',           'Dhammaan JWT + Auth techniques isku dar',                   'Advanced','Master', 800, 'JWT{s0mjwt_m4st3r_gr4d}');

-- ── Tasks Seed ──────────────────────────────────────────────────
INSERT IGNORE INTO tasks (room_id,task_number,title,question,correct_answer,hint,task_type) VALUES
-- Room 1: JWT Hordhac
(1,1,'JWT Full Name','JWT waxay taagan tahay maxay?','json web token','J___ W___ T___','theory'),
(1,2,'JWT Purpose','JWT maxaa loo isticmaalaa?','authentication','user identity prove garaa','theory'),
(1,3,'JWT Format','JWT format-kiisa gaar ah?','three parts separated by dots','header.payload.signature','theory'),
(1,4,'JWT Separator','JWT parts-ka kala qaybiya maxay?','dot','period character','theory'),
-- Room 2: JWT Structure
(2,1,'Header','JWT header maxaa ku jira?','algorithm and token type','alg iyo typ','theory'),
(2,2,'Payload','JWT payload maxaa ku jira?','claims','user data + expiry','theory'),
(2,3,'Signature','JWT signature maxaa loogu isticmaalaa?','verify integrity','token tamper check','theory'),
(2,4,'Encoding','JWT parts sidee loo encode garaa?','base64url','base64 URL-safe encoding','theory'),
-- Room 3: JWT Decode
(3,1,'Decode Tool','JWT decode-ka tool-ka ugu badan?','jwt.io','online decoder','theory'),
(3,2,'Claims','JWT claims waa maxay?','data fields','iss, sub, exp, iat','theory'),
(3,3,'sub Claim','sub claim waxay ka dhigan tahay maxay?','subject','user identifier','theory'),
(3,4,'exp Claim','exp claim waxay ka dhigan tahay maxay?','expiration','token expiry time','theory'),
-- Room 4: Signing Algorithms
(4,1,'HS256','HS256 waa maxay?','hmac sha256','symmetric algorithm','theory'),
(4,2,'RS256','RS256 waa maxay?','rsa sha256','asymmetric algorithm','theory'),
(4,3,'Symmetric','Symmetric algorithm farriin waa maxay?','same key signs and verifies','one key both ways','theory'),
(4,4,'Best Algorithm','JWT production-ka algorithm-ka ugu secure?','RS256','asymmetric = more secure','theory'),
-- Room 5: Algorithm None
(5,1,'None Attack','Algorithm none attack waa maxay?','skip signature verification','no signature needed','theory'),
(5,2,'Vulnerable Code','None attack maxay server side vulnerable ka dhigtaa?','accepts none algorithm','no algorithm validation','theory'),
(5,3,'Payload Change','None attack marka payload-ka maxaa la beddelaa?','role or user id','admin claims inject','theory'),
(5,4,'Payload','Algorithm none attack payload?','{"alg":"none"}','alg value bedel','practical'),
-- Room 6: Weak Secret
(6,1,'Brute Force','HS256 brute force maxaa macnaheedu?','guess the secret','dictionary attack','theory'),
(6,2,'Tool','JWT crack tool-ka ugu badan?','hashcat','hashcat or john','theory'),
(6,3,'Weak Secrets','Weak secret tusaalayaal?','secret123','common passwords','theory'),
(6,4,'After Crack','Secret-ka haddaa helto maxaad samaynaysaa?','forge new token','sign new JWT','practical'),
-- Room 7: Algorithm Confusion
(7,1,'Confusion','Algorithm confusion attack waa maxay?','rs256 to hs256 switch','public key as secret','theory'),
(7,2,'Public Key','RS256 public key sidee loo isticmaalaa?','as hs256 secret','symmetric confusion','theory'),
(7,3,'Why Works','Maxaa confusion attack shaqeeya?','server uses public key to verify hs256','key reuse vulnerability','theory'),
(7,4,'Payload','Algorithm confusion payload?','change alg to hs256','RS256 to HS256','practical'),
-- Room 8: Header Injection
(8,1,'kid Parameter','kid parameter waa maxay?','key id','which key to use','theory'),
(8,2,'jku Parameter','jku parameter waa maxay?','jwk set url','where to get keys','theory'),
(8,3,'kid Injection','kid SQL injection sidee?','sql in kid field','kid parameter inject','theory'),
(8,4,'jku Bypass','jku bypass sidee?','point to attacker jwks','attacker controlled URL','practical'),
-- Room 9: Null Secret
(9,1,'Null Secret','Empty string secret maxay keentaa?','bypass verification','no secret = no verify','theory'),
(9,2,'Null Byte','Null byte attack waa maxay?','terminate string early','string truncation','theory'),
(9,3,'Empty Check','Server sidee empty secret u xaqiijisaa?','no validation','missing check','theory'),
(9,4,'Payload','Null secret payload?','empty string signature','sign with empty string','practical'),
-- Room 10: OAuth
(10,1,'OAuth','OAuth 2.0 waa maxay?','authorization framework','delegated access','theory'),
(10,2,'Access Token','OAuth access token waa maxay?','bearer token','API access credential','theory'),
(10,3,'State Param','OAuth state parameter maxaa loogu isticmaalaa?','csrf protection','anti-csrf token','theory'),
(10,4,'Implicit Flow','OAuth implicit flow dhibaatada?','token in url','exposed in browser','theory'),
-- Room 11: Session Fixation
(11,1,'Session Fix','Session fixation waa maxay?','pre-set session id','attacker sets session','theory'),
(11,2,'Attack Flow','Session fixation flow-ka?','send victim fixed session','login with attacker id','theory'),
(11,3,'Prevention','Session fixation looga hortagaa?','regenerate session after login','new session on auth','theory'),
(11,4,'Session Hijack','Session hijacking vs fixation?','stealing vs setting','different methods','theory'),
-- Room 12: Password Reset
(12,1,'Reset Token','Password reset token waa maxay?','temporary credential','one-time link','theory'),
(12,2,'Predictable','Predictable reset token dhibaata?','guessable token','no randomness','theory'),
(12,3,'Host Header','Host header injection reset-ka?','redirect reset link','attacker domain','theory'),
(12,4,'Bypass','Reset bypass method?','reuse old token','token not invalidated','practical'),
-- Room 13: MFA Bypass
(13,1,'MFA Types','MFA types-ka?','totp sms app','authenticator types','theory'),
(13,2,'Rate Limit','MFA brute force maxaa looga hortagaa?','rate limiting','attempt limits','theory'),
(13,3,'Response Manipulation','MFA bypass sida?','intercept modify response','change false to true','theory'),
(13,4,'Backup Codes','Backup codes vulnerability?','single use bypass','one time codes','practical'),
-- Room 14: JWT + IDOR Chain
(14,1,'Chain','JWT + IDOR chain waa maxay?','modify jwt then idor','combined attack','theory'),
(14,2,'Step 1','Chain tallaabada 1aad?','decode jwt','read token claims','theory'),
(14,3,'Step 2','Chain tallaabada 2aad?','modify user id in jwt','change sub claim','theory'),
(14,4,'Impact','Chain attack impact?','access other accounts','horizontal privilege escalation','practical'),
-- Room 15: Final CTF
(15,1,'Best Attack','JWT attack-ka ugu wax ku ool?','context dependent','depends on implementation','theory'),
(15,2,'Prevention 1','JWT looga hortagaa?','verify algorithm','enforce expected alg','theory'),
(15,3,'Prevention 2','Auth bypass looga hortagaa?','strong session management','secure tokens','theory'),
(15,4,'Final Flag','Dhammaan rooms dhammeystay?','JWT{s0mjwt_m4st3r_gr4d}','all 15 rooms done!','challenge');
