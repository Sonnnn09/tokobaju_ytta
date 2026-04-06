<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

$pesan = "";

// ======= APPROVE SELLER =======
if (isset($_GET['approve'])) {
    $id  = $_GET['approve'];
    $sql = "UPDATE sellers SET status = 'aktif' WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        $pesan = "sukses|Seller berhasil disetujui!";
    }
}

// ======= TOLAK SELLER =======
if (isset($_GET['tolak'])) {
    $id  = $_GET['tolak'];
    $sql = "UPDATE sellers SET status = 'ditolak' WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        $pesan = "sukses|Seller berhasil ditolak.";
    }
}

// ======= NONAKTIFKAN SELLER =======
if (isset($_GET['nonaktif'])) {
    $id  = $_GET['nonaktif'];
    mysqli_query($conn, "UPDATE sellers SET status = 'nonaktif' WHERE id = '$id'");
    mysqli_query($conn, "UPDATE users SET status = 'nonaktif' WHERE id = (SELECT user_id FROM sellers WHERE id = '$id')");
    $pesan = "sukses|Seller dinonaktifkan.";
}

// ======= AKTIFKAN SELLER =======
if (isset($_GET['aktifkan'])) {
    $id  = $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE sellers SET status = 'aktif' WHERE id = '$id'");
    mysqli_query($conn, "UPDATE users SET status = 'aktif' WHERE id = (SELECT user_id FROM sellers WHERE id = '$id')");
    $pesan = "sukses|Seller berhasil diaktifkan kembali.";
}

// ======= FILTER =======
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where  = "";
if ($filter == 'pending')   $where = "WHERE s.status = 'pending'";
if ($filter == 'aktif')     $where = "WHERE s.status = 'aktif'";
if ($filter == 'ditolak')   $where = "WHERE s.status = 'ditolak'";
if ($filter == 'nonaktif')  $where = "WHERE s.status = 'nonaktif'";

// Ambil semua seller
$sellers = mysqli_query($conn,
    "SELECT s.*, u.username, u.email
     FROM sellers s
     JOIN users u ON s.user_id = u.id
     $where
     ORDER BY s.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Seller - Admin</title>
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
    <div class="judul-halaman">Manajemen Seller</div>

    <?php
    if ($pesan != "") {
        $bagian = explode("|", $pesan);
        $kelas  = $bagian[0] == "sukses" ? "notif-sukses" : "notif-error";
        echo '<div class="' . $kelas . '">' . $bagian[1] . '</div>';
    }
    ?>

    <!-- Filter -->
    <div style="margin-bottom:18px; display:flex; gap:10px; flex-wrap:wrap;">
        <a href="seller.php?filter=semua"
           class="btn btn-kecil <?php echo $filter=='semua' ? 'btn-merah' : 'btn-abu'; ?>">
            Semua
        </a>
        <a href="seller.php?filter=pending"
           class="btn btn-kecil <?php echo $filter=='pending' ? 'btn-merah' : 'btn-abu'; ?>">
            ⏳ Pending
        </a>
        <a href="seller.php?filter=aktif"
           class="btn btn-kecil <?php echo $filter=='aktif' ? 'btn-merah' : 'btn-abu'; ?>">
            ✅ Aktif
        </a>
        <a href="seller.php?filter=ditolak"
           class="btn btn-kecil <?php echo $filter=='ditolak' ? 'btn-merah' : 'btn-abu'; ?>">
            ❌ Ditolak
        </a>
        <a href="seller.php?filter=nonaktif"
           class="btn btn-kecil <?php echo $filter=='nonaktif' ? 'btn-merah' : 'btn-abu'; ?>">
            🚫 Nonaktif
        </a>
    </div>

    <div class="kotak-tabel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Toko</th>
                    <th>Username</th>
                    <th>No HP</th>
                    <th>Bank / Rekening</th>
                    <th>Saldo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($sellers)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <strong><?php echo $row['nama_toko']; ?></strong><br>
                        <small style="color:#999;"><?php echo $row['alamat_toko']; ?></small>
                    </td>
                    <td>
                        <?php echo $row['username']; ?><br>
                        <small style="color:#999;"><?php echo $row['email']; ?></small>
                    </td>
                    <td><?php echo $row['no_hp']; ?></td>
                    <td>
                        <?php echo $row['nama_bank']; ?><br>
                        <small><?php echo $row['no_rekening']; ?></small><br>
                        <small style="color:#999;">a/n <?php echo $row['nama_pemilik']; ?></small>
                    </td>
                    <td>Rp <?php echo number_format($row['saldo'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="status
                            <?php
                            if ($row['status'] == 'aktif')    echo 'status-selesai';
                            if ($row['status'] == 'pending')  echo 'status-pending';
                            if ($row['status'] == 'ditolak')  echo 'status-dibatalkan';
                            if ($row['status'] == 'nonaktif') echo 'status-dibatalkan';
                            ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'pending') { ?>
                            <a href="seller.php?approve=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>"
                               class="btn btn-kecil btn-hijau">✓ Setujui</a>
                            <a href="seller.php?tolak=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>"
                               class="btn btn-kecil btn-merah"
                               onclick="return confirm('Tolak seller ini?')">✗ Tolak</a>

                        <?php } elseif ($row['status'] == 'aktif') { ?>
                            <a href="seller.php?nonaktif=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>"
                               class="btn btn-kecil btn-merah"
                               onclick="return confirm('Nonaktifkan seller ini?')">Nonaktifkan</a>

                        <?php } elseif ($row['status'] == 'nonaktif' || $row['status'] == 'ditolak') { ?>
                            <a href="seller.php?aktifkan=<?php echo $row['id']; ?>&filter=<?php echo $filter; ?>"
                               class="btn btn-kecil btn-hijau">Aktifkan</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($sellers) == 0) { ?>
                <tr>
                    <td colspan="8" style="text-align:center; color:#999;">Tidak ada data seller.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
