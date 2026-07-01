<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$id = $_GET['id'];

// Tambah Views
$pdo->prepare("UPDATE artikel SET views = views + 1 WHERE id_artikel = ?")->execute([$id]);

// Ambil Data
$stmt = $pdo->prepare("SELECT a.*, u.nama as penulis FROM artikel a JOIN users u ON a.id_user = u.id_user WHERE a.id_artikel = ?");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if(!$artikel) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}
?>
<script>document.body.classList.add('theme-agri');</script>

<div class="container py-5 mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="index.php" class="text-decoration-none text-success fw-bold mb-4 d-inline-block"><i class="bi bi-arrow-left me-2"></i> Kembali ke Blog</a>
            
            <div class="mb-4">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3"><?= htmlspecialchars($artikel['kategori']) ?></span>
                <h1 class="fw-bolder text-dark-green display-5 mb-4" style="font-family: serif;"><?= htmlspecialchars($artikel['judul']) ?></h1>
                
                <div class="d-flex align-items-center text-muted">
                    <img src="../assets/images/default.jpg" class="rounded-circle me-2 bg-secondary" width="40" height="40" alt="Admin">
                    <div>
                        <p class="mb-0 fw-bold text-dark-green">Admin Smartani</p>
                        <small><?= date('d F Y', strtotime($artikel['tanggal'])) ?> • <i class="bi bi-eye"></i> <?= $artikel['views'] ?> kali dibaca</small>
                    </div>
                </div>
            </div>

            <img src="../uploads/artikel/<?= htmlspecialchars($artikel['gambar']) ?>" class="img-fluid rounded-4 w-100 mb-5 shadow-sm" style="max-height: 500px; object-fit: cover;" alt="Thumbnail">

            <div class="artikel-konten fs-5 text-dark" style="line-height: 1.8;">
                <!-- Menggunakan nl2br agar enter dari textarea terbaca sebagai paragraf baru -->
                <?= nl2br(htmlspecialchars($artikel['isi'])) ?>
            </div>
            
            <hr class="my-5">
            
            <div class="box-pengobatan p-4 text-center">
                <h5 class="fw-bold text-dark-green mb-3">Bagikan Artikel Ini</h5>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-success rounded-pill px-4"><i class="bi bi-whatsapp me-2"></i> WhatsApp</button>
                    <button class="btn btn-primary rounded-pill px-4"><i class="bi bi-facebook me-2"></i> Facebook</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>