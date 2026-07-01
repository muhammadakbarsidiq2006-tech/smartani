<?php
session_start();
// Halaman ini harus tidak bisa diakses jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: ../user/index.php");
    exit();
}

require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    $no_wa = trim($_POST['no_wa']);
    
    // Validasi Basic
    if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi_password)) {
        $error = "Semua kolom wajib diisi kecuali Nomor WhatsApp (opsional).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi_password) {
        $error = "Password dan Konfirmasi Password tidak cocok.";
    } else {
        try {
            // Cek apakah email sudah terdaftar
            $stmt = $pdo->prepare("SELECT id_user FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Email sudah terdaftar. Silakan gunakan email lain atau Login.";
            } else {
                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                
                // Insert ke Database
                $sql = "INSERT INTO users (nama, email, password, role, no_wa) VALUES (:nama, :email, :password, 'user', :no_wa)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'nama' => $nama,
                    'email' => $email,
                    'password' => $hashed_password,
                    'no_wa' => $no_wa
                ]);
                
                $success = "Pendaftaran berhasil! Silakan menuju halaman Login.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="glass-card p-4 p-md-5" data-aos="fade-up">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary-green">Buat Akun Baru</h2>
                    <p class="text-muted">Bergabung dengan komunitas petani digital Smartani</p>
                </div>

                <!-- Menampilkan Pesan Error / Success menggunakan Alert Bootstrap -->
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-medium">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control form-control-glass border-start-0 ps-0" id="nama" name="nama" required value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control form-control-glass border-start-0 ps-0" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_wa" class="form-label fw-medium">Nomor WhatsApp (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-whatsapp"></i></span>
                            <input type="text" class="form-control form-control-glass border-start-0 ps-0" id="no_wa" name="no_wa" placeholder="Contoh: 081234567890" value="<?php echo isset($_POST['no_wa']) ? htmlspecialchars($_POST['no_wa']) : ''; ?>">
                        </div>
                        <div class="form-text small">Nomor ini akan digunakan jika Anda menjual produk di Marketplace.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-medium">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control form-control-glass border-start-0 ps-0" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="konfirmasi_password" class="form-label fw-medium">Ulangi Password</label>
                            <input type="password" class="form-control form-control-glass" id="konfirmasi_password" name="konfirmasi_password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">Daftar Sekarang</button>
                    
                    <div class="text-center text-muted small">
                        Sudah punya akun? <a href="login.php" class="text-primary-green fw-bold">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>