<?php
include "../includes/cek_seller.php";
include "../includes/koneksi.php";

$seller_id = $_SESSION['seller_id'];
$nama_toko = $_SESSION['nama_toko'];

// Statistik seller
$total_produk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products WHERE seller_id = '$seller_id'"))[0];
$total_pesanan = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(DISTINCT order_id) FROM order_items WHERE seller_id = '$seller_id'"))[0];
$saldo         = mysqli_fetch_row(mysqli_query($conn, "SELECT saldo FROM sellers WHERE id = '$seller_id'"))[0];

// Pesanan terbaru milik seller ini
$pesanan = mysqli_query($conn,
    "SELECT DISTINCT o.id, u.username, o.total, o.status, o.created_at
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN users u ON o.user_id = u.id
     WHERE oi.seller_id = '$seller_id'
     ORDER BY o.created_at DESC
     LIMIT 8"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Seller - <?php echo $nama_toko; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">🏪 <?php echo $nama_toko; ?></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Produk Saya</a>
        <a href="pesanan.php">Pesanan Masuk</a>
        <a href="saldo.php">Saldo</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Dashboard Toko: <?php echo $nama_toko; ?></div>

    <!-- Statistik -->
    <div class="grid-stat">
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_produk; ?></div>
            <div class="label">Produk Saya</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_pesanan; ?></div>
            <div class="label">Total Pesanan</div>
        </div>
        <div class="kartu-stat">
            <div class="angka" style="font-size:1.1rem;">
                Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
            </div>
            <div class="label">Saldo Toko</div>
        </div>
    </div>

    <!-- Pesanan Terbaru -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            🛒 Pesanan Terbaru
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pembeli</th>
                    <th>Total Pesanan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($pesanan)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="status status-<?php echo $row['status']; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="pesanan.php?detail=<?php echo $row['id']; ?>"
                           class="btn btn-kecil btn-hijau">Detail</a>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($pesanan) == 0) { ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#999;">
                        Belum ada pesanan masuk.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
