<?php
include 'db.php';
$users = $conn->query("SELECT * FROM users ORDER BY name ASC");

// Detect duplicate names
$dup_check = $conn->query("
    SELECT name, COUNT(*) as total 
    FROM users 
    GROUP BY name 
    HAVING total > 1
");
$duplicates = [];
while($d = $dup_check->fetch_assoc()) {
    $duplicates[] = $d['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Accounts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>User Accounts</header>
<div class="container">

<h2>User List</h2>

<?php if(count($duplicates) > 0): ?>
    <div style="background:#ffdddd;border-left:4px solid red;padding:10px;margin-bottom:15px;">
        <b>Duplicate Accounts Detected:</b><br>
        <?php foreach($duplicates as $n): ?>
            🔴 <?= $n ?><br>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<a href="add_user.php"><button>Add User</button></a>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Action</th>
</tr>

<?php while($row = $users->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td>
        <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a> |
        <a onclick="return confirm('Delete this user?')" 
           href="delete_user.php?id=<?= $row['id'] ?>" style="color:red;">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="index.php">← Back to Dashboard</a>

</div>
</body>
</html>
