<?php

include "connetionOnDatabase.php";

$sql = "SELECT * FROM news WHERE status='active'";

$result = $connetion->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show News</title>
</head>
<body>

<center>

<h1>All News</h1>

<table border="1">

<tr>

<th>ID</th>
<th>Title</th>
<th>Details</th>
<th>Image</th>
<th>Category ID</th>
<th>User ID</th>
<th>Delete</th>
<th>Edit</th>
</tr>

<?php while($data = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $data["id"]; ?></td>

<td><?php echo $data["title"]; ?></td>

<td><?php echo $data["details"]; ?></td>

<td>

<img src="images/<?php echo $data["image"]; ?>" width="100">

</td>

<td><?php echo $data["category_id"]; ?></td>

<td><?php echo $data["user_id"]; ?></td>

<td>

<a href="delete_news.php?id=<?php echo $data["id"]; ?>">

Delete

</a>

</td>
<td>

<a href="edit_news_ui.php?id=<?php echo $data["id"]; ?>">

Edit

</a>

</td>

</tr>

<?php } ?>

</table>
<br>
<br>
<a href="dashboard.php">Back to Home Page</a>
</center>

</body>
</html>