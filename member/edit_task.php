<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'member') {
    header("Location: ../auth/login.php");
    exit();
}

require_once _DIR_ . "/../config/db.php";

$id = $_GET['id'] ?? '';
$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM tasks WHERE id='$id' AND user_id='$user_id'"
);

$task = mysqli_fetch_assoc($query);

if (!$task) {
    die("Task not found!");
}

$msg = "";

if (isset($_POST['update_task'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $sql = "UPDATE tasks SET 
            title='$title',
            description='$description',
            status='$status',
            due_date='$due_date'
            WHERE id='$id' AND user_id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: my_tasks.php");
        exit();
    } else {
        $msg = "❌ Update failed!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
<h2>Edit Task</h2>
<a href="my_tasks.php">My Tasks</a>
<a href="../logout.php">Logout</a>
</div>

<div class="card">

<p style="color:red"><?= $msg ?></p>

<form method="POST">

<input type="text" name="title" value="<?= $task['title']; ?>" required>

<textarea name="description"><?= $task['description']; ?></textarea>

<select name="status">
<option value="Pending" <?= $task['status']=="Pending"?"selected":"" ?>>Pending</option>
<option value="Completed" <?= $task['status']=="Completed"?"selected":"" ?>>Completed</option>
</select>

<input type="date" name="due_date" value="<?= $task['due_date']; ?>" required>

<button class="btn" name="update_task">Update Task</button>

</form>

</div>
</body>
</html>