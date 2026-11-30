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

        <div class="goal_for_year">
            <?include "php/show_year_goal.php"?>
            <button id="goal_btn">Изменить годовую цель</button>
            <form action="php/change_year_goal.php" class="goal_input hidden" id="year_goal" method="POST">
                <input type="text" placeholder="Введите цель на год" required disabled id="goal_input" name="year_goal">
            </form>
                  
        </div>

        <div class="nav">
                <a href="add_book_page.php"><button>Добавить книгу</button></a>
                <div class="wrap_search">
                    <input type="text" placeholder="Поиск по названию..." id="search">
                    <div class="wrap_genres">
                        <p>Фильтр</p>
                        <select name="" id="filter">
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