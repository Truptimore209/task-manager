<?php
include("../config/db.php");

$q=mysqli_query($conn,"
SELECT t.*,u.name FROM tasks t
JOIN users u ON t.assigned_to=u.id");
?>

<link rel="stylesheet" href="../assets/style.css">

<table>
<tr><th>Task</th><th>User</th><th>Status</th></tr>

<?php while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php } ?>

</table>