<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        http_response_code(405);
        exit();
    }

    if(!isset($_POST["year_goal"]) or empty($_POST["year_goal"])){
        $_SESSION["message"] = ("Заполните поле!");
        header("location:../addCarPage.php?stat=err");
        exit();
    }

    $year_goal = $_POST["year_goal"];
    $id = 1;

    require_once "../db/connection.php";

    $change_year_goal = $conn -> prepare("UPDATE year_goal SET goal = :goal WHERE id = :id");
    $change_year_goal -> execute([
        ":goal" => $year_goal,
        ":id" => $id
    ]);

    $_SESSION["message"] = ("Годовая цель изменена успешно!");

    header("location:../index.php?stat=ok");
    exit();
?>