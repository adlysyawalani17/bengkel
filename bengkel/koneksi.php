<?php
$conn = mysqli_connect("localhost", "root", "", "bengkel");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>