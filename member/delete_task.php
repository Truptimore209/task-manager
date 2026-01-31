<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'member') {
    header("Location: ../auth/login.php");
    exit();
}

require_once _DIR_ . "/../config/db.php";

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM tasks WHERE id='$id' AND user_id='$user_id'";
mysqli_query($conn, $sql);

header("Location: my_tasks.php");
exit();