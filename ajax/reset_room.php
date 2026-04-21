<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');
if(!jwt_logged_in()){echo json_encode(['ok'=>false]);exit;}
$data=json_decode(file_get_contents('php://input'),true);
$room_id=(int)($data['room_id']??0);$user_id=(int)$_SESSION['jwt_user_id'];
if(!$room_id){echo json_encode(['ok'=>false]);exit;}
$r=$db->query("SELECT xp_reward FROM rooms WHERE id=$room_id LIMIT 1");
if($r){$xp=(int)$r->fetch_assoc()['xp_reward'];
    $chk=$db->query("SELECT status FROM user_progress WHERE user_id=$user_id AND room_id=$room_id LIMIT 1");
    if($chk&&$chk->fetch_assoc()['status']==='completed')$db->query("UPDATE users SET xp_points=GREATEST(0,xp_points-$xp) WHERE id=$user_id");}
$db->query("UPDATE user_progress SET status='unlocked',current_step=0,completed_at=NULL WHERE user_id=$user_id AND room_id=$room_id");
echo json_encode(['ok'=>true]);
