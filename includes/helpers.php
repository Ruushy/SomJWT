<?php
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function jwt_logged_in()  { return !empty($_SESSION['jwt_user_id']); }
function jwt_require_login() {
    if (!jwt_logged_in()) { header('Location: ' . SITE_URL . '/pages/login.php'); exit; }
}
function jwt_current_user() {
    global $db;
    if (!jwt_logged_in() || !$db) return null;
    $uid = (int)$_SESSION['jwt_user_id'];
    $r = $db->query("SELECT * FROM users WHERE id=$uid LIMIT 1");
    return $r ? $r->fetch_assoc() : null;
}
function get_room_status($user_id, $room_id) {
    global $db;
    if (!$db) return 'locked';
    $r = $db->query("SELECT status FROM user_progress WHERE user_id=$user_id AND room_id=$room_id LIMIT 1");
    if (!$r || $r->num_rows === 0) return 'locked';
    return $r->fetch_assoc()['status'];
}
function get_current_step($user_id, $room_id) {
    global $db;
    if (!$db) return 0;
    $r = $db->query("SELECT current_step FROM user_progress WHERE user_id=$user_id AND room_id=$room_id LIMIT 1");
    if (!$r || $r->num_rows === 0) return 0;
    return (int)$r->fetch_assoc()['current_step'];
}
function advance_step($user_id, $room_id, $next_step) {
    global $db;
    if (!$db) return;
    $db->query("UPDATE user_progress SET current_step=$next_step WHERE user_id=$user_id AND room_id=$room_id AND current_step < $next_step");
}
function complete_room($user_id, $room_id) {
    global $db;
    if (!$db) return;
    $db->query("UPDATE user_progress SET status='completed',current_step=5,completed_at=NOW() WHERE user_id=$user_id AND room_id=$room_id");
    $r = $db->query("SELECT room_number FROM rooms WHERE id=$room_id LIMIT 1");
    if ($r) {
        $rn = (int)$r->fetch_assoc()['room_number'];
        $nx = $db->query("SELECT id FROM rooms WHERE room_number=".($rn+1)." LIMIT 1");
        if ($nx && $nx->num_rows > 0) {
            $nid = (int)$nx->fetch_assoc()['id'];
            $db->query("UPDATE user_progress SET status='unlocked' WHERE user_id=$user_id AND room_id=$nid AND status='locked'");
        }
    }
    $xr = $db->query("SELECT xp_reward FROM rooms WHERE id=$room_id LIMIT 1");
    if ($xr) {
        $xp = (int)$xr->fetch_assoc()['xp_reward'];
        $db->query("UPDATE users SET xp_points=xp_points+$xp WHERE id=$user_id");
        update_rank($user_id);
    }
}
function update_rank($user_id) {
    global $db;
    $r = $db->query("SELECT xp_points FROM users WHERE id=$user_id LIMIT 1");
    if (!$r) return;
    $xp = (int)$r->fetch_assoc()['xp_points'];
    if      ($xp >= 5250) $rank = 'SomJWT Legend';
    elseif  ($xp >= 4000) $rank = 'Auth Elite';
    elseif  ($xp >= 2800) $rank = 'Token Master';
    elseif  ($xp >= 1800) $rank = 'JWT Hunter';
    elseif  ($xp >= 900)  $rank = 'Bypass Expert';
    elseif  ($xp >= 350)  $rank = 'Token Cracker';
    else                  $rank = 'Token Novice';
    $rk = $db->real_escape_string($rank);
    $db->query("UPDATE users SET rank_title='$rk' WHERE id=$user_id");
}
function check_task_answer($user_id, $room_id, $task_num, $answer) {
    global $db;
    if (!$db) return false;
    $r = $db->query("SELECT correct_answer FROM tasks WHERE room_id=$room_id AND task_number=$task_num LIMIT 1");
    if (!$r || $r->num_rows === 0) return false;
    $correct = strtolower(trim($r->fetch_assoc()['correct_answer']));
    $given   = strtolower(trim($answer));
    if ($given === $correct) return true;
    if (str_contains($correct, $given) || str_contains($given, $correct)) return true;
    foreach (explode(' ', $correct) as $word) {
        if (strlen($word) > 3 && str_contains($given, $word)) return true;
    }
    return false;
}
