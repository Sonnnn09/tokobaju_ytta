<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

// Hitung total item keranjang
$total_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total_keranjang += $item['qty'];
    }
}

// Pencarian
$cari  = isset($_GET['cari']) ? $_GET['cari'] : "";
$where = "WHERE p.stok > 0 AND p.status = 'aktif' AND s.status = 'aktif'";
if ($cari != "") {
    $where .= " AND p.nama LIKE '%$cari%'";
}

// Paginasi
$per_halaman  = 8;
$halaman      = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
$mulai        = ($halaman - 1) * $per_halaman;

$total_produk = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM products p
     JOIN sellers s ON p.seller_id = s.id $where"))[0];
$total_hal = ceil($total_produk / $per_halaman);

// Ambil produk beserta nama toko seller
$produk = mysqli_query($conn,
    "SELECT p.*, s.nama_toko
     FROM products p
     JOIN sellers s ON p.seller_id = s.id
     $where
     ORDER BY p.id DESC
     LIMIT $per_halaman OFFSET $mulai"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog - Toko Baju</title>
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
    <div class="judul-halaman">
        Halo, <?php echo $_SESSION['username']; ?>! Mau beli apa hari ini? 👋
    </div>

    <!-- Form Cari -->
    <form method="GET" action="dashboard.php" class="form-cari">
        <input type="text" name="cari" placeholder="Cari produk..."
               value="<?php echo $cari; ?>">
        <button type="submit" class="btn btn-merah" style="width:auto; padding:10px 20px;">
            Cari
        </button>
        <?php if ($cari != "") { ?>
            <a href="dashboard.php" class="btn btn-abu" style="padding:10px 16px;">
                Hapus Filter
            </a>
        <?php } ?>
    </form>

    <!-- Grid Produk -->
    <?php if (mysqli_num_rows($produk) > 0) { ?>
    <div class="grid-produk">
        <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
        <div class="kartu-produk">
            <img src="../uploads/<?php echo $p['gambar']; ?>"
                 alt="<?php echo $p['nama']; ?>"
                 onerror="this.src='../uploads/default.jpg'">
            <div class="isi">
                <h3><?php echo $p['nama']; ?></h3>
                <div style="font-size:0.78rem; color:#888; margin-bottom:4px;">
                    🏪 <?php echo $p['nama_toko']; ?>
                </div>
                <div class="harga">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></div>
                <div class="stok">Stok: <?php echo $p['stok']; ?> pcs</div>
                <div class="aksi">
                    <a href="tambah_keranjang.php?id=<?php echo $p['id']; ?>"
                       class="btn btn-kecil btn-merah">🛒 Beli</a>
                    <a href="detail.php?id=<?php echo $p['id']; ?>"
                       class="btn btn-kecil btn-abu">Detail</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Paginasi -->
    <?php if ($total_hal > 1) { ?>
    <div class="paginasi">
        <?php for ($i = 1; $i <= $total_hal; $i++) { ?>
            <a href="?hal=<?php echo $i; ?>&cari=<?php echo urlencode($cari); ?>"
               class="<?php if ($i == $halaman) echo 'aktif'; ?>">
                <?php echo $i; ?>
            </a>
        <?php } ?>
    </div>
    <?php } ?>

    <?php } else { ?>
    <div class="notif-info">
        Tidak ada produk yang ditemukan.
        <?php if ($cari != "") { ?>
            <a href="dashboard.php">Lihat semua produk</a>
        <?php } ?>
    </div>
    <?php } ?>

</div>

</body>
</html>
