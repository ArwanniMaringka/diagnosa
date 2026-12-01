

<?php $__env->startSection('content'); ?>
  <!-- Dashboard Content -->
  <div class="dashboard-header">
    <h2>Selamat Datang di DiagnoComp</h2>
    <p class="text-muted">
      Sistem pendukung keputusan diagnosa kerusakan laptop dan komputer
    </p>
  </div>

  <!-- Stats Cards-->
  <div class="dashboard-stats">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card">
          <div class="stat-icon" style="background: var(--light-blue); color: var(--accent-blue);">
            <i class="fas fa-database"></i>
          </div>
          <div class="stat-number"><?php echo e($riwayat->count()); ?></div>
          <div class="stat-text">Total yang Didiagnosa</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card success">
          <div class="stat-icon" style="background: var(--light-green); color: var(--accent-green);">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-number"><?php echo e($riwayat->where('created_at', '>=', today()->startOfDay())->count()); ?></div>
          <div class="stat-text">Total Diagnosa Hari Ini</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card warning">
          <div class="stat-icon" style="background: var(--light-orange); color: var(--accent-orange);">
            <i class="fas fa-bug"></i>
          </div>
          <div class="stat-number"><?php echo e($gejala->count()); ?></div>
          <div class="stat-text">Total Gejala yang Diketahui</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card purple">
          <div class="stat-icon" style="background: var(--light-purple); color: var(--accent-purple);">
            <i class="fas fa-code-branch"></i>
          </div>
          <div class="stat-number"><?php echo e($rule->count()); ?></div>
          <div class="stat-text">Total Rule</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="recent-activity">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Aktivitas Terbaru</h5>
      
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $riwayats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col-auto">
              <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                style="width: 50px; height: 50px;">
                <i class="fas fa-stethoscope text-primary"></i>
              </div>
            </div>
            <div class="col">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <h6 class="card-title mb-0 fw-bold">
                  Diagnosa <?php echo e($riwayat->nama); ?>

                </h6>
                <span class="badge bg-secondary"><?php echo e($riwayat->kode); ?></span>
              </div>
              <p class="card-text text-muted small mb-2">
                <?php
                  $firstResult = explode("\n", $riwayat->hasil)[0] ?? 'Tidak ada hasil';
                  $firstResult = Str::limit($firstResult, 100);
                ?>
                <?php echo e($firstResult); ?>

              </p>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                  <i class="fas fa-clock me-1"></i>
                  <?php echo e($riwayat->created_at->diffForHumans()); ?>

                </small>
                <small class="text-muted">
                  <i class="fas fa-list-ul me-1"></i>
                  <?php echo e($riwayat->total_gejala); ?> gejala
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
          <div class="text-muted mb-3">
            <i class="fas fa-inbox fa-3x"></i>
          </div>
          <h6 class="text-muted mb-2">Belum Ada Aktivitas</h6>
          <p class="text-muted small mb-0">
            Tidak ada riwayat diagnosa yang tercatat
          </p>
        </div>
      </div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\diagnosa\resources\views/dashboard/dashboard.blade.php ENDPATH**/ ?>