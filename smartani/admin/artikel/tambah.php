<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='../../auth/login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['user_id'];
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $isi = $_POST['isi'];
    
    // Proses Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $ext = pathinfo($gambar, PATHINFO_EXTENSION);
    $nama_baru = uniqid() . '_artikel.' . $ext; 
    
    if (move_uploaded_file($tmp, '../../uploads/artikel/' . $nama_baru)) {
        $stmt = $pdo->prepare("INSERT INTO artikel (id_user, judul, kategori, gambar, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_user, $judul, $kategori, $nama_baru, $isi]);
        echo "<script>alert('Artikel berhasil dipublikasikan!'); window.location.href='index.php';</script>";
    } else {
        $error = "Gagal mengupload gambar (Pastikan folder uploads/artikel/ tersedia).";
    }
}
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card card-agri p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h4 class="fw-bold text-dark-green mb-0">Tulis Artikel Baru</h4>
                    <a href="index.php" class="btn btn-light btn-sm rounded-pill px-3">Batal</a>
                </div>
                
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label fw-medium text-dark-green">Judul Artikel</label>
                        <input type="text" name="judul" class="form-control form-control-lg search-agri" required placeholder="Contoh: Cara Ampuh Membasmi Hama Wereng">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark-green">Kategori Edukasi</label>
                            <select name="kategori" class="form-select search-agri" required>
                                <option value="Budidaya">Budidaya</option>
                                <option value="Pemupukan">Pemupukan</option>
                                <option value="Pengendalian Hama">Pengendalian Hama</option>
                                <option value="Panen">Panen</option>
                                <option value="Teknologi Pertanian">Teknologi Pertanian</option>
                            </select>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="form-label fw-medium text-dark-green">Gambar Thumbnail</label>
                            <input type="file" name="gambar" class="form-control search-agri" accept="image/*" required>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label fw-medium text-dark-green">Isi Artikel (Gunakan tag HTML dasar jika perlu: &lt;br&gt;, &lt;b&gt;)</label>
                        <textarea name="isi" class="form-control search-agri" rows="12" required placeholder="Tuliskan isi artikel Anda di sini..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success bg-dark-green w-100 py-3 fw-bold rounded-pill fs-5">Publikasikan Artikel</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>