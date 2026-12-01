<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php if(session('success')): ?>
        <meta name="success-message" content="<?php echo e(session('success')); ?>">
    <?php endif; ?>
    <?php if(session('error')): ?>
        <meta name="error-message" content="<?php echo e(session('error')); ?>">
    <?php endif; ?>
    <title>
        DiagnoComp - Sistem Pendukung Keputusan Diagnosa Kerusakan Laptop &
        Komputer
    </title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <?php echo $__env->yieldPushContent('style'); ?>
    <link rel="stylesheet" href="/assets/css/style2.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-laptop-medical me-2"></i>Diagno<span class="red-accent">Comp</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#diagnosa-section">Diagnosa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#problems">Masalah</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <h4 class="footer-title">
                        <i class="fas fa-laptop-medical me-2"></i>Diagno<span class="red-accent">Comp</span>
                    </h4>
                    <p>
                        Sistem pendukung keputusan untuk diagnosa kerusakan laptop dan
                        komputer dengan akurasi tinggi dan solusi terpercaya.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="footer-title">Tautan Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#how-it-works">Cara Kerja</a></li>
                        <li><a href="#diagnosa-section">Diagnosa</a></li>
                        <li><a href="#problems">Masalah</a></li>
                    </ul>
                </div>
                <div class="col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <!-- <h4 class="footer-title">Kategori Masalah</h4>
            <ul class="footer-links">
              <li><a href="#">Masalah Hardware</a></li>
              <li><a href="#">Masalah Software</a></li>
              <li><a href="#">Masalah Jaringan</a></li>
              <li><a href="#">Masalah Daya</a></li>
              <li><a href="#">Masalah Performa</a></li>
            </ul> -->
                </div>
                <div class="col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <h4 class="footer-title">Kontak Kami</h4>
                    <ul class="footer-links">
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i> Tomohon, Indonesia
                        </li>
                        <li><i class="fas fa-phone me-2"></i> +6285823404770</li>
                        <li><i class="fas fa-envelope me-2"></i> pvretech@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 PVRE Tech. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="/assets/js/script2.js"></script>
    <script src="/assets/js/alert.js"></script>
    <?php echo $__env->yieldPushContent('script'); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\diagnosa\resources\views/layout/main.blade.php ENDPATH**/ ?>