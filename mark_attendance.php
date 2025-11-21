<?php
include 'db.php';
$today = date('Y-m-d');

if(isset($_POST['submit'])){
    foreach($_POST['status'] as $user_id => $status){
        $check = $conn->query("SELECT * FROM attendance WHERE user_id=$user_id AND date='$today'");
        if($check->num_rows > 0){
            $conn->query("UPDATE attendance SET status='$status' WHERE user_id=$user_id AND date='$today'");
        } else {
            $conn->query("INSERT INTO attendance (user_id, date, status) VALUES ($user_id, '$today', '$status')");
        }
    }
    $msg = "<p class='success'>Attendance marked for $today!</p>";
}

$users = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>Mark Attendance</header>
<div class="container">
<?php if(isset($msg)) echo $msg; ?>
<form method="POST">
<table>
<tr>
    <th>Name</th>
    <th>Status</th>
</tr>
<?php while($row = $users->fetch_assoc()): ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td>
        <select name="status[<?= $row['id'] ?>]">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
        </select>
    </td>
</tr>
<?php endwhile; ?>
</table><br>
<input type="submit" name="submit" value="Submit Attendance">
</form>
<br>
<a href="index.php">← Back to Dashboard</a>
</div>
</body>
</html>
