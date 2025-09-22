<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/flash.php';

//обработка формы авторизации
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ??'';

    $stmt = $pdo->prepare('SELECT id, username, password_hash, role, full_name FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    //проверка логина и пароля
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        header('Location: /cc_app/public/operator.php');
        exit;
    } else {
        set_flash('Неверный логин или пароль','error');
    }
}
?>

<?php include __DIR__ .'/../includes/header.php'; ?>

<h1>Авторизация</h1>

<?php show_flash(); ?>

<form method="POST">
    <label>
        Логин: <input type="text" name="username" required>
    </label><br><br>

    <label>
        Пароль: <input type="password" name="password" required>
    </label><br><br>

    <button type="submit">Войти</button>
</form>

<?php include __DIR__ .'/../includes/footer.php'; ?>