<?php

require_once __DIR__ . '/../includes/config.php';

session_unset();
session_destroy();

header('Location: /cc_app/public/login.php');
exit;