<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $nis = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM siswa WHERE nis = $nis");
    header("Location: siswa_list.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nis DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Siswa</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header"><h2>Admin</h2></div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item active">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar"><h1>Kelola Siswa</h1><a href="../logout.php" class="logout-btn">Logout</a></div>
            <a href="siswa_add.php" class="btn-add">+ Tambah Siswa</a>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr><td colspan="4" style="text-align:center;">Belum ada data siswa</td></tr>
                        <?php endif; ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['nis'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['kelas'] ?></td>
                            <td>
                                <a href="siswa_edit.php?id=<?= $row['nis'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['nis'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus siswa ini?')">Hapus</a>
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