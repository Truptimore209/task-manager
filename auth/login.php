<?php
session_start();
include("../config/db.php");

$msg = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' LIMIT 1");

    if(mysqli_num_rows($q)==1){

        $u = mysqli_fetch_assoc($q);

        if(password_verify($pass,$u['password'])){

            $_SESSION['user'] = $u;

            if($u['role']=="manager"){
                header("Location: ../manager/dashboard.php");
            }else{
                header("Location: ../member/dashboard.php");
            }
            exit();

        } else {
            $msg = "Wrong password";
        }

    } else {
        $msg = "User not found";
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
<h2>Login</h2>

<form method="post">

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

<p style="color:red"><?= $msg ?></p>

<a href="register.php">Register</a>

</form>
</div>