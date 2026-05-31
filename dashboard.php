<?php
session_start();

if(!isset($_SESSION["authUser"])){

    header("Location:login_users_ui.php");
    exit();
}
$name = $_SESSION["authUser"]["name"];

include "connetionOnDatabase.php";

$sql = "SELECT * FROM news WHERE status='active'";
$result = $connetion->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
</head>
<body>

<center>

    <h1>Hello <?php echo $name ;?> in dashboard</h1>
</center>

    <a href="add_category_ui.php">add category</a>
    <br>
    <a href="show_categories.php">show categories</a>
    <br>
    <a href="add_news_ui.php">add news</a>
    <br>
    <a href="show_news.php">show news</a>
    <br>
    <a href="deleted_news.php">deleted news</a>
    <br>
    <a href="dashboard.php">Back to Home Page</a>
    <br>
    <br>
    <center>

<h2>All News</h2>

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
        <a href="delete_news.php?id=<?php echo $data["id"]; ?>">Delete</a>
    </td>

    <td>
        <a href="edit_news_ui.php?id=<?php echo $data["id"]; ?>">Edit</a>
    </td>
</tr>

<?php } ?>

</table>

</center>
</body>
</html>