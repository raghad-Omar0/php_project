<?php

include "connetionOnDatabase.php";

$id = $_GET["id"];

$sql = "UPDATE news
SET status='deleted'
WHERE id='$id'";

$result = $connetion->query($sql);

if($result){

    header("Location:show_news.php");

}

?>