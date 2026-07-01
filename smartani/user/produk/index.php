<?php
session_start();
require_once('../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

$id_user = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM produk_marketplace WHERE id_user = ? ORDER BY created_at DESC");
$stmt->execute([$id_user]);
$produk = $stmt->fetchAll();

$title = "Produk Saya";
require_once('../../includes/header.php');
?>

<div class="container mt-5 pt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark-green fw-bold">Kelola Produk Jualan</h2>
        <div>
            <a href="../index.php" class="btn btn-outline-secondary rounded-pill me-2">Kembali</a>
            <a href="tambah.php" class="btn btn-success bg-dark-green rounded-pill">+ Jual Produk Baru</a>
        </div>
    </div>

    <div class="card card-agri">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok & Berat</th>
                            <th>Harga</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($produk) > 0): ?>
                            <?php foreach($produk as $row): ?>
                                <tr>
                                    <td class="ps-4">
                                        <img src="../../uploads/produk/<?= htmlspecialchars($row['gambar']) ?>" alt="img" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td class="fw-semibold text-dark-green"><?= htmlspecialchars($row['nama_produk']) ?></td>
                                    <td><span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                    <td><?= htmlspecialchars($row['stok']) ?> (<?= htmlspecialchars($row['berat']) ?>)</td>
                                    <td class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td class="text-end pe-4">
                                        <a href="hapus.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus produk ini dari marketplace?')">Tarik Produk</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada produk yang dijual. Ayo mulai hasilkan uang dari panen Anda!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../includes/footer.php'); ?>