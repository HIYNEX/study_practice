<?php

    require_once "db/connection.php";
    $year_goal = $conn -> prepare("SELECT goal FROM year_goal");
    $year_goal -> execute();
    $goal = $year_goal -> fetch(PDO::FETCH_ASSOC);

    ?><h2><?=$goal["goal"]?></h2><?


?>