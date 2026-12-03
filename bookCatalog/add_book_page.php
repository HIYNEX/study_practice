<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление книги</title>
    <link rel="stylesheet" href="styles\style_add_book_page.css">
</head>
<body>
    <h2 class="h">Добавление книги в каталог</h2>
        <div class="wrap">
            <p><?=$_SESSION["message"]?></p>
            <form action="php/add_book.php" method="POST" enctype="multipart/form-data">
                <label for="cover">Обложка</label>
                <input  type="file" name="cover" class="filePic" required placeholder="Выберите картинку/обложку книги" id="cover">
                

                <label for="title">Название</label>
                <input type="text" name="title" required placeholder="Введите название книги">

                <label for="author">Автор</label>
                <input type="text" name="author" placeholder="Введите автора книги" required>

                <label for="genre">Жанр</label>
                <select class="select" name="genre">
                    <?include "php/get_genres.php";?>
                </select>
                

                <label for="amount_of_pages">Кол-во страниц</label>
                <input type="text" name="amount_of_pages" placeholder="введите кол-во страниц" required>

                <input type="submit" value="Добавить книгу" class="btn">
            </form>
            <a href="index.php"><button class="add_book_page">На главную</button></a>
        </div>

</body>
</html>