<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

// Proteksi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='../../auth/login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penyakit = $_POST['nama_penyakit'];
    $nama_tanaman = $_POST['nama_tanaman'];
    $kategori = $_POST['kategori'];
    $penyebab = $_POST['penyebab'];
    $gejala = $_POST['gejala'];
    $pencegahan = $_POST['pencegahan'];
    $penanganan = $_POST['penanganan'];
    
    // Proses Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $ext = pathinfo($gambar, PATHINFO_EXTENSION);
    $nama_baru = uniqid() . '.' . $ext; // Hindari nama file ganda
    
    // Pindahkan file ke folder uploads/penyakit/
    if (move_uploaded_file($tmp, '../../uploads/penyakit/' . $nama_baru)) {
        $stmt = $pdo->prepare("INSERT INTO penyakit_tanaman (nama_penyakit, nama_tanaman, kategori, gambar, penyebab, gejala, pencegahan, penanganan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama_penyakit, $nama_tanaman, $kategori, $nama_baru, $penyebab, $gejala, $pencegahan, $penanganan]);
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        $error = "Gagal mengupload gambar. Pastikan folder uploads/penyakit/ ada.";
    }
}
?>
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5 shadow-sm" data-aos="fade-up">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h4 class="fw-bold text-primary-green mb-0">Tambah Data Penyakit</h4>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Kembali</a>
                </div>
                
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Nama Penyakit</label>
                            <input type="text" name="nama_penyakit" class="form-control bg-light" required placeholder="Contoh: Hawar Daun">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Nama Tanaman</label>
                            <input type="text" name="nama_tanaman" class="form-control bg-light" required placeholder="Contoh: Padi">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Kategori Penyakit</label>
                            <select name="kategori" class="form-select bg-light" required>
                                <option value="Jamur">Jamur</option>
                                <option value="Bakteri">Bakteri</option>
                                <option value="Virus">Virus</option>
                                <option value="Hama">Hama</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Upload Gambar Ilustrasi</label>
                            <input type="file" name="gambar" class="form-control bg-light" accept="image/*" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Penyebab</label>
                        <textarea name="penyebab" class="form-control bg-light" rows="2" required placeholder="Jelaskan penyebabnya..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Gejala</label>
                        <textarea name="gejala" class="form-control bg-light" rows="2" required placeholder="Apa saja gejala yang timbul?"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Pencegahan</label>
                        <textarea name="pencegahan" class="form-control bg-light" rows="2" required placeholder="Cara mencegah penyakit ini..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium">Penanganan</label>
                        <textarea name="penanganan" class="form-control bg-light" rows="2" required placeholder="Cara mengobati atau menangani..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100 py-3 fw-bold rounded-pill">Simpan Data Penyakit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>