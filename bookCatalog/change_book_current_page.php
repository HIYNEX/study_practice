<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Изменение текущей страницы</title>
    <link rel="stylesheet" href="styles\style_change_book_current_page.css">
</head>
<body>
     <h2 class="h">Изменение книги</h2>

    <div class="wrap">
        <div class="form">
            <?include "php/get_book_info.php"?>
        </div>
        <a href="index.php"><button class="add_book_page">На главную</button></a>
    </div>
    
</body>
</html>