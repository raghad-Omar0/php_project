<!DOCTYPE html>
<html>
<head>
    <meta charset ="UTF-8">
    <meta name="viewport" content="width=device-width , initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <center>
        <h1>
            Hello in login pag
        </h1>
        <?php
        if(isset($_GET["statusCode"])){
            if($_GET["statusCode"] == "201"){
                echo "<br> Account Created</br>";
            } 
        }
        ?>
        <form action="login_user.php" method="post">
            <label>email</lable>
            <input type="email" name="email">
            <br>
            <label>password</lable>
            <input type="password" name="password">
            <br>
            <input type="submit" name="login" value="login">

        </from>
    </center>
</body>
</html>