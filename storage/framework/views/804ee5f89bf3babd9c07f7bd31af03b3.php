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

        /* HASIL DIAGNOSA STYLES - PERBAIKAN */
        .result-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 1rem;
            border: none;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2);
            color: white !important;
        }

        .result-container * {
            color: white !important;
        }

        .result-container .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .result-container .bg-light {
            background: rgba(255, 255, 255, 0.9) !important;
        }

        .result-container .text-dark {
            color: #333 !important;
        }

        .result-container .alert-success {
            background: rgba(255, 255, 255, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
        }

        .result-container .card {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            backdrop-filter: blur(10px);
        }

        .result-container .border-white-50 {
            border-color: rgba(255, 255, 255, 0.5) !important;
        }

        .result-container .btn-light {
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: #333 !important;
        }

        .result-container .btn-light:hover {
            background: white !important;
            color: #333 !important;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right">
                    <h1 class="hero-title">
                        Diagnosa Kerusakan Laptop & Komputer dengan
                        <span class="red-accent">Mudah</span>
                    </h1>
                    <p class="hero-subtitle">
                        Sistem pendukung keputusan untuk membantu Anda mengidentifikasi
                        masalah pada perangkat komputer dan laptop dengan cepat dan
                        akurat.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#diagnosa-section" class="btn btn-danger-custom">Mulai Diagnosa Sekarang</a>
                        <a href="#how-it-works" class="btn btn-outline-custom">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <img src="https://cdn.pixabay.com/photo/2018/05/18/15/30/web-design-3411373_1280.jpg"
                        alt="Diagnosa Laptop" class="img-fluid rounded-3 shadow-lg" />
                </div>
            </div>
        </div>
    </section>



    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title section-title-red">Cara Kerja Sistem</h2>
                    <p class="text-muted">
                        Hanya dalam 4 langkah mudah, dapatkan diagnosa untuk masalah
                        perangkat Anda
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Pilih Perangkat</h4>
                        <p class="text-muted">
                            Tentukan jenis perangkat yang akan didiagnosa, apakah laptop
                            atau komputer desktop.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Deskripsikan Gejala</h4>
                        <p class="text-muted">
                            Jelaskan gejala yang dialami oleh perangkat Anda melalui
                            serangkaian pertanyaan terstruktur.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Analisis Sistem</h4>
                        <p class="text-muted">
                            Sistem kami menganalisis gejala menggunakan basis pengetahuan
                            ahli untuk menentukan masalah.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h4>Dapatkan Solusi</h4>
                        <p class="text-muted">
                            Terima diagnosa dan rekomendasi solusi perbaikan yang dapat Anda
                            lakukan sendiri atau dengan bantuan teknisi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Diagnosa Section -->
    <section class="diagnosa-section" id="diagnosa-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5 text-white" data-aos="fade-up">
                    <h2 class="section-title section-title-green">
                        Diagnosa <span class="green-accent">Kerusakan</span>
                    </h2>
                    <p class="text-white">
                        Jelaskan gejala yang dialami perangkat Anda untuk mendapatkan
                        diagnosa yang akurat
                    </p>
                </div>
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
                                    <select class="form-control select2-multiple" id="gejala" name="gejala[]"
                                        multiple="multiple" required>
                                        <?php $__currentLoopData = $gejala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->kode); ?>"><?php echo e($item->kode); ?> -
                                                <?php echo e($item->deskripsi); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <small class="form-text text-muted">
                                        Pilih semua gejala yang sesuai dengan kondisi yang dialami. Semakin banyak gejala
                                        yang dipilih,
                                        semakin akurat diagnosanya.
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
                        <div class="result-container p-4">
                            <div class="text-center mb-4">
                                <div class="mb-3">
                                    <i class="fas fa-stethoscope fa-3x"></i>
                                </div>
                                <h3 class="mb-2">Hasil Diagnosa</h3>
                                <p class="mb-0 opacity-75">Berikut adalah hasil analisis dari gejala yang Anda pilih</p>
                            </div>

                            <div id="diagnosaContent">
                                <!-- Hasil akan dimuat di sini -->
                            </div>

                            <div class="text-center mt-4 pt-3 border-top border-white-50">
                                <button class="btn btn-light btn-lg" onclick="resetDiagnosa()">
                                    <i class="fas fa-redo me-2"></i>Diagnosa Baru
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5" id="features">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">
                        Fitur Unggulan <span class="red-accent">DiagnoComp</span>
                    </h2>
                    <p class="text-muted">
                        Solusi lengkap untuk diagnosa masalah laptop dan komputer
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h4 class="feature-title">Sistem Pendukung Keputusan</h4>
                        <p class="text-muted">
                            Menggunakan algoritma cerdas untuk menganalisis gejala dan
                            memberikan diagnosa yang akurat berdasarkan pengetahuan ahli.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="feature-title">Diagnosa Cepat</h4>
                        <p class="text-muted">
                            Hanya dalam beberapa langkah, identifikasi masalah perangkat
                            Anda dengan cepat tanpa perlu pengetahuan teknis mendalam.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4 class="feature-title">Solusi Perbaikan</h4>
                        <p class="text-muted">
                            Tidak hanya diagnosa, kami juga memberikan rekomendasi solusi
                            perbaikan dan perawatan untuk masalah yang teridentifikasi.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <h4 class="feature-title">Basis Data Lengkap</h4>
                        <p class="text-muted">
                            Database masalah dan solusi yang terus diperbarui mencakup
                            berbagai merek dan model laptop serta komputer.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="feature-title">Akses Mudah</h4>
                        <p class="text-muted">
                            Dapat diakses dari berbagai perangkat termasuk smartphone,
                            tablet, dan desktop dengan antarmuka yang responsif.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Problem Categories Section -->
    <section class="diagnosa-section py-5" id="problems">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title section-title-green text-white">
                        Kategori Masalah yang Dapat
                        <span class="green-accent">Didiagnosa</span>
                    </h2>
                    <p class="text-white">
                        Kami dapat membantu mengidentifikasi berbagai jenis masalah pada
                        perangkat Anda
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <h4>Masalah Hardware</h4>
                        <p class="text-muted">
                            Diagnosa masalah terkait komponen fisik seperti RAM, hard drive,
                            motherboard, processor, dan komponen lainnya.
                        </p>
                        <ul class="text-muted">
                            <li>Komputer tidak menyala</li>
                            <li>Overheating</li>
                            <li>Blue screen</li>
                            <li>Masalah kipas</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h4>Masalah Software</h4>
                        <p class="text-muted">
                            Identifikasi masalah sistem operasi, driver, aplikasi, dan
                            konflik perangkat lunak lainnya.
                        </p>
                        <ul class="text-muted">
                            <li>Windows error</li>
                            <li>Aplikasi crash</li>
                            <li>Driver issues</li>
                            <li>Virus & malware</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-wifi"></i>
                        </div>
                        <h4>Masalah Jaringan & Konektivitas</h4>
                        <p class="text-muted">
                            Temukan solusi untuk masalah koneksi internet, WiFi, Bluetooth,
                            dan periferal.
                        </p>
                        <ul class="text-muted">
                            <li>WiFi tidak terhubung</li>
                            <li>Internet lambat</li>
                            <li>Masalah koneksi USB</li>
                            <li>Printer tidak terdeteksi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-battery-quarter"></i>
                        </div>
                        <h4>Masalah Daya & Baterai</h4>
                        <p class="text-muted">
                            Diagnosa masalah pengisian daya, baterai lemah, dan konsumsi
                            daya tidak normal.
                        </p>
                        <ul class="text-muted">
                            <li>Baterai tidak terisi</li>
                            <li>Laptop cepat mati</li>
                            <li>Adaptor tidak bekerja</li>
                            <li>Konsumsi daya tinggi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h4>Masalah Performa</h4>
                        <p class="text-muted">
                            Analisis dan optimasi untuk masalah kinerja seperti komputer
                            lambat, lag, dan freeze.
                        </p>
                        <ul class="text-muted">
                            <li>Komputer lambat</li>
                            <li>Game lag</li>
                            <li>Boot time lama</li>
                            <li>Aplikasi berat</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="problem-category">
                        <div class="problem-icon">
                            <i class="fas fa-volume-up"></i>
                        </div>
                        <h4>Masalah Audio & Visual</h4>
                        <p class="text-muted">
                            Selesaikan masalah terkait suara, display, grafis, dan komponen
                            multimedia.
                        </p>
                        <ul class="text-muted">
                            <li>Tidak ada suara</li>
                            <li>Layar blank</li>
                            <li>Grafis corrupt</li>
                            <li>Resolusi monitor</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
                placeholder: "Pilih Gejala...",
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
          <div class="alert alert-success border-0 mb-4">
            <div class="d-flex align-items-center">
              <i class="fas fa-check-circle fa-lg me-3"></i>
              <div>
                <h5 class="alert-heading mb-1">Diagnosa Berhasil!</h5>
                <p class="mb-0">Ditemukan ${response.hasil.length} hasil yang sesuai dengan gejala yang dipilih.</p>
              </div>
            </div>
          </div>
        `;

                response.hasil.forEach((hasil, index) => {
                    // Tentukan badge berdasarkan persentase
                    let badgeClass = 'bg-warning text-dark';
                    if (hasil.persentase >= 90) {
                        badgeClass = 'bg-success';
                    } else if (hasil.persentase >= 70) {
                        badgeClass = 'bg-primary';
                    }

                    html += `
            <div class="hasil-item mb-4 p-3 rounded">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="mb-0 fw-bold">
                  <i class="fas fa-file-medical me-2"></i>Hasil ${index + 1}
                </h5>
                <span class="badge ${badgeClass} fs-6">${hasil.persentase}% Kecocokan</span>
              </div>

              <div class="row g-3">
                <div class="col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h6 class="card-title fw-bold">
                        <i class="fas fa-tag me-2"></i>Informasi Rule
                      </h6>
                      <div class="mb-2">
                        <strong>Kode Rule:</strong>
                        <span class="badge bg-light text-dark ms-2">${hasil.kode}</span>
                      </div>
                      <div class="mb-2">
                        <strong>Gejala Cocok:</strong>
                        <span class="ms-2">${hasil.gejala_cocok} dari ${hasil.total_gejala_dibutuhkan}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h6 class="card-title fw-bold">
                        <i class="fas fa-comment me-2"></i>Keterangan
                      </h6>
                      <p class="mb-0">${hasil.keterangan}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mt-3">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <h6 class="card-title fw-bold">
                        <i class="fas fa-lightbulb me-2"></i>Solusi
                      </h6>
                      <p class="mb-0">${hasil.solusi}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mt-3">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <h6 class="card-title fw-bold">
                        <i class="fas fa-list me-2"></i>Detail Gejala
                      </h6>
                      <div class="small">${hasil.gejala_terdeteksi}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          `;
                });
            } else {
                html = `
          <div class="text-center py-4">
            <div class="mb-3">
              <i class="fas fa-search fa-3x opacity-75"></i>
            </div>
            <h4 class="mb-3">Tidak Ditemukan Diagnosa</h4>
            <p class="opacity-75 mb-3">Tidak ada rule yang sesuai dengan gejala yang dipilih.</p>
            <p class="opacity-75">Silakan coba dengan kombinasi gejala lainnya atau periksa kembali gejala yang dialami.</p>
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
                scrollTop: $('#diagnosa-section').offset().top - 100
            }, 1000);
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\diagnosa\resources\views/main/main.blade.php ENDPATH**/ ?>