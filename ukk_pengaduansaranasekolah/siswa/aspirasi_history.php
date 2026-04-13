<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

$nis = $_SESSION['user_id'];
$query = "SELECT a.*, k.ket_kategori, i.lokasi, i.ket 
          FROM aspirasi a 
          JOIN kategori k ON a.id_kategori = k.id_kategori 
          JOIN input_aspirasi i ON a.id_aspirasi = i.id_aspirasi 
          WHERE i.nis = '$nis'
          ORDER BY a.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Aspirasi</title>
    <link rel="stylesheet" href="../assets/css/style_siswa.css">
</head>
<body>
    <div class="navbar">
        <h2>Sistem Pengaduan Sarana Sekolah</h2>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="aspirasi_add.php">Buat Aspirasi</a>
            <a href="aspirasi_history.php" class="active">Riwayat</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="siswa-container">
        <div class="card">
            <h3>Riwayat Aspirasi Anda</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Belum ada aspirasi</td>
                        </tr>
                        <?php endif; ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id_aspirasi'] ?></td>
                            <td><?= $row['ket_kategori'] ?></td>
                            <td><?= $row['lokasi'] ?></td>
                            <td><?= substr($row['ket'], 0, 50) ?>...</td>
                            <td class="status-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></td>
                            <td><?= $row['feedback'] ? $row['feedback'] : '-' ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>