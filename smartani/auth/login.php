<?php
session_start();
// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../user/index.php");
    }
    exit();
}

require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan Password wajib diisi.";
    } else {
        try {
            // Mengambil data user berdasarkan email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Memeriksa keberadaan user dan validasi password
            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session id untuk mencegah session fixation attacks
                session_regenerate_id(true);
                
                // Set Data Session
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['foto_profil'] = $user['foto_profil'];

                // Pengalihan berdasarkan role
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../user/index.php");
                }
                exit();
            } else {
                $error = "Email atau Password yang Anda masukkan salah.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-lg-5 col-md-7">
            <div class="glass-card p-4 p-md-5" data-aos="fade-up">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3 border border-success" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill fs-2 text-primary-green"></i>
                    </div>
                    <h2 class="fw-bold">Selamat Datang Kembali</h2>
                    <p class="text-muted">Masuk ke akun Smartani Anda</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                        <i class="bi bi-x-circle-fill me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control form-control-glass border-start-0 ps-0" id="email" name="email" required autofocus placeholder="email@contoh.com">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label fw-medium mb-0">Password</label>
                            <a href="#" class="small text-muted text-decoration-none">Lupa password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control form-control-glass border-start-0 ps-0" id="password" name="password" required placeholder="********">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-4">Masuk</button>
                    
                    <div class="text-center text-muted small">
                        Belum punya akun? <a href="register.php" class="text-primary-green fw-bold">Daftar sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>