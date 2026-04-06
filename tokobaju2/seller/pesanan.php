<?php
include "../includes/cek_seller.php";
include "../includes/koneksi.php";

$seller_id = $_SESSION['seller_id'];
$pesan     = "";

// ======= DETAIL PESANAN =======
$detail = null;
$items  = null;

if (isset($_GET['detail'])) {
    $did    = $_GET['detail'];
    $detail = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT o.*, u.username, u.email
         FROM orders o
         JOIN users u ON o.user_id = u.id
         WHERE o.id = '$did'
         AND EXISTS (
             SELECT 1 FROM order_items oi
             WHERE oi.order_id = o.id AND oi.seller_id = '$seller_id'
         )"
    ));

    // Hanya tampilkan item milik seller ini
    if ($detail) {
        $items = mysqli_query($conn,
            "SELECT * FROM order_items
             WHERE order_id = '$did' AND seller_id = '$seller_id'"
        );
    }
}

// Ambil semua pesanan yang mengandung produk seller ini
$pesanan = mysqli_query($conn,
    "SELECT DISTINCT o.id, u.username, o.total, o.status, o.created_at
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN users u ON o.user_id = u.id
     WHERE oi.seller_id = '$seller_id'
     ORDER BY o.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk - Seller</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">🏪 <?php echo $_SESSION['nama_toko']; ?></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Produk Saya</a>
        <a href="pesanan.php">Pesanan Masuk</a>
        <a href="saldo.php">Saldo</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Pesanan Masuk</div>

    <?php if ($pesan != "") { ?>
        <div class="notif-sukses"><?php echo $pesan; ?></div>
    <?php } ?>

    <!-- Detail Pesanan -->
    <?php if ($detail) { ?>
    <div class="kotak-tabel" style="margin-bottom:24px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:12px;">
            Detail Pesanan #<?php echo $detail['id']; ?> — <?php echo $detail['username']; ?>
        </div>

        <p><strong>Alamat Pengiriman:</strong> <?php echo nl2br($detail['alamat']); ?></p>
        <p><strong>Tanggal:</strong>
            <?php echo date('d/m/Y H:i', strtotime($detail['created_at'])); ?>
        </p>
        <p><strong>Status:</strong>
            <span class="status status-<?php echo $detail['status']; ?>">
                <?php echo ucfirst($detail['status']); ?>
            </span>
        </p>

        <table style="margin-top:14px;">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subtotal_seller = 0;
                while ($item = mysqli_fetch_assoc($items)) {
                    $sub = $item['harga'] * $item['qty'];
                    $subtotal_seller += $sub;
                ?>
                <tr>
                    <td><?php echo $item['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>Rp <?php echo number_format($sub, 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="total-belanja" style="margin-top:10px;">
            Total dari Toko Ini:
            Rp <?php echo number_format($subtotal_seller, 0, ',', '.'); ?>
        </div>

        <div style="margin-top:14px; padding:12px; background:#fef9e7;
                    border-radius:6px; font-size:0.88rem; color:#856404;">
            ℹ️ Perubahan status pesanan hanya bisa dilakukan oleh admin.
            Hubungi admin jika ada masalah dengan pesanan ini.
        </div>

        <a href="pesanan.php" class="btn btn-merah"
           style="display:inline-block; margin-top:14px;">
            ← Tutup Detail
        </a>
    </div>
    <?php } ?>

    <!-- Tabel Pesanan -->
    <div class="kotak-tabel">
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
