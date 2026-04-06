<?php
session_start();
include "includes/koneksi.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error  = "";
$sukses = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirm  = $_POST['konfirm_password'];
    $role     = $_POST['role']; // 'user' atau 'seller'

    // Data seller (hanya dipakai kalau role = seller)
    $nama_toko    = trim($_POST['nama_toko'] ?? '');
    $alamat_toko  = trim($_POST['alamat_toko'] ?? '');
    $no_hp        = trim($_POST['no_hp'] ?? '');
    $no_rekening  = trim($_POST['no_rekening'] ?? '');
    $nama_bank    = trim($_POST['nama_bank'] ?? '');
    $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');

    // ======= VALIDASI UMUM =======
    if ($username == "" || $email == "" || $password == "") {
        $error = "Semua kolom wajib diisi!";

    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";

    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";

    } elseif ($password != $konfirm) {
        $error = "Konfirmasi password tidak cocok!";

    } elseif ($role == 'seller' && $nama_toko == "") {
        $error = "Nama toko tidak boleh kosong!";

    } else {
        // Cek username sudah ada
        $cek_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        // Cek email sudah ada
        $cek_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

        if (mysqli_num_rows($cek_user) > 0) {
            $error = "Username sudah dipakai, coba yang lain!";

        } elseif (mysqli_num_rows($cek_email) > 0) {
            $error = "Email sudah terdaftar!";

        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);

            // Simpan ke tabel users
            $sql_user = "INSERT INTO users (username, email, password, role, status)
                         VALUES ('$username', '$email', '$hash', '$role', 'aktif')";

            if (mysqli_query($conn, $sql_user)) {
                $user_id = mysqli_insert_id($conn);

                // Kalau daftar sebagai seller, simpan juga ke tabel sellers
                if ($role == 'seller') {
                    $sql_seller = "INSERT INTO sellers
                                   (user_id, nama_toko, alamat_toko, no_hp, no_rekening, nama_bank, nama_pemilik, status)
                                   VALUES ('$user_id', '$nama_toko', '$alamat_toko', '$no_hp',
                                           '$no_rekening', '$nama_bank', '$nama_pemilik', 'pending')";
                    mysqli_query($conn, $sql_seller);

                    $sukses = "Pendaftaran seller berhasil! Akun kamu sedang menunggu persetujuan admin.";
                } else {
                    $sukses = "Registrasi berhasil! Silakan login.";
                }
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Toko Baju</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .auth-box { width: 420px; }
        .bagian-seller {
            display: none;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .bagian-seller label { color: #555; }
        .bagian-seller input {
            background: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 9px 12px;
            width: 100%;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        .bagian-seller .judul-bagian {
            font-weight: bold;
            font-size: 0.9rem;
            color: #2c3e50;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #ddd;
        }
        .pilihan-role {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }
        .pilihan-role label {
            flex: 1;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            font-size: 0.9rem;
            color: #555;
        }
        .pilihan-role input[type="radio"] { display: none; }
        .pilihan-role input[type="radio"]:checked + label {
            border-color: #e74c3c;
            color: #e74c3c;
            font-weight: bold;
            background: #fdecea;
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2>👗 Daftar Akun</h2>

        <?php if ($error != "") { ?>
            <div class="notif-error"><?php echo $error; ?></div>
        <?php } ?>

        <?php if ($sukses != "") { ?>
            <div class="notif-sukses">
                <?php echo $sukses; ?>
                <br><a href="index.php">Klik di sini untuk login</a>
            </div>
        <?php } ?>

        <form method="POST" action="register.php">

            <!-- Pilih Role -->
            <div style="font-size:0.85rem; font-weight:bold; color:#555; margin-bottom:8px;">
                Daftar sebagai:
            </div>
            <div class="pilihan-role">
                <div>
                    <input type="radio" name="role" id="role_user" value="user"
                           <?php echo (!isset($_POST['role']) || $_POST['role'] == 'user') ? 'checked' : ''; ?>
                           onchange="toggleSeller()">
                    <label for="role_user">🛍️ Pembeli</label>
                </div>
                <div>
                    <input type="radio" name="role" id="role_seller" value="seller"
                           <?php echo (isset($_POST['role']) && $_POST['role'] == 'seller') ? 'checked' : ''; ?>
                           onchange="toggleSeller()">
                    <label for="role_seller">🏪 Seller</label>
                </div>
            </div>

            <!-- Data Akun -->
            <input type="text" name="username" placeholder="Username (min. 3 karakter)"
                   value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required>
            <input type="email" name="email" placeholder="Email"
                   value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
            <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
            <input type="password" name="konfirm_password" placeholder="Konfirmasi Password" required>

            <!-- Data Toko (hanya muncul kalau pilih seller) -->
            <div class="bagian-seller" id="bagian-seller"
                 style="<?php echo (isset($_POST['role']) && $_POST['role'] == 'seller') ? 'display:block;' : ''; ?>">
                <div class="judul-bagian">🏪 Data Toko Kamu</div>

                <label>Nama Toko *</label>
                <input type="text" name="nama_toko" placeholder="Nama toko kamu"
                       value="<?php echo isset($_POST['nama_toko']) ? $_POST['nama_toko'] : ''; ?>">

                <label>Alamat Toko</label>
                <input type="text" name="alamat_toko" placeholder="Alamat lengkap toko"
                       value="<?php echo isset($_POST['alamat_toko']) ? $_POST['alamat_toko'] : ''; ?>">

                <label>Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                       value="<?php echo isset($_POST['no_hp']) ? $_POST['no_hp'] : ''; ?>">

                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik" placeholder="Nama lengkap pemilik"
                       value="<?php echo isset($_POST['nama_pemilik']) ? $_POST['nama_pemilik'] : ''; ?>">

                <label>Nama Bank</label>
                <input type="text" name="nama_bank" placeholder="Contoh: BCA, BRI, Mandiri"
                       value="<?php echo isset($_POST['nama_bank']) ? $_POST['nama_bank'] : ''; ?>">

                <label>Nomor Rekening</label>
                <input type="text" name="no_rekening" placeholder="Nomor rekening bank"
                       value="<?php echo isset($_POST['no_rekening']) ? $_POST['no_rekening'] : ''; ?>">

                <div style="font-size:0.8rem; color:#e74c3c; margin-top:4px;">
                    ⚠️ Akun seller perlu disetujui admin sebelum bisa berjualan.
                </div>
            </div>

            <button type="submit" class="btn btn-merah">Daftar</button>
        </form>

        <div class="link">
            Sudah punya akun? <a href="index.php">Login di sini</a>
        </div>
    </div>
</div>

<script>
function toggleSeller() {
    var pilih   = document.getElementById('role_seller').checked;
    var bagian  = document.getElementById('bagian-seller');
    bagian.style.display = pilih ? 'block' : 'none';
}
</script>

</body>
</html>
