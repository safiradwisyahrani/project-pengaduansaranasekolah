<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$totalAspirasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi"))['total'];
$totalSiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi WHERE status='Menunggu'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aspirasi WHERE status='Selesai'"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Admin</h2>
                <p>Welcome, <?= $_SESSION['username'] ?></p>
            </div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item active">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar">
                <h1>Dashboard</h1>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Aspirasi</h3>
                    <div class="stat-number"><?= $totalAspirasi ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Siswa</h3>
                    <div class="stat-number"><?= $totalSiswa ?></div>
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
    </div>
</body>
</html>