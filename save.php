<?php
// save.php - receives JSON POST and saves toasts to toasts.json
header('Content-Type: text/plain; charset=utf-8');
// Read raw body
$raw = file_get_contents('php://input');
if(!$raw){
    echo "Немає вхідних даних.";
    exit;
}
$data = json_decode($raw, true);
if($data === null){
    echo "Помилка: не вдалося розпізнати JSON.";
    exit;
}
$path = __DIR__ . '/toasts.json';
$result = file_put_contents($path, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
if($result === false){
    echo "Помилка при збереженні файлу.";
    http_response_code(500);
} else {
    echo "Збережено успішно (" . date('Y-m-d H:i:s') . ").";
}
?>