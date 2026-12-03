<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Домашняя библиотека</title>
    <link rel="stylesheet" href="styles\style_index.css">
    <script src="js/scripts.js" defer></script>
</head>
<body>
    <header>
        <h2>Архив старообрядцев</h2>

        <div class="goal goal_for_year">
            <?include "php/show_year_goal.php"?>
            <div class="bth-g">
                <button class="bth-goal" id="goal_btn">Изменить годовую цель</button>
                <form action="php/change_year_goal.php" class="goal_input hidden" id="year_goal" method="POST">
                    <input class="goal_input_hidden" type="number" placeholder="Введите кол-во книг" required disabled id="goal_input" name="year_goal" maxlength="10" >
                </form>
            </div>
                  
        </div>

        <div class="nav">
            <?=$_SESSION["message"]?>
                <a href="add_book_page.php"><button class="add_book_page">Добавить книгу</button></a>
                <div class="filter_poick">
                    <input type="text" class="poick" placeholder="Поиск по названию..." id="search">
                    <div class="wrap_genres">
                        <p>Фильтр</p>
                        <select class="select" name="" id="filter">
                            <option value="all">Всё</option>
                            <?include "php/get_genres.php"?>
                        </select>            
                    </div>
                </div>
            </div>
    </header>


    


    
    <main>
        <div class="catalog">
            <div class="wrapper">
                <?include "php/get_books.php";?>
            </div>
        </div>
    </main>

    <footer></footer>
</body>
</html>