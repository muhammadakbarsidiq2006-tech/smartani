<?php
session_start();
require_once('../../config/database.php');

// Pastikan yang mengakses adalah User/Petani
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

$id_user = $_SESSION['user_id'];

// Ambil data laporan
$stmt = $pdo->prepare("SELECT * FROM laporan_tanam WHERE id_user = ? ORDER BY tanggal_tanam DESC");
$stmt->execute([$id_user]);
$laporan = $stmt->fetchAll();

$title = "Laporan Tanam Saya";
require_once('../../includes/header.php');
?>

<div class="container mt-5 pt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark-green fw-bold">Riwayat Laporan Tanam</h2>
        <div>
            <a href="../index.php" class="btn btn-outline-secondary rounded-pill me-2">Kembali ke Dashboard</a>
            <a href="tambah.php" class="btn btn-success rounded-pill bg-dark-green">+ Catat Tanam Baru</a>
        </div>
    </div>

    <div class="card card-agri">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tanaman</th>
                            <th>Tgl Tanam</th>
                            <th>Luas Lahan</th>
                            <th>Jml Bibit</th>
                            <th>Estimasi Panen</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($laporan) > 0): ?>
                            <?php foreach($laporan as $row): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold"><?= htmlspecialchars($row['nama_tanaman']) ?></td>
                                    <td><?= date('d M Y', strtotime($row['tanggal_tanam'])) ?></td>
                                    <td><?= htmlspecialchars($row['luas_lahan']) ?></td>
                                    <td><?= number_format($row['jumlah_bibit']) ?></td>
                                    <td><?= date('d M Y', strtotime($row['estimasi_panen'])) ?></td>
                                    <td>
                                        <?php 
                                            $badgeClass = 'bg-secondary';
                                            if($row['status'] == 'Ditanam') $badgeClass = 'bg-primary';
                                            if($row['status'] == 'Perawatan') $badgeClass = 'bg-info text-dark';
                                            if($row['status'] == 'Siap Panen') $badgeClass = 'bg-warning text-dark';
                                            if($row['status'] == 'Panen') $badgeClass = 'bg-success';
                                        ?>
                                        <span class="badge rounded-pill <?= $badgeClass ?>"><?= $row['status'] ?></span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="hapus.php?id=<?= $row['id_laporan'] ?>" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('Hapus laporan ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data laporan tanam. Mulai catat aktivitas Anda!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../includes/footer.php'); ?>