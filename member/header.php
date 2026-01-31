<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Team Member") {
    header("Location: ../auth/login.php");
    exit();
}
?>
<link rel="stylesheet" href="../assets/css/style.css">