<?php
include 'db.php';

$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$edit_id = $_GET['edit'] ?? null;

// Handle update
if(isset($_POST['update'])){
    $att_id = $_POST['att_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE attendance SET status='$new_status' WHERE id=$att_id");
    header("Location: view_attendance.php?start=$start&end=$end"); // refresh page
}

// Filter query
$where = "";
if($start && $end){
    $where = "WHERE a.date BETWEEN '$start' AND '$end'";
}

$records = $conn->query("
    SELECT a.id, a.date, u.name, a.status 
    FROM attendance a
    JOIN users u ON a.user_id = u.id
    $where
    ORDER BY a.date DESC, u.name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View/Edit Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>View & Edit Attendance</header>
<div class="container">

<form method="POST">
    Start Date: <input type="date" name="start" value="<?= $start ?>">
    End Date: <input type="date" name="end" value="<?= $end ?>">
    <input type="submit" value="Filter">
</form>

<table>
<tr>
    <th>Date</th>
    <th>Name</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $records->fetch_assoc()): ?>
<tr>
    <td><?= $row['date'] ?></td>
    <td><?= $row['name'] ?></td>
    <td style="color:<?= $row['status']=='Present'?'green':($row['status']=='Absent'?'red':'orange') ?>">
        <?php if($edit_id == $row['id']): ?>
            <form method="POST">
                <input type="hidden" name="att_id" value="<?= $row['id'] ?>">
                <select name="status">
                    <option value="Present" <?= $row['status']=='Present'?'selected':'' ?>>Present</option>
                    <option value="Absent" <?= $row['status']=='Absent'?'selected':'' ?>>Absent</option>
                    <option value="Late" <?= $row['status']=='Late'?'selected':'' ?>>Late</option>
                </select>
                <input type="submit" name="update" value="Update">
            </form>
        <?php else: ?>
            <?= $row['status'] ?>
        <?php endif; ?>
    </td>
    <td>
        <?php if($edit_id != $row['id']): ?>
            <a href="view_attendance.php?edit=<?= $row['id'] ?>&start=<?= $start ?>&end=<?= $end ?>">Edit</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>
<br>
<a href="index.php">← Back to Dashboard</a>
</div>
</body>
</html>
