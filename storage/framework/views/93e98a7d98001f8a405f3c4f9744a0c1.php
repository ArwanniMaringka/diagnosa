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
  <title>DiagnoComp - Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="/assets/css/style2.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <h3><i class="fas fa-laptop-medical me-2"></i>Diagno<span class="red-accent">Comp</span></h3>
        <p class="mb-0">Masuk ke akun Anda</p>
      </div>
      <div class="login-body">
        <form id="login-form" action="<?php echo e(url('/login')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="mb-3">
            <label for="email" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="email" placeholder="Masukan Username"
              required />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password"
              required />
          </div>
          <button type="submit" class="login-btn">Masuk</button>
        </form>
        <!-- Footer -->

        <div class="login-footer">
          <a href="<?php echo e(url('/')); ?>" class="back-to-home">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
          </a>
        </div>
      </div>
    </div>
  </div>
</body>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="/assets/js/script2.js"></script>
<script src="/assets/js/alert.js"></script>

</html>
<?php /**PATH C:\laragon\www\diagnosa\resources\views/login/login.blade.php ENDPATH**/ ?>