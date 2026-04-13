<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = $_POST['ket_kategori'];
    $query = "UPDATE kategori SET ket_kategori='$kategori' WHERE id_kategori=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: kategori_list.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header"><h2>Admin</h2></div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item active">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar"><h1>Edit Kategori</h1><a href="../logout.php" class="logout-btn">Logout</a></div>
            <div class="form-card">
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="ket_kategori" value="<?= $result['ket_kategori'] ?>" required>
                    </div>
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="kategori_list.php" style="margin-left:10px;">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>