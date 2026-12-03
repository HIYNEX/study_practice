<?php

    require_once "db/connection.php";
    $read_book = $conn -> prepare("SELECT COUNT(*) AS cnt FROM books WHERE status = :status");
    $read_book -> execute([
        ":status" => "Прочитано"
    ]);
    $r_book = $read_book -> fetch(PDO::FETCH_ASSOC);
    $year_goal = $conn -> prepare("SELECT goal FROM year_goal");
    $year_goal -> execute();
    $goal = $year_goal -> fetch(PDO::FETCH_ASSOC);

    ?><h2 class="text2">Сколько книг прочитано/годовая цель: <?=$r_book["cnt"]?>/<?=$goal["goal"]?></h2><?


?>