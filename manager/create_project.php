<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
   header("Location: ../auth/login.php");
   exit();
}

if($_SESSION['user']['role']!="manager"){
   echo "Access denied";
   exit();
}

$msg="";

if(isset($_POST['add'])){

   $title = mysqli_real_escape_string($conn,$_POST['title']);
   $mid   = $_SESSION['user']['id'];

   $sql = "INSERT INTO projects(title,manager_id)
           VALUES('$title',$mid)";

   if(mysqli_query($conn,$sql)){
      $msg="Project Created Successfully!";
   }else{
      $msg="Error : ".mysqli_error($conn);
   }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">

<h3>Create Project</h3>

<form method="post">

<input type="text" name="title" placeholder="Project Title" required>

<button type="submit" name="add">Save</button>

<p style="color:green"><?= $msg ?></p>

</form>

<a href="dashboard.php">Back</a>

</div>