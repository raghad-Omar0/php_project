<?php

session_start();

include "connetionOnDatabase.php";

if(isset($_POST["add_news"])){

    $title = $_POST["title"];

    $details = $_POST["details"];

    $image = $_POST["image"];

    $category_id = $_POST["category_id"];

    $user_id = $_SESSION["authUser"]["id"];

    $sql = "INSERT INTO news
    (title,details,image,category_id,user_id,status)

    VALUES

    ('$title','$details','$image','$category_id','$user_id','active')";

    $result = $connetion->query($sql);

    if($result){

        header("Location:show_news.php");
        exit();

    }else{

        header("Location:add_news_ui.php");
        exit();

    }

}

?>