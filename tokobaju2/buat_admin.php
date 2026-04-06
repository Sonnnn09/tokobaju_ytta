<?php
include "includes/koneksi.php";

$username = "admin";
$email    = "admin@tokobaju.com";
$password = "admin123";
$hash     = password_hash($password, PASSWORD_BCRYPT);

// Hapus admin lama kalau ada
$lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE username = 'admin'"));
if ($lama) {
    mysqli_query($conn, "DELETE FROM admin WHERE user_id = '" . $lama['id'] . "'");
    mysqli_query($conn, "DELETE FROM users WHERE id = '" . $lama['id'] . "'");
}

// Buat user dengan role admin
$sql_user = "INSERT INTO users (username, email, password, role, status)
             VALUES ('$username', '$email', '$hash', 'admin', 'aktif')";

if (mysqli_query($conn, $sql_user)) {
    $user_id = mysqli_insert_id($conn);

    // Buat data di tabel admin
    $sql_admin = "INSERT INTO admin (user_id, nama_lengkap, no_hp)
                  VALUES ('$user_id', 'Administrator', '08123456789')";
    mysqli_query($conn, $sql_admin);

    echo "<h2>✅ Akun Admin Berhasil Dibuat!</h2>";
    echo "<p><strong>Username :</strong> admin</p>";
    echo "<p><strong>Password :</strong> admin123</p>";
    echo "<p><strong>Email    :</strong> admin@tokobaju.com</p>";
    echo "<br>";
    echo "<p style='color:red;'><strong>⚠️ SEGERA HAPUS file buat_admin.php ini dari server!</strong></p>";
    echo "<br>";
    echo "<a href='index.php'>→ Pergi ke halaman Login</a>";
} else {
    echo "<h2>❌ Gagal membuat akun admin</h2>";
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
    echo "<p>Pastikan kamu sudah import database.sql terlebih dahulu.</p>";
}
?>
