<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

//проверка авторизации
require_login();

$csrf_token = generate_csrf_token();

//загрузка подсказок из бд
$stmt = $pdo->prepare('SELECT id, title, content FROM hints ORDER BY id ASC');
$stmt->execute();
$hints = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php show_flash(); ?>

<h2>Запись звонка</h2>

<form method="POST" action="save_call.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

    <label>
        Имя:<br>
        <input type="text" name="client_name" required>
    </label><br><br>

    <label>
        Город:<br>
        <select name="city" required>
            <option value="Москва">Москва</option>
            <option value="Санкт-Петербург">Санкт-Петербург</option>
            <option value="Казань">Казань</option>
        </select>
    </label><br><br>

    <label>
        Телефон:<br>
        <input type="text" name="phone" required>
    </label><br><br>

    <label>
        Направление вопроса:<br>
        <select name="direction" required>
            <option value="Направление 1">Направление 1</option>
            <option value="Направление 2">Направление 2</option>
            <option value="Направление 3">Направление 3</option>
        </select>
    </label><br><br>

    <label>
        Тематика обращения:<br>
        <select name="topic" required>
            <option value="Тема 1">Тема 1</option>
            <option value="Тема 2">Тема 2</option>
            <option value="Тема 3">Тема 3</option>
        </select>
    </label><br><br>

    <label>
        Подтематика:<br>
        <select name="subtopic" required>
            <option value="Подтема 1">Подтема 1</option>
            <option value="Подтема 2">Подтема 2</option>
            <option value="Подтема 3">Подтема 3</option>
        </select>
    </label><br><br>

    <label>
        <input type="checkbox" name="send_letter" value="1">
        Отправить письмо
    </label><br><br>

    <label>
        Результат звонка:<br>
        <select name="result" required>
            <option value="Вопрос решён">Вопрос решён</option>
            <option value="Перезвонить">Перезвонить</option>
        </select>
    </label><br><br>

    <label>
        Комментарий:<br>
        <textarea name="comment" rows="4" cols="40"></textarea>
    </label><br><br>

    <button type="submit">Сохранить</button>
</form>

<hr>

<?php foreach ($hints as $hint): ?>
    <div class="hint">
        <details>
            <summary><?= htmlspecialchars($hint['title']) ?></summary>
            <p><?= nl2br(htmlspecialchars($hint['content']))?></p>
        </details>
    </div>
<?php endforeach; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>