<?php
require 'config.php';
require_login();
header('Content-Type: application/json');

if(!isset($_FILES['audio'])) exit(json_encode(['success'=>false,'error'=>'No audio uploaded']));
$uploadDir = 'uploads/audio/';
if(!is_dir($uploadDir)) mkdir($uploadDir,0777,true);

$filename = uniqid('audio_').'.webm';
$filepath = $uploadDir.$filename;

if(move_uploaded_file($_FILES['audio']['tmp_name'],$filepath)){
    echo json_encode(['success'=>true,'url'=>$filepath]);
}else echo json_encode(['success'=>false,'error'=>'Failed to save audio']);
