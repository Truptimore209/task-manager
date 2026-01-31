<?php
session_start();

/* 🔒 Login check */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/* ✅ DB include */
include "../config/db.php";

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Tasks</title>

<!-- ✅ Correct CSS path -->
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="navbar">
    <h2>My Tasks</h2>
    <div>
        <a href="../index.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="card">

<a class="btn" href="add_task.php">+ Add Task</a>

<table>
<tr>
<th>Title</th>
<th>Description</th>
<th>Status</th>
<th>Due Date</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= $row['title']; ?></td>
<td><?= $row['description']; ?></td>
<td><?= $row['status']; ?></td>
<td><?= $row['due_date']; ?></td>
<td>
    <a href="edit_task.php?id=<?= $row['id']; ?>">Edit</a> |
    <a href="delete_task.php?id=<?= $row['id']; ?>"
       onclick="return confirm('Delete task?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>