<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_GET['tanaman'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$nama_tanaman = $_GET['tanaman'];

$stmt = $pdo->prepare("SELECT * FROM penyakit_tanaman WHERE nama_tanaman = ? ORDER BY nama_penyakit ASC");
$stmt->execute([$nama_tanaman]);
$penyakit_list = $stmt->fetchAll();

// Data helper
$info_tanaman = [
    'Cabai' => ['ilmiah' => 'Capsicum annuum', 'desc' => 'Cabai adalah tanaman hortikultura penting di Indonesia. Tumbuh optimal di dataran rendah hingga menengah dengan suhu 24-28°C.'],
    'Jagung' => ['ilmiah' => 'Zea mays', 'desc' => 'Jagung adalah komoditas pangan utama dan pakan ternak. Membutuhkan curah hujan 600-1200 mm per tahun.'],
    'Padi' => ['ilmiah' => 'Oryza sativa', 'desc' => 'Padi adalah tanaman pangan pokok di Indonesia. Tumbuh di sawah irigasi maupun lahan tadah hujan.']
];
$ilmiah = isset($info_tanaman[$nama_tanaman]) ? $info_tanaman[$nama_tanaman]['ilmiah'] : 'Plantae';
$desc = isset($info_tanaman[$nama_tanaman]) ? $info_tanaman[$nama_tanaman]['desc'] : 'Informasi dan penanganan penyakit untuk komoditas ' . htmlspecialchars($nama_tanaman) . '.';
$gambar_utama = count($penyakit_list) > 0 ? $penyakit_list[0]['gambar'] : 'default.jpg';
?>
<script>document.body.classList.add('theme-agri');</script>

<div class="container py-4 mt-5">
    <a href="index.php" class="text-dark-green text-decoration-none fw-medium mb-4 d-inline-block">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke pustaka
    </a>

    <div class="row align-items-center mb-5 g-5">
        <div class="col-md-5" data-aos="fade-right">
            <img src="../uploads/penyakit/<?= htmlspecialchars($gambar_utama) ?>" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 350px; object-fit: cover;" alt="<?= htmlspecialchars($nama_tanaman) ?>">
        </div>
        <div class="col-md-7" data-aos="fade-left">
            <span class="text-uppercase fw-bold text-danger small letter-spacing-1">Komoditas</span>
            <h1 class="display-3 fw-bolder text-dark-green mb-1" style="font-family: serif;"><?= htmlspecialchars($nama_tanaman) ?></h1>
            <p class="text-muted fs-5 fst-italic mb-4"><?= $ilmiah ?></p>
            <p class="text-dark-green fs-5" style="line-height: 1.6; opacity: 0.9;">
                <?= $desc ?>
            </p>
        </div>
    </div>

    <h2 class="fw-bold text-dark-green mb-4">Penyakit Umum</h2>
    
    <div class="row g-4 pb-5">
        <?php if(count($penyakit_list) > 0): ?>
            
        <div class="col-lg-4 col-md-5">
            <div class="nav flex-column nav-pills nav-pills-agri" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <?php foreach($penyakit_list as $index => $row): ?>
                <button class="nav-link w-100 <?= $index === 0 ? 'active' : '' ?>" 
                        id="tab-<?= $row['id_penyakit'] ?>" 
                        data-bs-toggle="pill" 
                        data-bs-target="#content-<?= $row['id_penyakit'] ?>" 
                        type="button" role="tab" 
                        aria-controls="content-<?= $row['id_penyakit'] ?>" 
                        aria-selected="<?= $index === 0 ? 'true' : 'false' ?>">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-bug fs-4"></i>
                        <div>
                            <?= htmlspecialchars($row['nama_penyakit']) ?>
                            <small><?= htmlspecialchars($row['penyebab']) ?></small>
                        </div>
                    </div>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="tab-content bg-white p-4 p-md-5 rounded-4 shadow-sm" id="v-pills-tabContent">
                <?php foreach($penyakit_list as $index => $row): ?>
                <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" 
                     id="content-<?= $row['id_penyakit'] ?>" 
                     role="tabpanel" 
                     aria-labelledby="tab-<?= $row['id_penyakit'] ?>" tabindex="0">
                    
                    <span class="text-danger fw-bold small text-uppercase mb-2 d-inline-block"><i class="bi bi-exclamation-triangle me-1"></i> Penyakit</span>
                    <h2 class="fw-bold text-dark-green mb-3"><?= htmlspecialchars($row['nama_penyakit']) ?></h2>
                    <p class="text-secondary mb-4 fs-5"><strong>Penyebab:</strong> <?= htmlspecialchars($row['penyebab']) ?></p>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="box-gejala p-4 h-100">
                                <h6 class="text-danger fw-bold mb-3"><i class="bi bi-exclamation-circle me-2"></i> Gejala</h6>
                                <p class="mb-0 text-dark-green" style="opacity: 0.9;"><?= nl2br(htmlspecialchars($row['gejala'])) ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="box-pengobatan p-4 h-100">
                                <h6 class="text-success fw-bold mb-3"><i class="bi bi-capsule me-2"></i> Pengobatan</h6>
                                <p class="mb-0 text-dark-green" style="opacity: 0.9;"><?= nl2br(htmlspecialchars($row['penanganan'])) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="box-pencegahan p-4 mb-5">
                        <h6 class="text-success fw-bold mb-3"><i class="bi bi-shield-check me-2"></i> Pencegahan</h6>
                        <p class="mb-0 text-dark-green" style="opacity: 0.9;"><?= nl2br(htmlspecialchars($row['pencegahan'])) ?></p>
                    </div>

                    <button class="btn btn-konsultan px-4 py-2"><i class="bi bi-chat-dots me-2"></i> Tanya Konsultan</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php else: ?>
        <div class="col-12 text-center text-muted py-5">
            Belum ada detail penyakit untuk tanaman ini.
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>