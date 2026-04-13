<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$nis = $_GET['id'];
$result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE nis = $nis"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $password = $_POST['password'];
    
    $query = "UPDATE siswa SET nama='$nama', kelas='$kelas', password='$password' WHERE nis=$nis";
    if (mysqli_query($conn, $query)) {
        header("Location: siswa_list.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header"><h2>Admin Panel</h2></div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item active">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar"><h1>Edit Siswa</h1><a href="../logout.php" class="logout-btn">Logout</a></div>
            <div class="form-card">
                <form method="POST">
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" value="<?= $result['nis'] ?>" disabled style="background:#f3f4f6;">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= $result['nama'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas" required>
                            <option value="XII DKV" <?= $result['kelas'] == 'XII DKV' ? 'selected' : '' ?>>XII DKV</option>
                            <option value="XI PPLG" <?= $result['kelas'] == 'XI PPLG' ? 'selected' : '' ?>>XI PPLG</option>
                            <option value="XII PPLG" <?= $result['kelas'] == 'XII PPLG' ? 'selected' : '' ?>>XII PPLG</option>
                            <option value="XII BR 2" <?= $result['kelas'] == 'XII BR 2' ? 'selected' : '' ?>>XII BR 2</option>
                            <option value="XI MPLB 2" <?= $result['kelas'] == 'XI MPLB 2' ? 'selected' : '' ?>>XI MPLB 2</option>
                            <option value="X MPLB 1" <?= $result['kelas'] == 'X MPLLB 1' ? 'selected' : '' ?>>X MPLB 1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" value="<?= $result['password'] ?>" required>
                    </div>
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="siswa_list.php" style="margin-left:10px;">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>