<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'member') {
    header("Location: ../auth/login.php");
    exit();
}

require_once _DIR_ . "/../config/db.php";

$msg = "";

if (isset($_POST['add_task'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO tasks 
            (user_id, title, description, status, due_date)
            VALUES 
            ('$user_id','$title','$description','$status','$due_date')";

    if (mysqli_query($conn, $sql)) {
        header("Location: my_tasks.php");
        exit();
    } else {
        $msg = "❌ Task not added!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Task</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
<h2>Add Task</h2>
<a href="my_tasks.php">My Tasks</a>
<a href="../logout.php">Logout</a>
</div>

<div class="card">

<p style="color:red"><?= $msg ?></p>

<form method="POST">

<input type="text" name="title" placeholder="Title" required>

<textarea name="description"></textarea>

<select name="status">
    <option value="Pending">Pending</option>
    <option value="Completed">Completed</option>
</select>

<input type="date" name="due_date" required>

<button class="btn" name="add_task">Save Task</button>

</form>

</div>
</body>
</html>