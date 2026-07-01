<?php
session_start();
// Proteksi halaman admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';

// 1. Mengambil Total Angka
$tot_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$tot_penyakit = $pdo->query("SELECT COUNT(*) FROM penyakit_tanaman")->fetchColumn();
$tot_artikel = $pdo->query("SELECT COUNT(*) FROM artikel")->fetchColumn();
$tot_produk = $pdo->query("SELECT COUNT(*) FROM produk_marketplace")->fetchColumn();
$tot_laporan = $pdo->query("SELECT COUNT(*) FROM laporan_tanam")->fetchColumn();

// 2. Data untuk Grafik: Produk Marketplace per Kategori
$kategori_produk = $pdo->query("SELECT kategori, COUNT(*) as jumlah FROM produk_marketplace GROUP BY kategori")->fetchAll();
$label_kp = []; $data_kp = [];
foreach($kategori_produk as $row) {
    $label_kp[] = $row['kategori'];
    $data_kp[] = $row['jumlah'];
}

// 3. Data untuk Grafik: Status Laporan Tanam Petani
$status_laporan = $pdo->query("SELECT status, COUNT(*) as jumlah FROM laporan_tanam GROUP BY status")->fetchAll();
$label_sl = []; $data_sl = [];
foreach($status_laporan as $row) {
    $label_sl[] = $row['status'];
    $data_sl[] = $row['jumlah'];
}

require_once '../includes/header.php';
?>

<div class="container-fluid py-5 mt-5 mb-5">
    <div class="row g-4">
        
        <!-- Sidebar Admin -->
        <div class="col-lg-3 col-md-4">
            <div class="card-agri p-4 h-100 position-sticky" style="top: 100px;">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-dark-green rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-lock-fill fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold text-dark-green mb-0">Administrator</h5>
                    <span class="badge bg-warning text-dark mt-2 px-3">Pusat Kendali</span>
                </div>
                
                <hr class="text-muted">
                
                <div class="nav flex-column nav-pills-agri mt-3">
                    <a href="index.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    <a href="penyakit/index.php" class="nav-link"><i class="bi bi-bug me-2"></i> Kelola Penyakit</a>
                    <a href="artikel/index.php" class="nav-link"><i class="bi bi-journal-text me-2"></i> Kelola Artikel</a>
                    <a href="users/index.php" class="nav-link"><i class="bi bi-people me-2"></i> Kelola User</a>
                </div>
                
                <a href="../auth/logout.php" class="btn btn-outline-danger w-100 mt-4 rounded-pill fw-bold"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
            <h2 class="fw-bold text-dark-green mb-4">Ringkasan Sistem Smartani 📈</h2>
            
            <!-- Cards Total -->
            <div class="row g-3 mb-5">
                <div class="col-md-4 col-sm-6">
                    <div class="card-agri p-4 bg-dark-green text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-medium mb-0">Total Petani</h6>
                            <i class="bi bi-people fs-3 opacity-50"></i>
                        </div>
                        <h2 class="fw-bold mb-0"><?= $tot_user ?></h2>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-agri p-4 bg-success text-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-medium mb-0">Data Penyakit</h6>
                            <i class="bi bi-bug fs-3 opacity-50"></i>
                        </div>
                        <h2 class="fw-bold mb-0"><?= $tot_penyakit ?></h2>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-agri p-4 box-pengobatan h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2 text-dark-green">
                            <h6 class="fw-medium mb-0">Artikel Edukasi</h6>
                            <i class="bi bi-journal-check fs-3 opacity-50"></i>
                        </div>
                        <h2 class="fw-bold text-dark-green mb-0"><?= $tot_artikel ?></h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-agri p-4 box-gejala h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2 text-danger">
                            <h6 class="fw-medium mb-0">Laporan Tanam Aktif</h6>
                            <i class="bi bi-clipboard-data fs-3 opacity-50"></i>
                        </div>
                        <h2 class="fw-bold text-danger mb-0"><?= $tot_laporan ?> <small class="fs-6 fw-normal text-muted">Aktivitas</small></h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-agri p-4 bg-warning h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2 text-dark">
                            <h6 class="fw-medium mb-0">Produk Marketplace</h6>
                            <i class="bi bi-shop fs-3 opacity-50"></i>
                        </div>
                        <h2 class="fw-bold text-dark mb-0"><?= $tot_produk ?> <small class="fs-6 fw-normal text-muted">Barang Dijual</small></h2>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold text-dark-green mb-3">Analitik Platform</h4>
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card-agri p-4" style="height: 350px;">
                        <h6 class="text-center fw-bold mb-3 text-muted">Distribusi Produk Marketplace</h6>
                        <canvas id="chartProduk"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-agri p-4" style="height: 350px;">
                        <h6 class="text-center fw-bold mb-3 text-muted">Status Laporan Tanam Petani</h6>
                        <canvas id="chartLaporan"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Palet warna yang cantik untuk grafik
    const colors = ['#214332', '#E2725B', '#F9E0C8', '#198754', '#ffc107', '#6c757d'];
    
    // 1. Inisialisasi Grafik Produk (Doughnut)
    new Chart(document.getElementById('chartProduk'), {
        type: 'doughnut',
        data: { 
            labels: <?= json_encode($label_kp) ?>, 
            datasets: [{ 
                data: <?= json_encode($data_kp) ?>, 
                backgroundColor: colors,
                borderWidth: 0 // Menghilangkan garis putih antar potongan
            }] 
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false 
        }
    });

    // 2. Inisialisasi Grafik Laporan (Bar)
    new Chart(document.getElementById('chartLaporan'), {
        type: 'bar',
        data: { 
            labels: <?= json_encode($label_sl) ?>, 
            datasets: [{ 
                label: 'Jumlah', 
                data: <?= json_encode($data_sl) ?>, 
                backgroundColor: '#214332',
                borderRadius: 8 // Membuat ujung batang melengkung (estetik)
            }] 
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }, // Sembunyikan tulisan 'Jumlah' di atas
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } // Y-Axis selalu angka bulat
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>