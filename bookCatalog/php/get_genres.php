<?php
    require_once "db/connection.php";
    $genres1 = $conn -> prepare("SELECT * FROM genres");
    $genres1 -> execute();
    $genres = $genres1 -> fetchAll(PDO::FETCH_ASSOC);
    foreach($genres as $genre){?>
        <option value="<?=$genre["genre"]?>"><?=$genre["genre"]?></option>
    <?}

?>