<?php

//проверка авторизации
function require_login(){
    if (empty($_SESSION['user_id'])) {
        header('Location: /cc_app/public/login.php');
        exit;
    }
}

//проверка является ли пользователь админом
function is_admin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}