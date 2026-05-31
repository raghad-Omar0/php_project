<?php

session_start();

include "connetionOnDatabase.php";

$sql = "SELECT * FROM categories";

$result = $connetion->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News</title>
</head>
<body>

<center>

<h1>Add News</h1>

<form action="add_news.php" method="post">

<input type="text" name="title" placeholder="Title">

<br>
<br>
<textarea name="details" placeholder="Details"></textarea>

<br>
<br>
<input type="text" name="image" placeholder="Image Name">

<br>
<br>
<select name="category_id">

<?php

while($data = $result->fetch_assoc()){

?>

<option value="<?php echo $data["id"]; ?>">

<?php echo $data["name"]; ?>

</option>

<?php
}
?>

</select>

<br>
<br>
<input type="submit" value="Add News" name="add_news">

</form>
<br>
<br>
<a href="dashboard.php">Back to Home Page</a>
</center>

</body>
</html>