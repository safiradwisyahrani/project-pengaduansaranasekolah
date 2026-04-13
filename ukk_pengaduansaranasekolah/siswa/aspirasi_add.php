<?php
include '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit();
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];
    $feedback = '';
    $status = 'Menunggu';
    
    $query1 = "INSERT INTO aspirasi (status, id_kategori, feedback) VALUES ('$status', '$id_kategori', '$feedback')";
    if (mysqli_query($conn, $query1)) {
        $id_aspirasi = mysqli_insert_id($conn);
        
        $query2 = "INSERT INTO input_aspirasi (nis, id_aspirasi, id_kategori, lokasi, ket) 
                   VALUES ('{$_SESSION['user_id']}', '$id_aspirasi', '$id_kategori', '$lokasi', '$ket')";
        if (mysqli_query($conn, $query2)) {
            $success = "Aspirasi berhasil dikirim!";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    } else {
        $error = "Gagal menyimpan aspirasi: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Aspirasi</title>
    <link rel="stylesheet" href="../assets/css/style_siswa.css">
</head>
<body>
    <div class="navbar">
        <h2>Sistem Pengaduan Sarana Sekolah</h2>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="aspirasi_add.php" class="active">Buat Aspirasi</a>
            <a href="aspirasi_history.php">Riwayat</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="siswa-container">
        <div class="card">
            <h3>Buat Aspirasi / Pengaduan Baru</h3>
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if(mysqli_num_rows($kategori) == 0): ?>
                <div class="alert alert-error">Belum ada kategori. Silakan hubungi admin.</div>
            <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php while($kat = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $kat['id_kategori'] ?>"><?= $kat['ket_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Lokasi Kejadian</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Lab Komputer, Kelas X PPLG, Kantin, dll" required>
                </div>
                <div class="form-group">
                    <label>Keterangan Detail</label>
                    <textarea name="ket" rows="5" placeholder="Jelaskan aspirasi/pengaduan Anda secara detail..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Aspirasi</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>