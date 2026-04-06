<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

$user_id = $_SESSION['user_id'];

// Detail pesanan
$detail_pesanan = null;
$detail_item    = null;

if (isset($_GET['detail'])) {
    $did = $_GET['detail'];
    $detail_pesanan = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM orders WHERE id = '$did' AND user_id = '$user_id'"
    ));

    if ($detail_pesanan) {
        $detail_item = mysqli_query($conn,
            "SELECT * FROM order_items WHERE order_id = '$did'"
        );
    }
}

// Ambil semua pesanan user ini
$pesanan = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo"> Toko Baju</div>
    <div>
        <a href="dashboard.php">Katalog</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="pesanan_saya.php">Pesanan Saya</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">📋 Pesanan Saya</div>

    <?php if (isset($_GET['sukses'])) { ?>
        <div class="notif-sukses">
            🎉 Pesanan berhasil dibuat! Kami akan segera memproses pesanan kamu.
        </div>
    <?php } ?>

    <!-- Detail Pesanan -->
    <?php if ($detail_pesanan) { ?>
    <div class="kotak-tabel" style="margin-bottom:24px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:12px;">
            Detail Pesanan #<?php echo $detail_pesanan['id']; ?>
        </div>

        <p>
            <strong>Status:</strong>
            <span class="status status-<?php echo $detail_pesanan['status']; ?>">
                <?php echo ucfirst($detail_pesanan['status']); ?>
            </span>
        </p>
        <p><strong>Alamat:</strong> <?php echo nl2br($detail_pesanan['alamat']); ?></p>
        <p>
            <strong>Tanggal:</strong>
            <?php echo date('d/m/Y H:i', strtotime($detail_pesanan['created_at'])); ?>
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
                <?php while ($item = mysqli_fetch_assoc($detail_item)) { ?>
                <tr>
                    <td><?php echo $item['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="total-belanja" style="margin-top:12px;">
            Total: Rp <?php echo number_format($detail_pesanan['total'], 0, ',', '.'); ?>
        </div>

        <a href="pesanan_saya.php" class="btn btn-merah"
           style="display:inline-block; margin-top:14px;">
            ← Tutup Detail
        </a>
    </div>
    <?php } ?>

    <!-- Tabel Semua Pesanan -->
    <div class="kotak-tabel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($pesanan)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="status status-<?php echo $row['status']; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="pesanan_saya.php?detail=<?php echo $row['id']; ?>"
                           class="btn btn-kecil btn-hijau">Lihat</a>
                    </td>
                </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($pesanan) == 0) { ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:#999;">
                        Kamu belum pernah memesan. <a href="dashboard.php">Belanja sekarang!</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
