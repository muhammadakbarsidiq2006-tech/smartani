<?php
require_once 'includes/header.php';
?>

<section class="hero-section">
    <div class="hero-shape"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="badge bg-light text-success border border-success rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-stars text-warning"></i> Platform Pertanian Era Baru
                </div>
                <h1 class="display-4 fw-bold mb-4" style="line-height: 1.2;">
                    Tingkatkan <span class="text-primary-green">Panen</span> & Terhubung dengan <span class="text-primary-green">Pasar</span>
                </h1>
                <p class="lead text-muted mb-5">
                    Smartani hadir untuk membantu petani cerdas mendeteksi penyakit tanaman, mencatat aktivitas pertanian, belajar teknik terbaru, dan menjual hasil panen langsung ke pembeli.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="btn btn-primary-custom btn-lg"><i class="bi bi-person-plus me-2"></i> Mulai Sekarang</a>
                    <a href="#fitur" class="btn btn-outline-secondary btn-lg rounded-pill bg-white"><i class="bi bi-arrow-down me-2"></i> Pelajari Fitur</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left" data-aos-delay="200">
                <!-- Ilustrasi Hero (Menggunakan placeholder kotak modern jika image tidak ada) -->
                <div class="position-relative">
                    <div class="glass-card p-2 p-md-4 text-center">
                        <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?q=80&w=800&auto=format&fit=crop" alt="Petani Modern" class="img-fluid rounded-4 shadow-sm" style="max-height: 400px; object-fit: cover; width: 100%;">
                        
                        <!-- Floating Badges -->
                        <div class="position-absolute glass-card px-4 py-3 rounded-4 shadow" style="bottom: -20px; left: -20px; animation: translateY 3s infinite alternate;">
                            <h4 class="fw-bold text-primary-green mb-0">+500</h4>
                            <span class="small text-muted fw-medium">Petani Tergabung</span>
                        </div>
                        <div class="position-absolute glass-card px-4 py-3 rounded-4 shadow" style="top: 20px; right: -20px; animation: translateY 3s infinite alternate-reverse;">
                            <i class="bi bi-shop fs-3 text-warning"></i>
                            <h6 class="fw-bold mb-0 mt-2">Marketplace Aktif</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h6 class="text-primary-green fw-bold">FITUR UNGGULAN</h6>
            <h2 class="fw-bold">Semua Kebutuhan Bertani dalam Satu Aplikasi</h2>
        </div>

        <div class="row g-4">
            <!-- Fitur 1: Penyakit -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card h-100 p-4 text-center border-0 bg-light">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-bug-fill fs-3 text-danger"></i>
                    </div>
                    <h5 class="fw-bold">Info Penyakit</h5>
                    <p class="text-muted small">Cari tahu gejala, penyebab, dan cara penanganan penyakit tanaman dengan cepat dan akurat.</p>
                </div>
            </div>

            <!-- Fitur 2: Laporan Tanam -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card h-100 p-4 text-center border-0 bg-light">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-clipboard2-data-fill fs-3 text-primary-green"></i>
                    </div>
                    <h5 class="fw-bold">Laporan Tanam</h5>
                    <p class="text-muted small">Catat dan pantau perkembangan lahan pertanian Anda mulai dari tanam hingga masa panen.</p>
                </div>
            </div>

            <!-- Fitur 3: Marketplace -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="glass-card h-100 p-4 text-center border-0 bg-light">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-shop-window fs-3 text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Marketplace</h5>
                    <p class="text-muted small">Jual hasil panen secara langsung ke pembeli tanpa perantara via chat WhatsApp.</p>
                </div>
            </div>

            <!-- Fitur 4: Edukasi -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="glass-card h-100 p-4 text-center border-0 bg-light">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-book-half fs-3 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Artikel Edukasi</h5>
                    <p class="text-muted small">Tingkatkan wawasan dengan membaca berbagai artikel dan teknik terbaru dalam bertani.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="py-5 position-relative" style="background: var(--primary-green);">
    <div class="container py-5 position-relative z-1">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8 text-white" data-aos="zoom-in">
                <h2 class="fw-bold mb-4">Siap untuk memajukan pertanian Anda?</h2>
                <p class="lead mb-5" style="opacity: 0.9;">Bergabunglah dengan ribuan petani sukses lainnya yang telah memanfaatkan teknologi digital untuk meningkatkan hasil panen dan pendapatan mereka.</p>
                <a href="<?php echo $base_url; ?>/auth/register.php" class="btn btn-accent btn-lg px-5 shadow"><i class="bi bi-rocket-takeoff me-2"></i> Daftar Gratis Sekarang</a>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>