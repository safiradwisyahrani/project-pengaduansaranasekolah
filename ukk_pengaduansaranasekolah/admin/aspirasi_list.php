<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = $id");
    header("Location: aspirasi_list.php");
    exit();
}

$query = "SELECT a.*, k.ket_kategori, i.lokasi, i.ket, s.nama, s.kelas 
          FROM aspirasi a 
          JOIN kategori k ON a.id_kategori = k.id_kategori 
          JOIN input_aspirasi i ON a.id_aspirasi = i.id_aspirasi 
          JOIN siswa s ON i.nis = s.nis 
          ORDER BY a.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Aspirasi</title>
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
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item active">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar">
                <h1>Kelola Aspirasi</h1>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Siswa</th><th>Kelas</th><th>Kategori</th>
                            <th>Lokasi</th><th>Keterangan</th><th>Status</th><th>Feedback</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr><td colspan="9" style="text-align:center;">Belum ada data</td></tr>
                        <?php endif; ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id_aspirasi'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['kelas'] ?></td>
                            <td><?= $row['ket_kategori'] ?></td>
                            <td><?= $row['lokasi'] ?></td>
                            <td><?= substr($row['ket'], 0, 30) ?>...</td>
                            <td class="status-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></td>
                            <td><?= substr($row['feedback'], 0, 30) ?: '-' ?>...</td>
                            <td>
                                <a href="aspirasi_edit.php?id=<?= $row['id_aspirasi'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['id_aspirasi'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>