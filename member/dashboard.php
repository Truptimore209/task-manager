<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
   header("Location: ../auth/login.php");
   exit();
}

if($_SESSION['user']['role']!="member"){
   echo "Access Denied";
   exit();
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Member Dashboard</h2>

<a href="my_tasks.php">My Tasks</a> |
<a href="../auth/logout.php">Logout</a>