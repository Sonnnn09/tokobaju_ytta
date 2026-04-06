<?php
include "../includes/cek_login.php";
include "../includes/koneksi.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil produk beserta nama toko seller
$hasil  = mysqli_query($conn,
    "SELECT p.*, s.nama_toko
     FROM products p
     JOIN sellers s ON p.seller_id = s.id
     WHERE p.id = '$id'
     AND p.stok > 0
     AND p.status = 'aktif'
     AND s.status = 'aktif'"
);
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    header("Location: dashboard.php");
    exit();
}

// Inisialisasi keranjang
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array();
}

$key = "p" . $id;

if (isset($_SESSION['keranjang'][$key])) {
    $qty_baru = $_SESSION['keranjang'][$key]['qty'] + 1;
    if ($qty_baru <= $produk['stok']) {
        $_SESSION['keranjang'][$key]['qty'] = $qty_baru;
    }
} else {
    $_SESSION['keranjang'][$key] = array(
        'id'        => $produk['id'],
        'nama'      => $produk['nama'],
        'harga'     => $produk['harga'],
        'gambar'    => $produk['gambar'],
        'stok'      => $produk['stok'],
        'nama_toko' => $produk['nama_toko'],
        'qty'       => 1
    );
}

header("Location: keranjang.php");
exit();
?>
