<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// update status pesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    if (mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = '$order_id'")) {
        // Kalau status selesai, tambahkan saldo ke seller
        if ($status == 'selesai') {
            $items = mysqli_query($conn,
                "SELECT * FROM order_items WHERE order_id = '$order_id'"
            );
            while ($item = mysqli_fetch_assoc($items)) {
                $subtotal  = $item['harga'] * $item['qty'];
                $seller_id = $item['seller_id'];

                // Tambah saldo seller
                mysqli_query($conn,
                    "UPDATE sellers SET saldo = saldo + '$subtotal' WHERE id = '$seller_id'"
                );
                // Catat transaksi saldo
                mysqli_query($conn,
                    "INSERT INTO transaksi_saldo (seller_id, order_id, jumlah, jenis, keterangan)
                     VALUES ('$seller_id', '$order_id', '$subtotal', 'masuk',
                             'Pembayaran pesanan #$order_id')"
                );
            }
        }
        $pesan = "sukses|Status pesanan berhasil diperbarui!";
    }
}

// detail pesanan
$detail = null;
$items  = null;
if (isset($_GET['detail'])) {
    $did    = $_GET['detail'];
    $detail = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT o.*, u.username, u.email
         FROM orders o
         JOIN users u ON o.user_id = u.id
         WHERE o.id = '$did'"
    ));
    $items = mysqli_query($conn,
        "SELECT oi.*, s.nama_toko
         FROM order_items oi
         JOIN sellers s ON oi.seller_id = s.id
         WHERE oi.order_id = '$did'"
    );
}

// Ambil semua pesanan
$pesanan = mysqli_query($conn,
    "SELECT o.*, u.username
     FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua Pesanan - Admin</title>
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
    <div class="judul-halaman">Semua Pesanan</div>

    <?php
    if ($pesan != "") {
        $bagian = explode("|", $pesan);
        $kelas  = $bagian[0] == "sukses" ? "notif-sukses" : "notif-error";
        echo '<div class="' . $kelas . '">' . $bagian[1] . '</div>';
    }
    ?>

    <!-- Detail Pesanan -->
    <?php if ($detail) { ?>
    <div class="kotak-tabel" style="margin-bottom:24px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:12px;">
            Detail Pesanan #<?php echo $detail['id']; ?> — <?php echo $detail['username']; ?>
        </div>
        <p><strong>Alamat:</strong> <?php echo nl2br($detail['alamat']); ?></p>
        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($detail['created_at'])); ?></p>
        <p><strong>Status:</strong>
            <span class="status status-<?php echo $detail['status']; ?>">
                <?php echo ucfirst($detail['status']); ?>
            </span>
        </p>

        <table style="margin-top:14px;">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Nama Toko</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($items)) { ?>
                <tr>
                    <td><?php echo $item['nama_produk']; ?></td>
                    <td><?php echo $item['nama_toko']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="total-belanja" style="margin-top:10px;">
            Total: Rp <?php echo number_format($detail['total'], 0, ',', '.'); ?>
        </div>

        <!-- Update Status -->
        <form method="POST" action="pesanan.php?detail=<?php echo $detail['id']; ?>"
              style="margin-top:16px; display:flex; gap:12px; align-items:center;">
            <input type="hidden" name="order_id" value="<?php echo $detail['id']; ?>">
            <select name="status" style="padding:9px 12px; border:1px solid #ccc;
                    border-radius:6px; font-size:0.9rem;">
                <?php foreach (['pending','dikirim','selesai','dibatalkan'] as $s) { ?>
                <option value="<?php echo $s; ?>"
                    <?php if ($detail['status'] == $s) echo 'selected'; ?>>
                    <?php echo ucfirst($s); ?>
                </option>
                <?php } ?>
            </select>
            <button type="submit" class="btn btn-hijau">Update Status</button>
            <a href="pesanan.php" class="btn btn-merah">Tutup</a>
        </form>
        <small style="color:#e74c3c;">
            ⚠️ Jika status diubah ke "Selesai", saldo seller akan otomatis bertambah.
        </small>
    </div>
    <?php } ?>

    <!-- Tabel Semua Pesanan -->
    <div class="kotak-tabel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Total</th>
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
                    <td colspan="6" style="text-align:center; color:#999;">Belum ada pesanan.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
