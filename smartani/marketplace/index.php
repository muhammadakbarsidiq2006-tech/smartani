<?php
require_once('../config/database.php');
require_once('../includes/header.php');

// Ambil semua produk beserta nama penjualnya
$query = "SELECT p.*, u.nama as nama_penjual FROM produk_marketplace p 
          JOIN users u ON p.id_user = u.id_user 
          ORDER BY p.created_at DESC";
$produk = $pdo->query($query)->fetchAll();
?>

<script>document.body.classList.add('theme-agri');</script>

<div class="container py-5 mt-5">
    <div class="row align-items-end mb-5">
        <div class="col-md-7">
            <span class="text-uppercase fw-bold text-success small letter-spacing-1">Pasar Petani</span>
            <h1 class="display-4 fw-bolder text-dark-green mt-2 mb-3" style="font-family: serif;">Marketplace Panen</h1>
            <p class="text-muted fs-5 mb-0">Beli hasil panen segar langsung dari tangan petani pertama. Lebih murah, lebih terpercaya.</p>
        </div>
        <div class="col-md-5 mt-4 mt-md-0">
            <input type="text" class="form-control form-control-lg search-agri w-100 bg-white" placeholder="🔍 Cari sayur, buah, atau beras...">
        </div>
    </div>

    <div class="row g-4">
        <?php foreach($produk as $row): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-agri h-100">
                <img src="../uploads/produk/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="Produk" style="height: 200px; object-fit: cover;">
                
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge bg-warning text-dark mb-2 align-self-start rounded-pill px-3"><?= htmlspecialchars($row['kategori']) ?></span>
                    <h5 class="fw-bold text-dark-green mb-1"><?= htmlspecialchars($row['nama_produk']) ?></h5>
                    <h4 class="fw-bold text-success mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?> <small class="text-muted fs-6 fw-normal">/ <?= htmlspecialchars($row['berat']) ?></small></h4>
                    
                    <div class="mt-auto">
                        <p class="text-muted small mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($row['lokasi']) ?></p>
                        <p class="text-muted small mb-3"><i class="bi bi-person-fill text-primary me-1"></i> <?= htmlspecialchars($row['nama_penjual']) ?></p>
                        
                        <!-- Tombol Direct WhatsApp -->
                        <a href="https://wa.me/<?= htmlspecialchars($row['nomor_whatsapp']) ?>?text=Halo%20<?= urlencode($row['nama_penjual']) ?>,%20saya%20tertarik%20dengan%20produk%20<?= urlencode($row['nama_produk']) ?>%20Anda%20di%20Smartani." target="_blank" class="btn btn-success w-100 rounded-pill fw-bold">
                            <i class="bi bi-whatsapp me-2"></i> Hubungi Penjual
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(empty($produk)): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-shop fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold text-dark-green">Marketplace Masih Kosong</h5>
            <p class="text-muted">Belum ada petani yang memposting hasil panennya.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>