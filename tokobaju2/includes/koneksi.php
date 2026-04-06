<?php
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // Isi dengan password saat install MySQL
$db   = "db_tokobaju2";
$port = 3307; // Pastikan port sesuai dengan MySQL Workbench kamu

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>