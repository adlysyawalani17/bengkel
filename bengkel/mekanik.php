<?php
session_start();

if(!isset($_SESSION['email'])){
    header("location:login.php");
}

if($_SESSION['role'] != "mekanik"){
    echo "Akses ditolak!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Mekanik</title>
</head>
<body>

<h2>Selamat datang di halaman mekanik 🔧</h2>

<p>Email:
<?php echo $_SESSION['email']; ?>
</p>

<a href="logout.php">Logout</a>

</body>
</html>