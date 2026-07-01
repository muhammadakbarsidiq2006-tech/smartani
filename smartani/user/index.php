<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';

$id_user = $_SESSION['user_id'];

// Mengambil total laporan tanam user
$stmt_laporan = $pdo->prepare("SELECT COUNT(*) FROM laporan_tanam WHERE id_user = ?");
$stmt_laporan->execute([$id_user]);
$total_laporan = $stmt_laporan->fetchColumn();

// Mengambil 3 laporan terbaru
$stmt_terbaru = $pdo->prepare("SELECT nama_tanaman, status, tanggal_tanam FROM laporan_tanam WHERE id_user = ? ORDER BY tanggal_tanam DESC LIMIT 3");
$stmt_terbaru->execute([$id_user]);
$laporan_terbaru = $stmt_terbaru->fetchAll();

require_once '../includes/header.php';
?>

<div class="container-fluid py-5 mt-5">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <div class="card-agri p-4 h-100 position-sticky" style="top: 100px;">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3 border border-success" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill fs-1 text-primary-green"></i>
                    </div>
                    <h5 class="fw-bold text-dark-green mb-0"><?php echo htmlspecialchars($_SESSION['nama']); ?></h5>
                    <span class="badge bg-success mt-2 px-3">Petani</span>
                </div>
                
                <hr class="text-muted">
                
                <div class="nav flex-column nav-pills-agri mt-3">
                    <a href="index.php" class="nav-link active"><i class="bi bi-house-door me-2"></i> Dashboard</a>
                    <a href="laporan/index.php" class="nav-link"><i class="bi bi-clipboard-data me-2"></i> Laporan Tanam</a>
                    <a href="../penyakit/index.php" class="nav-link"><i class="bi bi-bug me-2"></i> Info Penyakit</a>
                    <a href="../marketplace/index.php" class="nav-link"><i class="bi bi-shop me-2"></i> Marketplace</a>
                    <a href="produk/index.php" class="nav-link"><i class="bi bi-box-seam me-2"></i> Kelola Jualan Saya</a>
                </div>
                
                <a href="../auth/logout.php" class="btn btn-outline-danger w-100 mt-4 rounded-pill fw-bold"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
            </div>
        </div>

        <div class="col-lg-9 col-md-8">
            <h2 class="fw-bold text-dark-green mb-4">Halo, <?php echo explode(' ', trim($_SESSION['nama']))[0]; ?>! 👋</h2>
            
            <div class="row g-4 mb-5">
                <!-- Card Statistik Laporan Tanam -->
                <div class="col-md-6">
                    <div class="card-agri p-4 bg-dark-green text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Total Laporan Tanam</h5>
                            <i class="bi bi-journal-text fs-2 opacity-50"></i>
                        </div>
                        <h1 class="display-4 fw-bolder mb-3"><?= $total_laporan ?></h1>
                        <a href="laporan/tambah.php" class="btn btn-light rounded-pill btn-sm fw-bold text-dark-green px-4">Catat Tanam Baru</a>
                    </div>
                </div>

                <!-- Card Info Penyakit -->
                <div class="col-md-6">
                    <div class="card-agri p-4 box-gejala h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-danger mb-0">Kamus Penyakit</h5>
                            <i class="bi bi-search fs-2 text-danger opacity-50"></i>
                        </div>
                        <p class="text-dark-green mb-4">Temukan solusi dan penanganan penyakit tanaman Anda dengan cepat.</p>
                        <a href="../penyakit/index.php" class="btn btn-konsultan rounded-pill btn-sm fw-bold px-4">Cari Penyakit</a>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold text-dark-green mb-3">Aktivitas Tanam Terbaru</h4>
            <div class="card-agri p-4">
                <?php if(count($laporan_terbaru) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <?php foreach($laporan_terbaru as $row): ?>
                                <tr class="border-bottom">
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3 text-success">
                                                <i class="bi bi-tree-fill fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark-green"><?= htmlspecialchars($row['nama_tanaman']) ?></h6>
                                                <small class="text-muted">Ditanam: <?= date('d M Y', strtotime($row['tanggal_tanam'])) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end py-3">
                                        <span class="badge bg-success rounded-pill px-3 py-2"><?= htmlspecialchars($row['status']) ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="laporan/index.php" class="text-decoration-none text-success fw-bold small">Lihat Semua Laporan <i class="bi bi-arrow-right"></i></a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-clipboard-x fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">Belum ada aktivitas tanam. Mulai catat sekarang!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>