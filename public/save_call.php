<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

require_login();

//верификация csrf
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
   die('Ошибка безопасности');
}

$client_name = $_POST['client_name'] ?? '';
$city = $_POST['city'] ?? '';
$phone = $_POST['phone'] ?? '';
$direction = $_POST['direction'] ?? '';
$topic = $_POST['topic'] ?? '';
$subtopic = $_POST['subtopic'] ?? '';
$send_letter = $_POST['send_letter'] ?? 0;
$result = $_POST['result'] ?? '';
$comment = $_POST['comment'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;

$stmt = $pdo->prepare('
   INSERT INTO calls 
   (client_name, city, phone, direction, topic, subtopic, send_letter, result, comment, user_id)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
');
$stmt->execute([
   $client_name,
   $city,
   $phone,
   $direction,
   $topic,
   $subtopic,
   $send_letter,
   $result,
   $comment,
   $user_id
]);

set_flash('Данные о звонке успешно сохранены','success');
header('Location: /cc_app/public/operator.php');
exit;