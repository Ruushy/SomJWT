<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');
if (!jwt_logged_in()){echo json_encode(['correct'=>false]);exit;}
$data=json_decode(file_get_contents('php://input'),true);
$room_id=(int)($data['room_id']??0);$flag=trim($data['flag']??'');$user_id=(int)$_SESSION['jwt_user_id'];
if(!$room_id||!$flag){echo json_encode(['correct'=>false,'msg'=>'Flag geli!']);exit;}
if(!$db){echo json_encode(['correct'=>false,'msg'=>'DB failed — config.php check!']);exit;}
$chk=$db->query("SELECT status FROM user_progress WHERE user_id=$user_id AND room_id=$room_id LIMIT 1");
if($chk&&$chk->num_rows>0&&$chk->fetch_assoc()['status']==='completed'){echo json_encode(['correct'=>false,'msg'=>'Room dhammaystay!','locked'=>true]);exit;}
$r=$db->query("SELECT flag,xp_reward FROM rooms WHERE id=$room_id LIMIT 1");
if(!$r||$r->num_rows===0){echo json_encode(['correct'=>false,'msg'=>"Room $room_id not found — database.sql dib ku fulin!"]);exit;}
$room=$r->fetch_assoc();
if(strtolower(trim($flag))!==strtolower(trim($room['flag']))){echo json_encode(['correct'=>false,'msg'=>'Flag khaldan!']);exit;}
complete_room($user_id,$room_id);
echo json_encode(['correct'=>true,'xp'=>(int)$room['xp_reward'],'msg'=>'Hambalyo! 🎉']);
