<?php
session_start();

if(!isset($_SESSION['email'])){
    header("location:login.php");
}
?>

<h2>Login berhasil!</h2>

<a href="logout.php">Logout</a>