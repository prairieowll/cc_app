<!DOCTYPE html>
<html lang="ru">

<head>
   <meta charset="utf-8">
   <title>Комус</title>
   <link rel="stylesheet" href="assets/styles.css">
</head>

<body>
   <header>
      <h1>Колл центр</h1>
      <nav>
         <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="operator.php">Текущий звонок</a>
            <?php if (is_admin()): ?>
               | <a href="calls_list.php">Список звонков</a>
            <?php endif; ?>
            | <a href="logout.php">Выход</a>
         <?php endif; ?>
      </nav>
   </header>
   <main>