<?php
include 'db.php';

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $conn->query("UPDATE users SET name='$name' WHERE id=$id");
    header("Location: users.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>Edit User</header>
<div class="container">

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $user['name'] ?>" required><br><br>

    <input type="submit" name="update" value="Update">
</form>

<br>
<a href="users.php">← Back</a>

</div>
</body>
</html>
