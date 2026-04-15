<?php
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

$cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){

    echo "Email sudah terdaftar!";

}else{

    mysqli_query($conn,
    "INSERT INTO user (email,password,role)
     VALUES ('$email','$password','$role')");

    echo "Register berhasil!";
    echo "<br><a href='login.php'>Login sekarang</a>";
}
?>