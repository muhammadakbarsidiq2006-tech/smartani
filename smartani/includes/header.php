<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Menentukan Base URL secara langsung agar CSS pasti terbaca di XAMPP
$base_url = "http://localhost/smartani";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smartani - Pertanian Modern Digital</title>
    
    <!-- CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top glass-navbar">
    <div class="container">
        <!-- Brand / Logo -->
        <a class="navbar-brand d-flex align-items-center fw-bold text-primary-green" href="<?php echo $base_url; ?>/index.php">
            <i class="bi bi-leaf-fill fs-3 me-2"></i> Smartani
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list fs-2"></i>
        </button>
        
        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3" href="<?php echo $base_url; ?>/index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3" href="#fitur">Fitur Utama</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3" href="#tentang">Tentang Kami</a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Jika sudah login -->
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="<?php echo $base_url; ?>/admin/index.php" class="btn btn-primary-custom"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo $base_url; ?>/user/index.php" class="btn btn-primary-custom"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                    <?php endif; ?>
                    <a href="<?php echo $base_url; ?>/auth/logout.php" class="btn btn-outline-danger rounded-pill px-4">Keluar</a>
                <?php else: ?>
                    <!-- Jika belum login -->
                    <a href="<?php echo $base_url; ?>/auth/login.php" class="btn fw-medium text-dark px-4">Masuk</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="btn btn-primary-custom">Daftar Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>