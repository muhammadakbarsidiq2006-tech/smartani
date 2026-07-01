<?php
require_once '../config/database.php';
require_once '../includes/header.php';

$query = "SELECT nama_tanaman, MIN(gambar) as gambar_representasi 
          FROM penyakit_tanaman 
          GROUP BY nama_tanaman 
          ORDER BY nama_tanaman ASC";
$tanaman_list = $pdo->query($query)->fetchAll();

// Helper untuk data nama ilmiah dan deskripsi tanaman (Dummy data agar mirip desain)
$info_tanaman = [
    'Cabai' => ['ilmiah' => 'Capsicum annuum', 'desc' => 'Cabai adalah tanaman hortikultura penting di Indonesia. Tumbuh optimal di dataran rendah hingga menengah.'],
    'Jagung' => ['ilmiah' => 'Zea mays', 'desc' => 'Jagung adalah komoditas pangan utama dan pakan ternak. Membutuhkan curah hujan yang cukup.'],
    'Padi' => ['ilmiah' => 'Oryza sativa', 'desc' => 'Padi adalah tanaman pangan pokok di Indonesia. Tumbuh di sawah irigasi maupun lahan tadah hujan.'],
];
?>
<!-- Script untuk mengaktifkan tema krem Agri-Health khusus halaman ini -->
<script>document.body.classList.add('theme-agri');</script>

<div class="container py-5 mt-5">
    <div class="row align-items-end mb-5">
        <div class="col-md-7" data-aos="fade-right">
            <span class="text-uppercase fw-bold text-danger small letter-spacing-1">Pustaka</span>
            <h1 class="display-4 fw-bolder text-dark-green mt-2 mb-3" style="font-family: serif;">Tanaman & Penyakitnya</h1>
            <p class="text-muted fs-5 mb-0">Telusuri penyakit umum berdasarkan komoditas. Klik kartu untuk melihat gejala, penyebab, dan pengobatan.</p>
        </div>
        <div class="col-md-5 mt-4 mt-md-0" data-aos="fade-left">
            <input type="text" class="form-control form-control-lg search-agri w-100" placeholder="🔍 Cari tanaman...">
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($tanaman_list as $row): 
            $nama = $row['nama_tanaman'];
            // Jika nama tanaman cocok di array, pakai ilmiahnya, jika tidak pakai default 'Plantae'
            $ilmiah = isset($info_tanaman[strtolower($nama)]) ? $info_tanaman[strtolower($nama)]['ilmiah'] : 
                     (isset($info_tanaman[ucfirst($nama)]) ? $info_tanaman[ucfirst($nama)]['ilmiah'] : 'Plantae');
            $desc = isset($info_tanaman[strtolower($nama)]) ? $info_tanaman[strtolower($nama)]['desc'] : 
                   (isset($info_tanaman[ucfirst($nama)]) ? $info_tanaman[ucfirst($nama)]['desc'] : 'Informasi penyakit untuk komoditas ' . htmlspecialchars($nama) . '.');
        ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
            <a href="detail.php?tanaman=<?= urlencode($nama) ?>" class="text-decoration-none">
                <div class="card-agri h-100 d-flex flex-column">
                    <img src="../uploads/penyakit/<?= htmlspecialchars($row['gambar_representasi']) ?>" alt="<?= htmlspecialchars($nama) ?>" class="w-100" style="height: 240px; object-fit: cover;">
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <p class="text-muted small mb-1 fst-italic"><i class="bi bi-flower1 me-1"></i> <?= $ilmiah ?></p>
                        <h3 class="fw-bold text-dark-green mb-3"><?= htmlspecialchars($nama) ?></h3>
                        <p class="text-secondary mb-0 flex-grow-1" style="font-size: 0.95rem;">
                            <?= $desc ?>
                        </p>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
        
        <?php if(empty($tanaman_list)): ?>
        <div class="col-12 text-center py-5">
            <h5 class="fw-bold text-dark-green">Belum Ada Data Tanaman</h5>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>