<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$aspirasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi = $id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];
    
    $update = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi=$id";
    if (mysqli_query($conn, $update)) {
        header("Location: aspirasi_list.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Aspirasi</title>
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header"><h2>Admin</h2></div>
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="aspirasi_list.php" class="menu-item active">Kelola Aspirasi</a>
                <a href="kategori_list.php" class="menu-item">Kelola Kategori</a>
                <a href="siswa_list.php" class="menu-item">Kelola Siswa</a>
                <a href="../logout.php" class="menu-item">Logout</a>
            </div>
        </div>
        <div class="main-content">
            <div class="top-bar"><h1>Edit Aspirasi</h1><a href="../logout.php" class="logout-btn">Logout</a></div>
            <div class="form-card">
                <form method="POST">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="Menunggu" <?= $aspirasi['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $aspirasi['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= $aspirasi['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Feedback</label>
                        <textarea name="feedback" rows="5" required><?= $aspirasi['feedback'] ?></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="aspirasi_list.php" style="margin-left:10px;">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>