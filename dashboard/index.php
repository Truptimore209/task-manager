<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

$manager_id = $_SESSION['user_id'];

/* TOTAL */
$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks")
)['total'];

/* PENDING */
$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE status='pending'")
)['total'];

/* COMPLETED */
$completed = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE status='completed'")
)['total'];

/* TASK PER MEMBER */
$memberData = mysqli_query(
    $conn,
    "SELECT u.name, COUNT(t.id) as total
     FROM users u
     LEFT JOIN tasks t ON u.id = t.user_id
     WHERE u.role='member'
     GROUP BY u.id"
);

$members = [];
$counts = [];

while ($row = mysqli_fetch_assoc($memberData)) {
    $members[] = $row['name'];
    $counts[]  = $row['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manager Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="navbar">
    <h2>Dashboard - Manager</h2>
    <a href="../logout.php">Logout</a>
</div>

<div class="cards">

<div class="stat-box">Total Tasks<br><b><?= $total ?></b></div>
<div class="stat-box">Pending<br><b><?= $pending ?></b></div>
<div class="stat-box">Completed<br><b><?= $completed ?></b></div>

</div>

<div class="card">
<h3>Tasks per Member</h3>
<canvas id="taskChart"></canvas>
</div>

<script>
new Chart(document.getElementById('taskChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($members) ?>,
        datasets: [{
            label: 'Tasks',
            data: <?= json_encode($counts) ?>
        }]
    }
});
</script>

</body>
</html>