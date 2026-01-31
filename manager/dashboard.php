<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
   header("Location: ../auth/login.php");
   exit();
}

if($_SESSION['user']['role']!="manager"){
   echo "Access Denied";
   exit();
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Manager Dashboard</h2>

<a href="create_project.php">Create Project</a> |
<a href="assign_task.php">Assign Task</a> |
<a href="all_tasks.php">View Tasks</a> |
<a href="../auth/logout.php">Logout</a>