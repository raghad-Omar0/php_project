<?php

include "connetionOnDatabase.php";

$sql = "SELECT * FROM news
WHERE status='deleted'";

$result = $connetion->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted News</title>
</head>
<body>

<center>

<h1>Deleted News</h1>

<table border="1">

<tr>

<th>ID</th>
<th>Title</th>
<th>Details</th>
<th>Image</th>

</tr>

<?php while($data = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $data["id"]; ?></td>

<td><?php echo $data["title"]; ?></td>

<td><?php echo $data["details"]; ?></td>

<td><?php echo $data["image"]; ?></td>

</tr>

<?php } ?>

</table>

<br>
<br>
<a href="dashboard.php">Back to Home Page</a>
</center>

</body>
</html>