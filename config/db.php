<?php

$conn = mysqli_connect("localhost","root","","task_manager");

if(!$conn){
    die("DB Error : " . mysqli_connect_error());
}
?>