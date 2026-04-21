<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');
if (!jwt_logged_in()) { echo json_encode(['correct'=>false,'msg'=>'Login required']); exit; }
$data=json_decode(file_get_contents('php://input'),true);
$room_id=(int)($data['room_id']??0); $task_num=(int)($data['task_num']??0);
$answer=trim($data['answer']??''); $step=(int)($data['step']??0);
$user_id=(int)$_SESSION['jwt_user_id'];
if (!$room_id||!$answer){echo json_encode(['correct'=>false,'msg'=>'Incomplete']);exit;}
$status=get_room_status($user_id,$room_id);
if($status==='locked'){echo json_encode(['correct'=>false,'msg'=>'Locked']);exit;}
if($status==='completed'){echo json_encode(['correct'=>false,'msg'=>'Room dhammaystay — Reset ku bilaab!','locked'=>true]);exit;}
if($task_num===0){advance_step($user_id,$room_id,1);echo json_encode(['correct'=>true,'next_step'=>1,'msg'=>'Casharka la akhriday!']);exit;}
$correct=check_task_answer($user_id,$room_id,$task_num,$answer);
if($correct){$next=$step+1;advance_step($user_id,$room_id,$next);echo json_encode(['correct'=>true,'next_step'=>$next,'msg'=>'Saxan! ✅']);}
else{echo json_encode(['correct'=>false,'msg'=>'Jawaab khaldan — isku day!']);}
