<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

$nis = $_SESSION['user_id'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi a JOIN input_aspirasi i ON a.id_aspirasi = i.id_aspirasi WHERE i.nis = '$nis'"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi a JOIN input_aspirasi i ON a.id_aspirasi = i.id_aspirasi WHERE i.nis = '$nis' AND a.status='Menunggu'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi a JOIN input_aspirasi i ON a.id_aspirasi = i.id_aspirasi WHERE i.nis = '$nis' AND a.status='Selesai'"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../assets/css/style_siswa.css">
</head>
<body>
    <div class="navbar">
        <h2>Sistem Pengaduan Sarana Sekolah</h2>
        <div class="nav-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="aspirasi_add.php">Buat Aspirasi</a>
            <a href="aspirasi_history.php">Riwayat</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="siswa-container">
        <div class="info-box">
            <h3>Selamat Datang, <?= $_SESSION['nama'] ?>!</h3>
            <p>Kelas: <?= $_SESSION['kelas'] ?> | NIS: <?= $_SESSION['user_id'] ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Aspirasi</h3>
                <div class="stat-number"><?= $total ?></div>
            </div>
            <div class="stat-card">
                <h3>Menunggu</h3>
                <div class="stat-number" style="color:#f59e0b;"><?= $menunggu ?></div>
            </div>
            <div class="stat-card">
                <h3>Selesai</h3>
                <div class="stat-number" style="color:#10b981;"><?= $selesai ?></div>
            </div>
        </div>
    </div>
</body>
</html>