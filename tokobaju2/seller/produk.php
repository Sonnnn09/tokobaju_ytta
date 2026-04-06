<?php
include "../includes/cek_seller.php";
include "../includes/koneksi.php";

$seller_id = $_SESSION['seller_id'];
$pesan     = "";

// ======= HAPUS PRODUK =======
if (isset($_GET['hapus'])) {
    $id   = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT gambar FROM products WHERE id = '$id' AND seller_id = '$seller_id'"
    ));

    if ($data) {
        if ($data['gambar'] != "default.jpg" && file_exists("../uploads/" . $data['gambar'])) {
            unlink("../uploads/" . $data['gambar']);
        }
        mysqli_query($conn, "DELETE FROM products WHERE id = '$id' AND seller_id = '$seller_id'");
        $pesan = "sukses|Produk berhasil dihapus.";
    }
}

// ======= TAMBAH PRODUK =======
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar    = "default.jpg";

    if ($_FILES['gambar']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['gambar']['name'];
        $tempat    = "../uploads/" . $nama_file;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tempat)) {
            $gambar = $nama_file;
        } else {
            $pesan = "error|Gagal upload gambar!";
        }
    }

    if ($pesan == "") {
        $sql = "INSERT INTO products (seller_id, nama, harga, stok, deskripsi, gambar, status)
                VALUES ('$seller_id', '$nama', '$harga', '$stok', '$deskripsi', '$gambar', 'aktif')";
        if (mysqli_query($conn, $sql)) {
            $pesan = "sukses|Produk berhasil ditambahkan!";
        } else {
            $pesan = "error|Gagal menambahkan produk.";
        }
    }
}

// Ambil produk milik seller ini
$produk = mysqli_query($conn,
    "SELECT * FROM products WHERE seller_id = '$seller_id' ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Saya - Seller</title>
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
    <div class="judul-halaman">Produk Saya</div>

    <?php
    if ($pesan != "") {
        $bagian = explode("|", $pesan);
        $kelas  = $bagian[0] == "sukses" ? "notif-sukses" : "notif-error";
        echo '<div class="' . $kelas . '">' . $bagian[1] . '</div>';
    }
    ?>

    <!-- Form Tambah Produk -->
    <div class="kotak-form" style="margin-bottom:28px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:16px;">
            ➕ Tambah Produk Baru
        </div>
        <form method="POST" action="produk.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="tambah">

            <label>Nama Produk</label>
            <input type="text" name="nama" placeholder="Nama produk" required>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" placeholder="50000" min="0" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="10" min="0" required>
                </div>
            </div>

            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Deskripsi produk..."></textarea>

            <label>Gambar Produk</label>
            <input type="file" name="gambar" accept="image/*"
                   onchange="previewGambar(this)"><br><br>
            <img id="preview-img" src="" alt=""
                 style="display:none; width:100px; height:100px;
                        object-fit:cover; border-radius:6px; margin-bottom:12px;">

            <button type="submit" class="btn btn-hijau">Simpan Produk</button>
        </form>
    </div>

    <!-- Tabel Produk -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            📦 Daftar Produk Saya
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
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
                    <td>Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $p['stok']; ?> pcs</td>
                    <td>
                        <span class="status <?php echo $p['status'] == 'aktif' ? 'status-selesai' : 'status-dibatalkan'; ?>">
                            <?php echo ucfirst($p['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit_produk.php?id=<?php echo $p['id']; ?>"
                           class="btn btn-kecil btn-kuning">Edit</a>
                        <button onclick="konfirmasiHapus('produk.php?hapus=<?php echo $p['id']; ?>')"
                                class="btn btn-kecil btn-merah">Hapus</button>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($produk) == 0) { ?>
                <tr>
                    <td colspan="7" style="text-align:center; color:#999;">
                        Belum ada produk. Tambahkan produk pertama kamu!
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
