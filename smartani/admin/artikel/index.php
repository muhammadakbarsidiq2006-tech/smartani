<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='../../auth/login.php';</script>";
    exit();
}

$artikel = $pdo->query("SELECT * FROM artikel ORDER BY tanggal DESC")->fetchAll();
?>

<div class="container py-5 mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0 text-dark-green"><i class="bi bi-journal-text me-2"></i> Kelola Artikel Edukasi</h3>
        <a href="tambah.php" class="btn btn-success bg-dark-green rounded-pill"><i class="bi bi-plus-lg me-1"></i> Tulis Artikel Baru</a>
    </div>

    <div class="card card-agri p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Thumbnail</th>
                        <th width="35%">Judul Artikel</th>
                        <th width="15%">Kategori</th>
                        <th width="10%">Views</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($artikel as $index => $row): ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $index + 1 ?></td>
                        <td>
                            <img src="../../uploads/artikel/<?= htmlspecialchars($row['gambar']) ?>" alt="gambar" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['judul']) ?></td>
                        <td><span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><?= htmlspecialchars($row['kategori']) ?></span></td>
                        <td class="text-muted"><i class="bi bi-eye me-1"></i> <?= $row['views'] ?></td>
                        <td class="text-center">
                            <a href="hapus.php?id=<?= $row['id_artikel'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus artikel ini?')"><i class="bi bi-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($artikel)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada artikel edukasi. Mulai menulis sekarang!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>