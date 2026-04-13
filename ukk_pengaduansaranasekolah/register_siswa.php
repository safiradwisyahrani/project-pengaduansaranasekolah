<?php
include 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $password = $_POST['password'];
    
    $check = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($check) > 0) {
        $error = "NIS sudah terdaftar!";
    } else {
        $query = "INSERT INTO siswa (nis, nama, kelas, password) VALUES ('$nis', '$nama', '$kelas', '$password')";
        if (mysqli_query($conn, $query)) {
            $success = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Pendaftaran gagal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Siswa</title>
    <link rel="stylesheet" href="assets/css/style_login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="assets/images/LOGOKUBA.png" alt="Logo Sekolah" class="logo">
            <h1>Registrasi Siswa</h1>
            <p>SMK Kesuma Bangsa 2</p>
        </div>
        <div class="login-body">
            <?php if($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="number" name="nis" placeholder="Masukkan NIS" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas" required>
                        <option value="XII DKV">XII DKV</option>
                        <option value="XI PPLG">XI PPLG</option>
                        <option value="XII PPLG">XII PPLG</option>
                        <option value="XII BR 2">XII BR 2</option>
                        <option value="XI MPLB 2">XI MPLB 2</option>
                        <option value="X MPLB 1">X MPLB 1</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">Daftar</button>
            </form>
            <div class="register-link">
                <a href="login.php">Sudah punya akun? Login disini</a>
            </div>
        </div>
    </div>
</body>
</html>