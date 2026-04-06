<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// nonaktifkan user
if (isset($_GET['nonaktif'])) {
    $id = $_GET['nonaktif'];
    mysqli_query($conn, "UPDATE users SET status = 'nonaktif' WHERE id = '$id' AND role = 'user'");
    $pesan = "sukses|User berhasil dinonaktifkan.";
}

// aktifkan user
if (isset($_GET['aktifkan'])) {
    $id = $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE users SET status = 'aktif' WHERE id = '$id' AND role = 'user'");
    $pesan = "sukses|User berhasil diaktifkan.";
}

// Ambil semua user biasa
$users = mysqli_query($conn,
    "SELECT u.*, 
            (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS total_pesanan
     FROM users u
     WHERE u.role = 'user'
     ORDER BY u.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">👗 Admin Panel</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="seller.php">Seller</a>
        <a href="produk.php">Produk</a>
        <a href="user.php">User</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Manajemen User</div>

    <?php
    if ($pesan != "") {
        $bagian = explode("|", $pesan);
        $kelas  = $bagian[0] == "sukses" ? "notif-sukses" : "notif-error";
        echo '<div class="' . $kelas . '">' . $bagian[1] . '</div>';
    }
    ?>

    <div class="kotak-tabel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Total Pesanan</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['total_pesanan']; ?> pesanan</td>
                    <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <span class="status <?php echo $row['status'] == 'aktif' ? 'status-selesai' : 'status-dibatalkan'; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'aktif') { ?>
                            <a href="user.php?nonaktif=<?php echo $row['id']; ?>"
                               class="btn btn-kecil btn-merah"
                               onclick="return confirm('Nonaktifkan user ini?')">Nonaktifkan</a>
                        <?php } else { ?>
                            <a href="user.php?aktifkan=<?php echo $row['id']; ?>"
                               class="btn btn-kecil btn-hijau">Aktifkan</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($users) == 0) { ?>
                <tr>
                    <td colspan="7" style="text-align:center; color:#999;">Belum ada user.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
