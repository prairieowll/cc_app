<?php

//создание флэш уведомлений
function set_flash($message, $type) {
    $_SESSION['flash'] = [
        'message'=> $message,
        'type'=> $type
    ];
}

//вывод уведомлений
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $class = 'flash flash-' . htmlspecialchars($flash['type']);
        echo "<div class=\"$class\">" . htmlspecialchars($flash['message']) ."</div>";
    }
}