<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

//переадресация в зависимости от авторизации и статуса
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
} elseif (is_admin()) {
    header('Location: calls_list.php');
    exit;
} else {
    header('Location: operator.php');
    exit;
}