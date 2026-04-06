<?php
include "../includes/cek_seller.php";
include "../includes/koneksi.php";

$seller_id = $_SESSION['seller_id'];

// Ambil saldo
$saldo_data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT saldo, nama_bank, no_rekening, nama_pemilik
     FROM sellers WHERE id = '$seller_id'"
));

// Riwayat transaksi saldo
$transaksi = mysqli_query($conn,
    "SELECT * FROM transaksi_saldo
     WHERE seller_id = '$seller_id'
     ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Saldo - Seller</title>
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
    <div class="judul-halaman">💰 Saldo Toko</div>

    <!-- Info Saldo & Rekening -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:28px;">
        <div class="kartu-stat" style="justify-content:center; flex-direction:column;
                                       text-align:center; padding:28px;">
            <div style="font-size:0.9rem; color:#888; margin-bottom:8px;">Saldo Tersedia</div>
            <div style="font-size:2rem; font-weight:bold; color:#27ae60;">
                Rp <?php echo number_format($saldo_data['saldo'], 0, ',', '.'); ?>
            </div>
            <div style="font-size:0.8rem; color:#999; margin-top:8px;">
                Saldo bertambah otomatis saat pesanan berstatus "Selesai"
            </div>
        </div>

        <div class="kotak-form" style="max-width:100%;">
            <div class="judul-halaman" style="font-size:1rem; margin-bottom:12px;">
                🏦 Info Rekening
            </div>
            <p><strong>Bank:</strong>
                <?php echo $saldo_data['nama_bank'] ?: '-'; ?>
            </p>
            <p style="margin-top:8px;"><strong>No. Rekening:</strong>
                <?php echo $saldo_data['no_rekening'] ?: '-'; ?>
            </p>
            <p style="margin-top:8px;"><strong>Atas Nama:</strong>
                <?php echo $saldo_data['nama_pemilik'] ?: '-'; ?>
            </p>
            <div style="margin-top:14px; padding:10px; background:#ebf5fb;
                        border-radius:6px; font-size:0.83rem; color:#1a5276;">
                ℹ️ Untuk pencairan saldo, hubungi admin marketplace.
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="kotak-tabel">
        <div class="judul-halaman" style="font-size:1rem; margin-bottom:14px;">
            📋 Riwayat Transaksi Saldo
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($transaksi)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['keterangan']; ?></td>
                    <td>
                        <?php if ($row['jenis'] == 'masuk') { ?>
                            <span class="status status-selesai">+ Masuk</span>
                        <?php } else { ?>
                            <span class="status status-dibatalkan">- Keluar</span>
                        <?php } ?>
                    </td>
                    <td style="font-weight:bold;
                        color:<?php echo $row['jenis'] == 'masuk' ? '#27ae60' : '#e74c3c'; ?>">
                        <?php echo $row['jenis'] == 'masuk' ? '+' : '-'; ?>
                        Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($transaksi) == 0) { ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:#999;">
                        Belum ada transaksi saldo.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
