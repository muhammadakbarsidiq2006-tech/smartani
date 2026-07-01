<?php
session_start();
require_once('../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['user_id'];
    $nama_produk = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga = str_replace(['Rp', '.', ' '], '', $_POST['harga']); // Bersihkan format uang
    $stok = $_POST['stok'];
    $berat = $_POST['berat'];
    $lokasi = $_POST['lokasi'];
    
    // Ambil nomor WA dari session/user jika tidak diisi, tapi form mewajibkan
    $nomor_whatsapp = $_POST['nomor_whatsapp'];
    // Format ke 62 agar langsung bisa diklik di WA API
    if (substr($nomor_whatsapp, 0, 1) == '0') {
        $nomor_whatsapp = '62' . substr($nomor_whatsapp, 1);
    }
    
    $deskripsi = $_POST['deskripsi'];
    
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $nama_baru = uniqid() . '_' . $gambar;
    
    if (move_uploaded_file($tmp, '../../uploads/produk/' . $nama_baru)) {
        $stmt = $pdo->prepare("INSERT INTO produk_marketplace (id_user, nama_produk, kategori, harga, stok, berat, deskripsi, gambar, nomor_whatsapp, lokasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id_user, $nama_produk, $kategori, $harga, $stok, $berat, $deskripsi, $nama_baru, $nomor_whatsapp, $lokasi]);
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal mengupload gambar produk.";
    }
}

$title = "Jual Produk Baru";
require_once('../../includes/header.php');
?>

<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-agri p-4 p-md-5">
                <h3 class="text-dark-green fw-bold mb-4">Mulai Jual Hasil Panen</h3>
                
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-medium">Nama Produk / Hasil Panen</label>
                            <input type="text" name="nama_produk" class="form-control search-agri" required placeholder="Contoh: Tomat Merah Super">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Kategori</label>
                            <select name="kategori" class="form-select search-agri" required>
                                <option value="Sayuran">Sayuran</option>
                                <option value="Buah">Buah</option>
                                <option value="Beras">Beras</option>
                                <option value="Jagung">Jagung</option>
                                <option value="Cabai">Cabai</option>
                                <option value="Bibit">Bibit</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control search-agri" required placeholder="Contoh: 15000">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control search-agri" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-medium">Satuan Berat</label>
                            <input type="text" name="berat" class="form-control search-agri" required placeholder="Contoh: 1 Kg">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Lokasi Kota / Kabupaten</label>
                            <input type="text" name="lokasi" class="form-control search-agri" required placeholder="Contoh: Malang">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">No. WhatsApp (Aktif)</label>
                            <input type="text" name="nomor_whatsapp" class="form-control search-agri" required placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Foto Produk</label>
                        <input type="file" name="gambar" class="form-control search-agri" accept="image/*" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Deskripsi Produk</label>
                        <textarea name="deskripsi" class="form-control search-agri" rows="4" required placeholder="Jelaskan kualitas panen Anda agar pembeli tertarik..."></textarea>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="index.php" class="btn btn-light rounded-pill px-4 w-100 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-success bg-dark-green rounded-pill px-4 w-100 fw-bold">Upload & Jual Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../includes/footer.php'); ?>