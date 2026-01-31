<?php
include("../config/db.php");

$id=$_GET['id'];

if(isset($_POST['up'])){
 mysqli_query($conn,"UPDATE tasks SET status='$_POST[status]' WHERE id=$id");
 header("Location: my_tasks.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">

<form method="post">
<select name="status">
<option>Pending</option>
<option>In Progress</option>
<option>Completed</option>
</select>

<button name="up">Update</button>
</form>

</div>