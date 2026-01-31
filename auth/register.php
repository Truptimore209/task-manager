<?php
include("../config/db.php");

if(isset($_POST['reg'])){
 $name=$_POST['name'];
 $email=$_POST['email'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $role=$_POST['role'];

 mysqli_query($conn,"INSERT INTO users(name,email,password,role)
 VALUES('$name','$email','$pass','$role')");

 header("Location: login.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
<h2>Register</h2>
<form method="post">
<input name="name">
<input name="email">
<input name="password" type="password">

<select name="role">
<option value="manager">Manager</option>
<option value="member">Member</option>
</select>

<button name="reg">Register</button>
</form>
</div>