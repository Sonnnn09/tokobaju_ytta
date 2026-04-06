<?php
session_start();
include "includes/koneksi.php";

// Kalau sudah login redirect sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['role'] == 'seller') {
        header("Location: seller/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil data user
    $sql    = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    $user   = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        // Cek status akun
        if ($user['status'] == 'nonaktif') {
            $error = "Akun kamu dinonaktifkan. Hubungi admin.";

        } else {
            // Simpan data session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Kalau seller, cek statusnya
            if ($user['role'] == 'seller') {
                $seller = mysqli_fetch_assoc(mysqli_query($conn,
                    "SELECT * FROM sellers WHERE user_id = '" . $user['id'] . "'"
                ));
                $_SESSION['seller_id']     = $seller['id'];
                $_SESSION['seller_status'] = $seller['status'];
                $_SESSION['nama_toko']     = $seller['nama_toko'];

                if ($seller['status'] == 'pending') {
                    $error = "Akun seller kamu masih menunggu persetujuan admin.";
                    session_destroy();
                } elseif ($seller['status'] == 'ditolak') {
                    $error = "Pendaftaran seller kamu ditolak. Hubungi admin untuk info lebih lanjut.";
                    session_destroy();
                } else {
                    header("Location: seller/dashboard.php");
                    exit();
                }

            } elseif ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
                exit();

            } else {
                header("Location: user/dashboard.php");
                exit();
            }
        }

    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Baju</title>
    <link rel="stylesheet" href="/tokobaju2/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box">
        <h2> Login Toko Baju</h2>

        <?php if ($error != "") { ?>
            <div class="notif-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST" action="index.php">
            <input type="text" name="username" placeholder="Username" required
                   value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn btn-merah">Masuk</button>
        </form>

        <div class="link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>
