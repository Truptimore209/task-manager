<?php
session_start();
include "../config/db.php";

if($_SESSION['role'] != 'lead'){
  header("Location: ../auth/login.php");
}
?>

<h2>Assign Task</h2>

<form method="post">
  Task Name:
  <input type="text" name="task_name"><br><br>

  Assign To (User ID):
  <input type="number" name="assigned_to"><br><br>

  <button name="assign">Assign</button>
</form>

<?php
if(isset($_POST['assign'])){
  $task = $_POST['task_name'];
  $assign = $_POST['assigned_to'];

  mysqli_query($conn,
    "INSERT INTO tasks(task_name,assigned_to,status)
     VALUES('$task','$assign','Pending')");

  echo "Task Assigned";
}
?>