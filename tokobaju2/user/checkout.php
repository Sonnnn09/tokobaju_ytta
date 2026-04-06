<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    header("Location: keranjang.php");
    exit();
}

$keranjang   = $_SESSION['keranjang'];
$grand_total = 0;
foreach ($keranjang as $item) {
    $grand_total += $item['harga'] * $item['qty'];
}

$error = "";

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alamat  = trim($_POST['alamat']);
    $user_id = $_SESSION['user_id'];

    if ($alamat == "") {
        $error = "Alamat pengiriman tidak boleh kosong!";
    } else {
        // Simpan ke tabel orders
        $sql_order = "INSERT INTO orders (user_id, total, alamat, status)
                      VALUES ('$user_id', '$grand_total', '$alamat', 'pending')";

        if (mysqli_query($conn, $sql_order)) {
            $order_id = mysqli_insert_id($conn);
            $berhasil = true;

            foreach ($keranjang as $item) {
                $pid   = $item['id'];
                $nama  = $item['nama'];
                $harga = $item['harga'];
                $qty   = $item['qty'];

                // Ambil seller_id dari produk
                $p_data    = mysqli_fetch_assoc(mysqli_query($conn,
                    "SELECT seller_id FROM products WHERE id = '$pid'"
                ));
                $seller_id = $p_data['seller_id'];

                // Simpan ke order_items (dengan seller_id)
                $sql_item = "INSERT INTO order_items
                             (order_id, product_id, seller_id, nama_produk, harga, qty)
                             VALUES ('$order_id', '$pid', '$seller_id', '$nama', '$harga', '$qty')";
                mysqli_query($conn, $sql_item);

                // Kurangi stok produk
                mysqli_query($conn,
                    "UPDATE products SET stok = stok - '$qty' WHERE id = '$pid'"
                );
            }

            // Kosongkan keranjang
            $_SESSION['keranjang'] = array();
            header("Location: pesanan_saya.php?sukses=1");
            exit();

        } else {
            $error = "Gagal membuat pesanan, silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">👗 Toko Baju</div>
    <div>
        <a href="dashboard.php">Katalog</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="pesanan_saya.php">Pesanan Saya</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">✅ Checkout</div>

    <?php if ($error != "") { ?>
        <div class="notif-error"><?php echo $error; ?></div>
    <?php } ?>

    <div style="display:grid; grid-template-columns:1fr 360px; gap:22px; align-items:start;">

        <!-- Form Alamat -->
        <div class="kotak-form" style="max-width:100%;">
            <div class="judul-halaman" style="font-size:1rem; margin-bottom:16px;">
                📦 Data Pengiriman
            </div>
            <form method="POST" action="checkout.php">
                <label>Nama Pembeli</label>
                <input type="text" value="<?php echo $_SESSION['username']; ?>"
                       readonly style="background:#f5f5f5;">

                <label>Alamat Pengiriman Lengkap *</label>
                <textarea name="alamat" rows="4"
                          placeholder="Jl. Contoh No. 1, Kota, Provinsi..."
                          required><?php echo isset($_POST['alamat']) ? $_POST['alamat'] : ''; ?></textarea>

                <button type="submit" class="btn btn-hijau" style="width:100%;">
                    🛒 Buat Pesanan
                </button>
                <a href="keranjang.php" class="btn btn-merah"
                   style="display:block; text-align:center; margin-top:10px;">
                    ← Kembali ke Keranjang
                </a>
            </form>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="kotak-tabel">
            <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
                🧾 Ringkasan
            </div>

            <?php foreach ($keranjang as $item) { ?>
            <div style="display:flex; gap:10px; align-items:center;
                        margin-bottom:12px; padding-bottom:12px;
                        border-bottom:1px solid #f0f0f0;">
                <img src="../uploads/<?php echo $item['gambar']; ?>"
                     style="width:50px; height:50px; object-fit:cover; border-radius:6px;">
                <div style="flex:1;">
                    <div style="font-size:0.9rem; font-weight:bold;">
                        <?php echo $item['nama']; ?>
                    </div>
                    <div style="font-size:0.78rem; color:#888;">
                        🏪 <?php echo $item['nama_toko']; ?>
                    </div>
                    <div style="font-size:0.8rem; color:#999;">
                        <?php echo $item['qty']; ?> ×
                        Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                    </div>
                </div>
                <div style="font-weight:bold; color:#e74c3c; font-size:0.9rem;">
                    Rp <?php echo number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?>
                </div>
            </div>
            <?php } ?>

            <div style="font-size:1.15rem; font-weight:bold; text-align:right;
                        color:#2c3e50; margin-top:10px;">
                Total:
                <span style="color:#e74c3c;">
                    Rp <?php echo number_format($grand_total, 0, ',', '.'); ?>
                </span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
