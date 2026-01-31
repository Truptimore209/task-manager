<?php
session_start();
include "../config/db.php";
if($_SESSION['role']!='lead') header("Location:../auth/login.php");
?>

<html>
<head><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">

<h2>Assign Task</h2>

<form method="post">
<input type="number" name="project_id" placeholder="Project ID" required>
<input type="text" name="task" placeholder="Task Name" required>
<input type="number" name="member" placeholder="Member ID" required>
<button name="assign">Assign</button>
</form>

<?php
if(isset($_POST['assign'])){
  mysqli_query($conn,
  "INSERT INTO tasks(project_id,task_name,assigned_to,status)
   VALUES('$_POST[project_id]','$_POST[task]','$_POST[member]','Pending')");
  echo "Task Assigned";
}
?>

<a href="../auth/logout.php">Logout</a>
</div>
</body>
</html>