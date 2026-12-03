<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        http_response_code(405);
        exit();
    }
    

    require_once "db/connection.php";

    $book_info = $conn -> prepare("SELECT * FROM books WHERE id = :id");
    $book_info -> execute([
        ":id" => $_POST["book_id"]
    ]);


    foreach($book_info as $info){?>
        <h3>Название: <?=$info["title"]?></h3>
        <p>Кол-во страниц: <?=$info["pages"]?></p>
        <p>Статус книги: <?=$info["status"]?></p>
        <p>Текущая страница: <?=$info["current_page"]?></p>
        <form class="form_red" action="php/change_current_page.php" method="POST">
            <input type="hidden" value="<?=$info["id"]?>" name="book_id">
            <input class="red_page" type="text" placeholder="Введите вашу текущую страницу" required name="current_page">
            <input class="bth_rid"  type="submit" value="изменить">
        </form>
        <form class="form_red" action="php/delete_book.php" method="POST">
            <input type="hidden" value="<?=$info["id"]?>" name="book_id">
            <input class="bth_rid"  type="submit" value="Удалить книгу">
        </form>  
    <?};
    
?>