<?php
include 'config/database.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: siswa/dashboard.php");
    }
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if ($role == 'admin') {
        $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $admin['id_admin'];
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = $admin['username'];
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Username atau password admin salah!";
        }
    } else {
        $query = "SELECT * FROM siswa WHERE nis = '$username' AND password = '$password'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $siswa = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $siswa['nis'];
            $_SESSION['role'] = 'siswa';
            $_SESSION['nama'] = $siswa['nama'];
            $_SESSION['kelas'] = $siswa['kelas'];
            header("Location: siswa/dashboard.php");
            exit();
        } else {
            $error = "NIS atau password siswa salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pengaduan & Saran Sekolah</title>
    <link rel="stylesheet" href="assets/css/style_login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <!-- LOGO SEKOLAH -->
            <img src="assets/images/LOGOKUBA.png" alt="Logo Sekolah" class="logo">
            <h1>Sistem Pengaduan Sarana Sekolah</h1>
            <p>SMK Kesuma Bangsa 2</p>
        </div>
        <div class="login-body">
            <?php if($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Login Sebagai</label>
                    <select name="role" required>
                        <option value="siswa">Siswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Username / NIS</label>
                    <input type="text" name="username" placeholder="Masukkan NIS (siswa) atau Username (admin)" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
            <div class="register-link">
                <a href="register_siswa.php">Belum punya akun? Daftar disini</a>
            </div>
        </div>
    </div>
</body>
</html>