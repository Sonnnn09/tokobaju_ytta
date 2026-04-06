<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

// ======= HAPUS ITEM DARI KERANJANG =======
if (isset($_GET['hapus'])) {
    $key = "p" . $_GET['hapus'];
    unset($_SESSION['keranjang'][$key]);
    header("Location: keranjang.php");
    exit();
}

// ======= UPDATE QTY =======
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $key => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['keranjang'][$key]);
        } else {
            $stok = $_SESSION['keranjang'][$key]['stok'];
            if ($qty > $stok) $qty = $stok;
            $_SESSION['keranjang'][$key]['qty'] = $qty;
        }
    }
    header("Location: keranjang.php");
    exit();
}

$keranjang   = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : array();
$grand_total = 0;

foreach ($keranjang as $item) {
    $grand_total += $item['harga'] * $item['qty'];
}

// Hitung total item di navbar
$total_keranjang = 0;
foreach ($keranjang as $item) {
    $total_keranjang += $item['qty'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">👗 Toko Baju</div>
    <div>
        <a href="dashboard.php">Katalog</a>
        <a href="keranjang.php">
            🛒 Keranjang
            <?php if ($total_keranjang > 0) { ?>
                <span style="background:#e74c3c; color:white; border-radius:50%;
                      padding:1px 6px; font-size:0.75rem;">
                    <?php echo $total_keranjang; ?>
                </span>
            <?php } ?>
        </a>
        <a href="pesanan_saya.php">Pesanan Saya</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">🛒 Keranjang Belanja</div>

    <?php if (count($keranjang) == 0) { ?>
        <div class="notif-info">
            Keranjang kamu kosong. <a href="dashboard.php">Belanja sekarang</a>
        </div>
    <?php } else { ?>

    <div class="kotak-tabel">
        <form method="POST" action="keranjang.php">
            <input type="hidden" name="update_qty" value="1">

            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang as $key => $item) { ?>
                    <tr class="baris-keranjang" data-harga="<?php echo $item['harga']; ?>">
                        <td>
                            <img src="../uploads/<?php echo $item['gambar']; ?>"
                                 style="width:55px; height:55px; object-fit:cover; border-radius:6px;">
                        </td>
                        <td><?php echo $item['nama']; ?></td>
                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <input type="number"
                                   name="qty[<?php echo $key; ?>]"
                                   value="<?php echo $item['qty']; ?>"
                                   min="1"
                                   max="<?php echo $item['stok']; ?>"
                                   class="input-qty"
                                   onchange="hitungTotal()">
                        </td>
                        <td class="subtotal">
                            Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <a href="keranjang.php?hapus=<?php echo $item['id']; ?>"
                               class="btn btn-kecil btn-merah"
                               onclick="return confirm('Hapus produk ini dari keranjang?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="total-belanja">
                Total:
                <span id="grand-total">
                    Rp <?php echo number_format($grand_total, 0, ',', '.'); ?>
                </span>
            </div>

            <div style="display:flex; gap:12px; margin-top:18px;">
                <button type="submit" class="btn btn-abu" style="width:auto; padding:10px 20px;">
                    Update Keranjang
                </button>
                <a href="dashboard.php" class="btn btn-merah" style="width:auto; padding:10px 20px;">
                    ← Lanjut Belanja
                </a>
                <a href="checkout.php" class="btn btn-hijau" style="width:auto; padding:10px 20px;">
                    Checkout →
                </a>
            </div>
        </form>
    </div>

    <?php } ?>
</div>

<script src="../js/script.js"></script>
</body>
</html>
