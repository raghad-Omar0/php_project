<?php 

include "connetionOnDatabase.php";
function validateDate($data){
    $data = trim($data);
    $data = htmlspecialchars($data);
    return $data;
}
if($connetion->error == false){
    if(isset($_POST["create_account"])){
        $name= validateDate($_POST["name"]);
        $email = validateDate($_POST["email"]);
        $password = password_hash(validateDate($_POST["password"]),PASSWORD_BCRYPT);

    $sql ="INSERT INTO users(name,email,password) 
    VALUES ('$name' ,'$email','$password')";

    $result = $connetion->query($sql);
    if($result==true){
        header("Location:login_users_ui.php?statusCode=201");
    }else{
        echo"faild";
    }
    } 
}
?>