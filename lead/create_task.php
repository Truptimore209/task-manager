<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Team Lead") {
    header("Location: ../lead/create_task.php");
    exit();
}

$msg = "";

/* Projects fetch */
$projects = mysqli_query($conn, "SELECT * FROM projects");

/* Team Members fetch */
$members = mysqli_query($conn, "SELECT * FROM users WHERE role='Team Member'");

if (isset($_POST['create_task'])) {
    $project_id = $_POST['project_id'];
    $task_name  = $_POST['task_name'];
    $assigned   = $_POST['assigned_to'];

    $query = "INSERT INTO tasks (project_id, task_name, assigned_to)
              VALUES ('$project_id', '$task_name', '$assigned')";

    if (mysqli_query($conn, $query)) {
        $msg = "Task assigned successfully!";
    } else {
        $msg = "Error creating task!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <h3>Team Lead Panel</h3>
    <a href="../index.php">Dashboard</a>
</div>

<div class="card">
    <h2>Create & Assign Task</h2>

    <form method="post">
        <select name="project_id" required>
            <option value="">Select Project</option>
            <?php while ($p = mysqli_fetch_assoc($projects)) { ?>
                <option value="<?= $p['id']; ?>">
                    <?= $p['project_name']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="text" name="task_name" placeholder="Task Name" required>

        <select name="assigned_to" required>
            <option value="">Assign To</option>
            <?php while ($m = mysqli_fetch_assoc($members)) { ?>
                <option value="<?= $m['id']; ?>">
                    <?= $m['name']; ?>
                </option>
            <?php } ?>
        </select>

        <button name="create_task">Create Task</button>
    </form>

    <p><?= $msg; ?></p>
</div>

</body>
</html>