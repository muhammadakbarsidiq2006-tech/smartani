<?php
session_start();
require_once('../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['user_id'];
    $nama_tanaman = $_POST['nama_tanaman'];
    $tanggal_tanam = $_POST['tanggal_tanam'];
    $luas_lahan = $_POST['luas_lahan'];
    $lokasi = $_POST['lokasi'];
    $jumlah_bibit = $_POST['jumlah_bibit'];
    $estimasi_panen = $_POST['estimasi_panen'];
    $catatan = $_POST['catatan'];

    $stmt = $pdo->prepare("INSERT INTO laporan_tanam (id_user, nama_tanaman, tanggal_tanam, luas_lahan, lokasi, jumlah_bibit, estimasi_panen, status, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, 'Ditanam', ?)");
    
    if($stmt->execute([$id_user, $nama_tanaman, $tanggal_tanam, $luas_lahan, $lokasi, $jumlah_bibit, $estimasi_panen, $catatan])) {
        header("Location: index.php");
        exit();
    }
}

$title = "Catat Tanam Baru";
require_once('../../includes/header.php');
?>

<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-agri p-4">
                <h3 class="text-dark-green fw-bold mb-4">Catat Aktivitas Tanam</h3>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Tanaman (Komoditas)</label>
                            <input type="text" name="nama_tanaman" class="form-control search-agri" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Tanam</label>
                            <input type="date" name="tanggal_tanam" class="form-control search-agri" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Luas Lahan (contoh: 1 Hektar / 500 m2)</label>
                            <input type="text" name="luas_lahan" class="form-control search-agri" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Bibit</label>
                            <input type="number" name="jumlah_bibit" class="form-control search-agri" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi Lahan</label>
                        <input type="text" name="lokasi" class="form-control search-agri" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estimasi Tanggal Panen</label>
                        <input type="date" name="estimasi_panen" class="form-control search-agri" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" class="form-control search-agri" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-success bg-dark-green rounded-pill px-4">Simpan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../includes/footer.php'); ?>