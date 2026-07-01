<?php
// Perbaiki path dengan menambahkan ../../ agar naik dua tingkat ke folder root
require_once '../../config/database.php';
require_once '../../includes/header.php';

// Proteksi: Hanya admin yang boleh masuk halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='../../auth/login.php';</script>";
    exit();
}

$penyakit = $pdo->query("SELECT * FROM penyakit_tanaman ORDER BY id_penyakit DESC")->fetchAll();
?>
<div class="container py-5 mt-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0"><i class="bi bi-bug text-danger me-2"></i> Kelola Data Penyakit</h3>
        <a href="tambah.php" class="btn btn-primary-custom"><i class="bi bi-plus-lg me-1"></i> Tambah Penyakit</a>
    </div>

    <div class="glass-card p-4 shadow-sm" data-aos="fade-up">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Gambar</th>
                        <th width="20%">Nama Penyakit</th>
                        <th width="20%">Tanaman</th>
                        <th width="20%">Kategori</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($penyakit as $index => $row): ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $index + 1 ?></td>
                        <td>
                            <img src="../../uploads/penyakit/<?= htmlspecialchars($row['gambar']) ?>" alt="gambar" class="rounded" style="width: 70px; height: 70px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_penyakit']) ?></td>
                        <td><?= htmlspecialchars($row['nama_tanaman']) ?></td>
                        <td><span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><?= htmlspecialchars($row['kategori']) ?></span></td>
                        <td class="text-center">
                            <a href="hapus.php?id=<?= $row['id_penyakit'] ?>" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus penyakit ini beserta gambarnya?')"><i class="bi bi-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($penyakit)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penyakit. Silakan tambah data baru.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>