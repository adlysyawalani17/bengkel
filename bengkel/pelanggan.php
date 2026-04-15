<?php
session_start();

if(!isset($_SESSION['email'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Pelanggan</title>
</head>
<body>

<h2>Selamat datang di halaman pelanggan</h2>

<p>Email kamu:
<?php
echo $_SESSION['email'];
?>
</p>

<a href="logout.php">Logout</a>

</body>
</html>