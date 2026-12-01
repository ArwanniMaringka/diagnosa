

<?php $__env->startPush('style'); ?>
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .select2-container--default .select2-selection--multiple {
      border: 1px solid #ced4da;
      border-radius: 0.375rem;
      min-height: 120px;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
      border-color: #86b7fe;
      outline: 0;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .diagnosa-card {
      border: none;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      border-radius: 1rem;
    }

    .gejala-list {
      max-height: 300px;
      overflow-y: auto;
    }

    .result-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 1rem;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <!-- Header -->
  <div class="dashboard-header">
    <h2>Diagnosa Penyakit</h2>
    <p class="text-muted">Pilih gejala yang dialami untuk mendapatkan diagnosa.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card diagnosa-card">
        <div class="card-body p-4">
          <form id="diagnosaForm" action="<?php echo e(route('diagnosa.process')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
              <label for="gejala" class="form-label h5">
                <i class="fas fa-clipboard-list me-2"></i>Pilih Gejala yang Dialami
              </label>
              <select class="form-control select2-multiple" id="gejala" name="gejala[]" multiple="multiple" required>
                <?php $__currentLoopData = $gejala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($item->kode); ?>"><?php echo e($item->kode); ?> - <?php echo e($item->deskripsi); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <small class="form-text text-muted">
                Pilih semua gejala yang sesuai dengan kondisi yang dialami. Semakin banyak gejala yang dipilih, semakin
                akurat diagnosanya.
              </small>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                <i class="fas fa-search me-2"></i>Proses Diagnosa
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Hasil Diagnosa -->
      <div id="hasilDiagnosa" class="mt-4" style="display: none;">
        <div class="card result-card">
          <div class="card-body p-4">
            <div class="text-center mb-3">
              <i class="fas fa-stethoscope fa-3x mb-3"></i>
              <h3 class="card-title">Hasil Diagnosa</h3>
            </div>

            <div id="diagnosaContent">
              <!-- Hasil akan dimuat di sini -->
            </div>

            <div class="text-center mt-4">
              <button class="btn btn-light" onclick="resetDiagnosa()">
                <i class="fas fa-redo me-2"></i>Diagnosa Baru
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
      // Inisialisasi Select2
      $('#gejala').select2({
        placeholder: "Pilih gejala...",
        allowClear: true,
        width: '100%',
        closeOnSelect: false
      });

      // Handle form submission
      $('#diagnosaForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const selectedGejala = $('#gejala').val();

        if (!selectedGejala || selectedGejala.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Peringatan',
            text: 'Silakan pilih minimal satu gejala!',
            confirmButtonColor: '#3085d6'
          });
          return;
        }

        // Tampilkan loading
        Swal.fire({
          title: 'Memproses Diagnosa',
          text: 'Sedang menganalisis gejala yang dipilih...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        // Kirim request AJAX
        $.ajax({
          url: $(this).attr('action'),
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            Swal.close();

            if (response.success) {
              tampilkanHasil(response);
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: response.message || 'Gagal memproses diagnosa',
                confirmButtonColor: '#3085d6'
              });
            }
          },
          error: function(xhr) {
            Swal.close();

            let errorMessage = 'Terjadi kesalahan saat memproses diagnosa';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }

            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: errorMessage,
              confirmButtonColor: '#3085d6'
            });
          }
        });
      });
    });

    function tampilkanHasil(response) {
      const hasilDiv = $('#hasilDiagnosa');
      const contentDiv = $('#diagnosaContent');

      let html = '';

      if (response.hasil && response.hasil.length > 0) {
        html += `
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Diagnosa berhasil!</strong> Ditemukan ${response.hasil.length} hasil yang sesuai.
          </div>
        `;

        response.hasil.forEach((hasil, index) => {
          html += `
            <div class="hasil-item mb-4 p-3 bg-white bg-opacity-10 rounded">
              <h5 class="mb-3">
                <i class="fas fa-file-medical me-2"></i>Hasil ${index + 1}
              </h5>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-2">
                    <strong><i class="fas fa-tag me-2"></i>Kode Rule:</strong>
                    <span class="badge bg-light text-dark ms-2">${hasil.kode}</span>
                  </div>
                  <div class="mb-2">
                    <strong><i class="fas fa-list me-2"></i>Gejala Terdeteksi:</strong>
                    <div class="mt-1">${hasil.gejala_terdeteksi}</div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <strong><i class="fas fa-comment me-2"></i>Keterangan:</strong>
                    <p class="mt-1 mb-2">${hasil.keterangan}</p>
                  </div>
                  <div class="mb-2">
                    <strong><i class="fas fa-lightbulb me-2"></i>Solusi:</strong>
                    <p class="mt-1 mb-0">${hasil.solusi}</p>
                  </div>
                </div>
              </div>
            </div>
          `;
        });
      } else {
        html = `
          <div class="text-center">
            <i class="fas fa-search fa-3x mb-3"></i>
            <h4>Tidak Ditemukan Diagnosa</h4>
            <p class="mb-0">Tidak ada rule yang sesuai dengan gejala yang dipilih.</p>
            <p>Silakan coba dengan kombinasi gejala lainnya.</p>
          </div>
        `;
      }

      contentDiv.html(html);
      hasilDiv.show();

      // Scroll ke hasil
      $('html, body').animate({
        scrollTop: hasilDiv.offset().top - 100
      }, 1000);
    }

    function resetDiagnosa() {
      $('#gejala').val(null).trigger('change');
      $('#hasilDiagnosa').hide();
      $('#diagnosaForm')[0].reset();

      // Scroll ke form
      $('html, body').animate({
        scrollTop: $('#diagnosaForm').offset().top - 100
      }, 1000);
    }
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\diagnosa\resources\views/dashboard/diagnosa.blade.php ENDPATH**/ ?>