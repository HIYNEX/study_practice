<?
require_once "db/connection.php";
$books = $conn -> prepare("SELECT books.id, books.book_cover, books.title, books.author, genres.genre, books.status, books.current_page, books.pages FROM books JOIN genres ON books.id_genre = genres.id");
$books -> execute();
$books = $books -> fetchAll();

foreach($books as $book){
    if($book["current_page"] == 0){
        $percent = 0;
    }else{
        $one_precent = $book["current_page"] / $book["pages"];
        $percent = $one_precent * 100;
    }
    
;
    
    ?>
    <div class="book">
        <img src="<?=$book["book_cover"]?>">
        <p><?=round($percent,1)?>%</p>
        <h3 id="book_title"><?=$book["title"]?></h3>
        <p><?=$book["author"]?></p>
        <p id="book_genre"><?=$book["genre"]?></p>
        <p><?=$book["status"]?></p>
        <p><?=$book["current_page"]?>/<?=$book["pages"]?></p>
        <form action="change_book_current_page.php" method="POST">
            <input type="hidden" value="<?=$book["id"]?>" name="book_id">
            <input class="bth_rid" type="submit" value="Изменить">
        </form>
    </div>
<?}

?>