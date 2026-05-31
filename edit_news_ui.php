<?php

include "connetionOnDatabase.php";

$id = $_GET["id"];

$sql = "SELECT * FROM news WHERE id='$id'";

$result = $connetion->query($sql);

$data = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News</title>
</head>
<body>

<center>

<h1>Edit News</h1>

<form action="edit_news.php" method="post">

<input
type="hidden"
name="id"
value="<?php echo $data["id"]; ?>"
>

<br><br>

<input
type="text"
name="title"
value="<?php echo $data["title"]; ?>"
>

<br><br>

<textarea name="details"><?php echo $data["details"]; ?></textarea>

<br><br>

<input
type="text"
name="image"
value="<?php echo $data["image"]; ?>"
>

<br><br>

<input type="submit" value="Update" name="update_news">

</form>

</center>

</body>
</html>