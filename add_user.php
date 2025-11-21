<?php
include 'db.php';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $conn->query("INSERT INTO users (name) VALUES ('$name')");
    header("Location: users.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>Add User</header>
<div class="container">

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <input type="submit" name="add" value="Save">
</form>

<br>
<a href="users.php">← Back</a>

</div>
</body>
</html>
