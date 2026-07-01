<?php
session_start();
require_once '../../config/database.php';

// Proteksi halaman, hanya admin yang boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

// Ambil semua data pengguna dari database
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

require_once '../../includes/header.php';
?>

<div class="container py-5 mt-5 mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0 text-dark-green"><i class="bi bi-people me-2"></i> Kelola Pengguna (User)</h3>
        <a href="../index.php" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard</a>
    </div>

    <div class="card card-agri p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No WhatsApp</th>
                        <th>Hak Akses</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $index => $row): ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $index + 1 ?></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <?php if(!empty($row['no_wa'])): ?>
                                <a href="https://wa.me/<?= $row['no_wa'] ?>" target="_blank" class="text-decoration-none text-success"><i class="bi bi-whatsapp me-1"></i> <?= htmlspecialchars($row['no_wa']) ?></a>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Kosong</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['role'] === 'admin'): ?>
                                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="bi bi-shield-lock me-1"></i> Admin</span>
                            <?php else: ?>
                                <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-person me-1"></i> Petani</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td class="text-center">
                            <?php if($row['id_user'] != $_SESSION['user_id']): ?>
                                <a href="hapus.php?id=<?= $row['id_user'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('⚠️ PERINGATAN!\nApakah Anda yakin ingin menghapus pengguna ini?\n\nSemua data miliknya (Laporan Tanam, Produk Marketplace, Artikel) akan IKUT TERHAPUS PERMANEN.')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            <?php else: ?>
                                <button class="btn btn-sm btn-secondary rounded-pill px-3" disabled title="Anda tidak bisa menghapus akun Anda sendiri">Akun Anda</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>