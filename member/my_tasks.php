<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
   header("Location: ../auth/login.php");
   exit();
}

$uid = $_SESSION['user']['id'];

$q = mysqli_query($conn,"SELECT * FROM tasks WHERE assigned_to=$uid");
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>My Tasks</h2>

<table>
<tr>
<th>Task</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= $r['status'] ?></td>
<td>
<a href="update_status.php?id=<?= $r['id'] ?>">Update</a>
</td>
</tr>
<?php } ?>
</table>