<?php
include("../config/db.php");

$projects=mysqli_query($conn,"SELECT * FROM projects");
$members=mysqli_query($conn,"SELECT * FROM users WHERE role='member'");

if(isset($_POST['save'])){
 mysqli_query($conn,"INSERT INTO tasks(project_id,title,description,assigned_to)
 VALUES($_POST[project],'$_POST[title]','$_POST[desc]',$_POST[member])");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
<h3>Assign Task</h3>

<form method="post">

<select name="project">
<?php while($p=mysqli_fetch_assoc($projects)){ ?>
<option value="<?= $p['id'] ?>"><?= $p['title'] ?></option>
<?php } ?>
</select>

<input name="title">
<textarea name="desc"></textarea>

<select name="member">
<?php while($m=mysqli_fetch_assoc($members)){ ?>
<option value="<?= $m['id'] ?>"><?= $m['name'] ?></option>
<?php } ?>
</select>

<button name="save">Assign</button>

</form>
</div>