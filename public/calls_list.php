<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

require_login();

//проверка, что пользователь админ (если перешёл по прямой ссылке)
if (!is_admin()) {
    set_flash('У вас нет права доступа к этой странице', 'error');
    header('Location: operator.php');
    exit;
}

//запрос для общего списка звонков
$stmt = $pdo->prepare('
    SELECT c.*, u.full_name AS operator_name
    FROM calls c
    LEFT JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
');
$stmt->execute();
$calls = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<h2>Список звонков</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Дата и время</th>
        <th>Оператор</th>
        <th>Клиент</th>
        <th>Телефон</th>
        <th>Город</th>
        <th>Тема</th>
        <th>Результат</th>
    </tr>
    <?php foreach ($calls as $call): ?>
        <tr>
            <td><?= htmlspecialchars($call['id']) ?></td>
            <td><?= htmlspecialchars($call['created_at']) ?></td>
            <td><?= htmlspecialchars($call['operator_name']) ?></td>
            <td><?= htmlspecialchars($call['client_name']) ?></td>
            <td><?= htmlspecialchars($call['phone']) ?></td>
            <td><?= htmlspecialchars($call['city']) ?></td>
            <td><?= htmlspecialchars($call['topic']) ?></td>
            <td><?= htmlspecialchars($call['result']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>