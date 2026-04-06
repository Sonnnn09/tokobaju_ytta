<?php
include "../includes/cek_admin.php";
include "../includes/koneksi.php";

// Statistik
$total_produk   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$total_user     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
$total_seller   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM sellers WHERE status='aktif'"))[0];
$total_pesanan  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$seller_pending = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM sellers WHERE status='pending'"))[0];

// Pesanan terbaru
$pesanan = mysqli_query($conn,
    "SELECT o.id, u.username, o.total, o.status, o.created_at
     FROM orders o
     JOIN users u ON o.user_id = u.id
     ORDER BY o.created_at DESC LIMIT 8"
);

// Seller pending
$pending = mysqli_query($conn,
    "SELECT s.*, u.username, u.email
     FROM sellers s
     JOIN users u ON s.user_id = u.id
     WHERE s.status = 'pending'
     ORDER BY s.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Toko Baju</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo"> Admin Panel</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="seller.php">
            Seller
            <?php if ($seller_pending > 0) { ?>
                <span style="background:#e74c3c; color:white; border-radius:50%;
                      padding:1px 7px; font-size:0.75rem;">
                    <?php echo $seller_pending; ?>
                </span>
            <?php } ?>
        </a>
        <a href="produk.php">Produk</a>
        <a href="user.php">User</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="judul-halaman">Dashboard Admin</div>

    <!-- Statistik -->
    <div class="grid-stat">
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_user; ?></div>
            <div class="label">Total User</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_seller; ?></div>
            <div class="label">Seller Aktif</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_produk; ?></div>
            <div class="label">Total Produk</div>
        </div>
        <div class="kartu-stat">
            <div class="angka"><?php echo $total_pesanan; ?></div>
            <div class="label">Total Pesanan</div>
        </div>
    </div>

    <!-- Seller Menunggu Persetujuan -->
    <?php if ($seller_pending > 0) { ?>
    <div class="kotak-tabel" style="margin-bottom:28px;">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            ⏳ Seller Menunggu Persetujuan (<?php echo $seller_pending; ?>)
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama Toko</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($pending)) { ?>
                <tr>
                    <td><strong><?php echo $row['nama_toko']; ?></strong></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['no_hp']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="seller.php?approve=<?php echo $row['id']; ?>"
                           class="btn btn-kecil btn-hijau">✓ Setujui</a>
                        <a href="seller.php?tolak=<?php echo $row['id']; ?>"
                           class="btn btn-kecil btn-merah"
                           onclick="return confirm('Yakin ingin menolak seller ini?')">✗ Tolak</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>

    <!-- Pesanan Terbaru -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            🛒 Pesanan Terbaru
        </div>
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
