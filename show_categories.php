<?php

include "connetionOnDatabase.php";

$sql = "SELECT * FROM categories";

$result = $connetion->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Categories</title>
</head>
<body>

<center>

<h1>All Categories</h1>

<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
</tr>

<?php

while($data = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $data["id"]; ?></td>

<td><?php echo $data["name"]; ?></td>

<?php
}
?>

</table>
<br>
<br>
<a href="dashboard.php">Back to Home Page</a>
</center>

</body>
</html>