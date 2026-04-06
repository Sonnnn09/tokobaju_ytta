<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil produk beserta info toko seller
$hasil  = mysqli_query($conn,
    "SELECT p.*, s.nama_toko, s.no_hp as hp_toko, s.alamat_toko
     FROM products p
     JOIN sellers s ON p.seller_id = s.id
     WHERE p.id = '$id'
     AND p.status = 'aktif'
     AND s.status = 'aktif'"
);
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    header("Location: dashboard.php");
    exit();
}

// Hitung total item keranjang
$total_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total_keranjang += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $produk['nama']; ?> - Toko Baju</title>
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
    <a href="dashboard.php" style="color:#e74c3c; font-weight:bold;">
        ← Kembali ke Katalog
    </a>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:28px;
                margin-top:22px; align-items:start;">

        <!-- Gambar Produk -->
        <div>
            <img src="../uploads/<?php echo $produk['gambar']; ?>"
                 alt="<?php echo $produk['nama']; ?>"
                 style="width:100%; border-radius:10px;
                        box-shadow:0 4px 15px rgba(0,0,0,0.1);">
        </div>

        <!-- Info Produk -->
        <div>
            <div class="kotak-form" style="max-width:100%; margin-bottom:16px;">
                <h1 style="font-size:1.4rem; color:#2c3e50; margin-bottom:10px;">
                    <?php echo $produk['nama']; ?>
                </h1>

                <div style="font-size:1.7rem; font-weight:bold;
                            color:#e74c3c; margin-bottom:10px;">
                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                </div>

                <div style="color:#999; margin-bottom:16px;">
                    Stok: <strong><?php echo $produk['stok']; ?> pcs</strong>
                </div>

                <div style="color:#555; line-height:1.7; margin-bottom:22px;">
                    <?php
                    if ($produk['deskripsi'] != "") {
                        echo nl2br($produk['deskripsi']);
                    } else {
                        echo "Tidak ada deskripsi.";
                    }
                    ?>
                </div>

                <?php if ($produk['stok'] > 0) { ?>
                    <a href="tambah_keranjang.php?id=<?php echo $produk['id']; ?>"
                       class="btn btn-merah"
                       style="display:inline-block; width:auto; padding:12px 28px;">
                        🛒 Tambah ke Keranjang
                    </a>
                <?php } else { ?>
                    <div class="notif-error">Stok produk ini sedang habis.</div>
                <?php } ?>
            </div>

            <!-- Info Toko Seller -->
            <div class="kotak-form" style="max-width:100%; background:#f8f9fa;">
                <div style="font-weight:bold; color:#2c3e50; margin-bottom:10px;">
                    🏪 Informasi Toko
                </div>
                <p><strong>Nama Toko:</strong> <?php echo $produk['nama_toko']; ?></p>
                <?php if ($produk['alamat_toko'] != "") { ?>
                <p style="margin-top:6px;">
                    <strong>Alamat:</strong> <?php echo $produk['alamat_toko']; ?>
                </p>
                <?php } ?>
                <?php if ($produk['hp_toko'] != "") { ?>
                <p style="margin-top:6px;">
                    <strong>No HP:</strong> <?php echo $produk['hp_toko']; ?>
                </p>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
