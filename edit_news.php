<?php

include "connetionOnDatabase.php";
if(isset($_POST["update_news"])){
    $id = $_POST["id"];
    $title = $_POST["title"];
    $details = $_POST["details"];
    $image = $_POST["image"];
    $sql = "UPDATE news

    SET
    title='$title',
    details='$details',
    image='$image'
    WHERE id='$id'";

    $result = $connetion->query($sql);
    if($result){
        header("Location:show_news.php");

    }

}

?>