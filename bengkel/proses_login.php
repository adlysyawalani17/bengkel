<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query($conn,
"SELECT * FROM user
WHERE email='$email'
AND password='$password'");

$cek = mysqli_num_rows($data);

if($cek > 0){

    $user = mysqli_fetch_assoc($data);

    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    if($user['role'] == "pelanggan"){

        header("location:pelanggan.php");

    } elseif($user['role'] == "mekanik"){

        header("location:mekanik.php");

    } elseif($user['role'] == "admin"){

        header("location:admin.php");

    }

}else{

    echo "Login gagal! Silakan register dulu.";

}
?>