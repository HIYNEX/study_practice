<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        http_response_code(405);
        exit();
    }
    
    if(!isset($_POST["current_page"]) or empty($_POST["current_page"])){
        $_SESSION["message"] = ("Заполните поле!");
        header("location:../index.php?stat=err");
        exit();
    }

    $id = (int) $_POST["book_id"];
    $current_page = (int) $_POST["current_page"];
    if($current_page < 0){
        $_SESSION["message"] = ("Страница не может быть меньше нуля!");
        header("location:../index.php?stat=err");
        exit();
    }

    require_once "../db/connection.php";

    $change_current_page = $conn -> prepare("UPDATE books SET current_page = :current_page WHERE id = :id");
    $change_current_page -> execute([
        ":current_page" => $current_page,
        ":id" => $id
    ]);
    

    $pages = $conn -> prepare("SELECT current_page, pages FROM books WHERE id = :id");
    $pages -> execute([
        ":id" => $id
    ]);
    $book = $pages -> fetch(PDO::FETCH_ASSOC);

    $current_page = (int) $book["current_page"];
    $pages = (int) $book["pages"];

    
    if($current_page === $pages){
        $status_value = "Прочитано";
    }
    else if($current_page !== 0 && $current_page < $pages){
        $status_value = "Читаю";
    }
    
    $status = $conn -> prepare("UPDATE books SET status = :status WHERE id = :id");
    $status -> execute([
        ":status" => $status_value,
        ":id" => $id
    ]);

    $_SESSION["message"] = ("Текущая страница была изменена!");

    header("location:../index.php?stat=ok");
    exit();
?>