<?php

include "connetionOnDatabase.php";
if(isset($_POST["add_category"])){
    $name = $_POST["name"];
    $sql = "INSERT INTO categories(name)
    VALUES ('$name')";
    $result = $connetion->query($sql);
    if($result){
        header("Location:show_categories.php");
        exit();
    }else{
        header("Location:add_category_ui.php");
        exit();

    }

}

?>