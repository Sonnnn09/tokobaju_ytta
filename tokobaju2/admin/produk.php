<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// ======= NONAKTIFKAN PRODUK =======
if (isset($_GET['nonaktif'])) {
    $id = $_GET['nonaktif'];
    mysqli_query($conn, "UPDATE products SET status = 'nonaktif' WHERE id = '$id'");
    $pesan = "sukses|Produk dinonaktifkan.";
}

// ======= AKTIFKAN PRODUK =======
if (isset($_GET['aktifkan'])) {
    $id = $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE products SET status = 'aktif' WHERE id = '$id'");
    $pesan = "sukses|Produk diaktifkan.";
}

// Ambil semua produk beserta nama toko seller-nya
$produk = mysqli_query($conn,
    "SELECT p.*, s.nama_toko
     FROM products p
     JOIN sellers s ON p.seller_id = s.id
     ORDER BY p.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua Produk - Admin</title>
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
    <div class="judul-halaman">Semua Produk</div>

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
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Nama Toko</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td>
                        <img src="../uploads/<?php echo $p['gambar']; ?>"
                             alt="<?php echo $p['nama']; ?>">
                    </td>
                    <td><?php echo $p['nama']; ?></td>
                    <td><?php echo $p['nama_toko']; ?></td>
                    <td>Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $p['stok']; ?> pcs</td>
                    <td>
                        <span class="status <?php echo $p['status'] == 'aktif' ? 'status-selesai' : 'status-dibatalkan'; ?>">
                            <?php echo ucfirst($p['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($p['status'] == 'aktif') { ?>
                            <a href="produk.php?nonaktif=<?php echo $p['id']; ?>"
                               class="btn btn-kecil btn-merah"
                               onclick="return confirm('Nonaktifkan produk ini?')">Nonaktifkan</a>
                        <?php } else { ?>
                            <a href="produk.php?aktifkan=<?php echo $p['id']; ?>"
                               class="btn btn-kecil btn-hijau">Aktifkan</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($produk) == 0) { ?>
                <tr>
                    <td colspan="8" style="text-align:center; color:#999;">Belum ada produk.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
