<?php
require_once '../config/database.php';
require_once '../includes/header.php';

$query = "SELECT a.*, u.nama as penulis FROM artikel a JOIN users u ON a.id_user = u.id_user ORDER BY a.tanggal DESC";
$artikel = $pdo->query($query)->fetchAll();
?>
<script>document.body.classList.add('theme-agri');</script>

<div class="container py-5 mt-5 mb-5">
    <div class="row align-items-end mb-5">
        <div class="col-md-7">
            <span class="text-uppercase fw-bold text-success small letter-spacing-1">Pojok Edukasi</span>
            <h1 class="display-4 fw-bolder text-dark-green mt-2 mb-3" style="font-family: serif;">Blog Pertanian</h1>
            <p class="text-muted fs-5 mb-0">Tingkatkan wawasan dan keahlian bertani Anda dengan artikel-artikel terbaru dari para ahli.</p>
        </div>
        <div class="col-md-5 mt-4 mt-md-0">
            <input type="text" class="form-control form-control-lg search-agri w-100 bg-white" placeholder="🔍 Cari artikel atau tips bertani...">
        </div>
    </div>

    <div class="row g-4">
        <?php foreach($artikel as $row): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card card-agri h-100 d-flex flex-column">
                <img src="../uploads/artikel/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="Thumb" style="height: 220px; object-fit: cover;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><?= htmlspecialchars($row['kategori']) ?></span>
                        <small class="text-muted"><i class="bi bi-eye"></i> <?= $row['views'] ?></small>
                    </div>
                    <h4 class="fw-bold text-dark-green mb-3 line-clamp-2"><?= htmlspecialchars($row['judul']) ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?= substr(strip_tags($row['isi']), 0, 100) ?>...
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <small class="text-muted fw-medium"><i class="bi bi-pen me-1"></i> Admin Smartani</small>
                        <a href="baca.php?id=<?= $row['id_artikel'] ?>" class="btn btn-outline-success rounded-pill px-4 btn-sm">Baca <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($artikel)): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-journal-x fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-dark-green">Belum Ada Artikel</h5>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>