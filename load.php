<?php
// load.php - returns saved toasts as application/json
header('Content-Type: application/json; charset=utf-8');
$path = __DIR__ . '/toasts.json';
if(!file_exists($path)){
    echo json_encode(array('toasts'=>array()), JSON_UNESCAPED_UNICODE);
    exit;
}
$raw = file_get_contents($path);
if($raw === false){
    echo json_encode(array('toasts'=>array()), JSON_UNESCAPED_UNICODE);
    exit;
}
$data = json_decode($raw, true);
if($data === null){
    // If file exists but invalid, return empty
    echo json_encode(array('toasts'=>array()), JSON_UNESCAPED_UNICODE);
    exit;
}
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>