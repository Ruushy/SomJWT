<?php
function jwt_register($username, $password, $email = '') {
    global $db;
    if (!$db) return ['ok'=>false,'msg'=>'DB failed'];
    $u = $db->real_escape_string(trim($username));
    $e = $db->real_escape_string(trim($email));
    if (strlen($u) < 3) return ['ok'=>false,'msg'=>'Username 3+ xaraf'];
    if (strlen($password) < 6) return ['ok'=>false,'msg'=>'Password 6+ xaraf'];
    $chk = $db->query("SELECT id FROM users WHERE username='$u' LIMIT 1");
    if ($chk && $chk->num_rows > 0) return ['ok'=>false,'msg'=>'Username la isticmaalay'];
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $h = $db->real_escape_string($hash);
    $db->query("INSERT INTO users (username,password,email) VALUES ('$u','$h','$e')");
    $uid = $db->insert_id;
    $rooms = $db->query("SELECT id,room_number FROM rooms ORDER BY room_number");
    if ($rooms) while ($row = $rooms->fetch_assoc()) {
        $st = $row['room_number'] == 1 ? 'unlocked' : 'locked';
        $db->query("INSERT IGNORE INTO user_progress (user_id,room_id,status,current_step) VALUES ($uid,{$row['id']},'$st',0)");
    }
    return ['ok'=>true,'uid'=>$uid];
}
function jwt_login($username, $password) {
    global $db;
    if (!$db) return ['ok'=>false,'msg'=>'DB failed'];
    $u = $db->real_escape_string(trim($username));
    $r = $db->query("SELECT * FROM users WHERE username='$u' LIMIT 1");
    if (!$r || $r->num_rows === 0) return ['ok'=>false,'msg'=>'Username ama password khaldan'];
    $user = $r->fetch_assoc();
    if (!password_verify($password, $user['password'])) return ['ok'=>false,'msg'=>'Username ama password khaldan'];
    $chk = $db->query("SELECT COUNT(*) c FROM user_progress WHERE user_id={$user['id']}");
    if ($chk && (int)$chk->fetch_assoc()['c'] === 0) {
        $rooms = $db->query("SELECT id,room_number FROM rooms ORDER BY room_number");
        if ($rooms) while ($row = $rooms->fetch_assoc()) {
            $st = $row['room_number']==1 ? 'unlocked' : 'locked';
            $db->query("INSERT IGNORE INTO user_progress (user_id,room_id,status,current_step) VALUES ({$user['id']},{$row['id']},'$st',0)");
        }
    }
    $_SESSION['jwt_user_id'] = $user['id'];
    $_SESSION['jwt_username'] = $user['username'];
    return ['ok'=>true];
}
function jwt_logout() {
    unset($_SESSION['jwt_user_id'], $_SESSION['jwt_username']);
    session_destroy();
    header('Location: ' . SITE_URL . '/pages/login.php'); exit;
}
