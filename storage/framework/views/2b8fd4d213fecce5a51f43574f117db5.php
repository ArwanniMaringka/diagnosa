

<?php $__env->startPush('style'); ?>
  <!-- DataTables CSS -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .select2-container--default .select2-selection--multiple {
      border: 1px solid #ced4da;
      border-radius: 0.375rem;
      min-height: 38px;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
      border-color: #86b7fe;
      outline: 0;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    /* Pastikan Select2 terlihat di modal */
    .select2-container {
      z-index: 1060;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <!-- Header -->
  <div class="dashboard-header">
    <h2>Daftar Rule</h2>
    <p class="text-muted">Kelola data rule.</p>
  </div>

  <!-- Stats Cards-->
  <div class="dashboard-stats">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card warning">
          <div class="stat-icon" style="background: var(--light-orange); color: var(--accent-orange);">
            <i class="fas fa-code-branch"></i>
          </div>
          <div class="stat-number"><?php echo e($rules->count()); ?></div>
          <div class="stat-text">Total Rule yang Diketahui</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Datatables -->
  <div class="card m-4">
    <div class="card-body">
      <div class="row mt-1">
        <div class="col-12">
          <div class="filter-panel p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">Daftar Data Rule</h5>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus me-2"></i>Tambah Data
              </button>
            </div>

            <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Gejala Dibutuhkan</th>
                    <th>Keterangan</th>
                    <th>Solusi</th>
                    <th width="120">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $rules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($index + 1); ?></td>
                      <td><?php echo e($item->gejala_dibutuhkan); ?></td>
                      <td><?php echo e($item->keterangan); ?></td>
                      <td><?php echo e($item->solusi); ?></td>
                      <td>
                        <div class="action-buttons-compact">
                          <!-- Tombol Edit -->
                          <button class="btn btn-edit-icon" data-bs-toggle="modal" data-bs-target="#editDataModal"
                            data-id="<?php echo e($item->id); ?>" data-gejala_dibutuhkan="<?php echo e($item->gejala_dibutuhkan); ?>"
                            data-keterangan="<?php echo e($item->keterangan); ?>" data-solusi="<?php echo e($item->solusi); ?>" title="Edit Data">
                            <i class="fas fa-edit"></i>
                          </button>

                          <!-- Tombol Hapus -->
                          <button type="button" class="btn btn-delete-icon" data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal" data-id="<?php echo e($item->id); ?>"
                            data-keterangan="<?php echo e($item->keterangan); ?>" title="Hapus Data">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Data -->
  <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Rule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('rule.store')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-body">
            <div class="mb-3">
              <label for="gejala_dibutuhkan" class="form-label">Gejala Dibutuhkan</label>
              <select class="form-control select2-multiple" id="gejala_dibutuhkan" name="gejala_dibutuhkan[]"
                multiple="multiple" required>
                <?php $__currentLoopData = $gejala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gejalaItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($gejalaItem->kode); ?>"><?php echo e($gejalaItem->kode); ?> - <?php echo e($gejalaItem->deskripsi); ?>

                  </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <small class="form-text text-muted">Pilih satu atau lebih gejala yang dibutuhkan</small>
            </div>
            <div class="mb-3">
              <label for="keterangan" class="form-label">Keterangan</label>
              <textarea class="form-control" id="keterangan" name="keterangan" rows="2"
                placeholder="Masukkan keterangan rule..." required></textarea>
            </div>
            <div class="mb-3">
              <label for="solusi" class="form-label">Solusi</label>
              <textarea class="form-control" id="solusi" name="solusi" rows="3"
                placeholder="Masukkan solusi untuk rule ini..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edit Data -->
  <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editDataModalLabel">Edit Data Rule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editForm" method="POST" action="<?php echo e(route('rule.edit', $item->id)); ?>">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>
          <div class="modal-body">
            <input type="hidden" id="edit_id" name="id">
            <div class="mb-3">
              <label for="edit_gejala_dibutuhkan" class="form-label">Gejala Dibutuhkan</label>
              <select class="form-control select2-multiple" id="edit_gejala_dibutuhkan" name="gejala_dibutuhkan[]"
                multiple="multiple" required>
                <?php $__currentLoopData = $gejala; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gejalaItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($gejalaItem->kode); ?>"><?php echo e($gejalaItem->kode); ?> - <?php echo e($gejalaItem->deskripsi); ?>

                  </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <small class="form-text text-muted">Pilih satu atau lebih gejala yang dibutuhkan</small>
            </div>
            <div class="mb-3">
              <label for="edit_keterangan" class="form-label">Keterangan</label>
              <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="2" required></textarea>
            </div>
            <div class="mb-3">
              <label for="edit_solusi" class="form-label">Solusi</label>
              <textarea class="form-control" id="edit_solusi" name="solusi" rows="3" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Update Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteConfirmModalLabel">
            <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
          <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
          <h5>Apakah Anda yakin ingin menghapus data ini?</h5>
          <p class="text-muted" id="deleteItemInfo">Keterangan: <strong id="deleteKeterangan"></strong></p>
          <p class="text-muted">Data yang dihapus tidak dapat dikembalikan!</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <form id="deleteForm" method="POST" action="<?php echo e(route('rule.destroy', $item->id)); ?>" class="d-inline">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger">Ya, Hapus Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    $(document).ready(function() {
      // Inisialisasi DataTables
      $('#dataTable').DataTable({
        responsive: true,
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        }
      });

      // Inisialisasi Select2 untuk modal tambah
      $('#gejala_dibutuhkan').select2({
        placeholder: "Pilih gejala...",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#tambahDataModal')
      });

      // Inisialisasi Select2 untuk modal edit
      $('#edit_gejala_dibutuhkan').select2({
        placeholder: "Pilih gejala...",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#editDataModal')
      });

      // Reset Select2 ketika modal tambah ditutup
      $('#tambahDataModal').on('hidden.bs.modal', function() {
        $('#gejala_dibutuhkan').val(null).trigger('change');
        $('#keterangan').val('');
        $('#solusi').val('');
      });

      // Reset Select2 ketika modal edit ditutup
      $('#editDataModal').on('hidden.bs.modal', function() {
        $('#edit_gejala_dibutuhkan').val(null).trigger('change');
        $('#edit_keterangan').val('');
        $('#edit_solusi').val('');
      });
    });

    // Handle tombol edit
    document.addEventListener('DOMContentLoaded', function() {
      const editButtons = document.querySelectorAll('.btn-edit-icon');

      editButtons.forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const gejala_dibutuhkan = this.getAttribute('data-gejala_dibutuhkan');
          const keterangan = this.getAttribute('data-keterangan');
          const solusi = this.getAttribute('data-solusi');

          console.log('Data gejala:', gejala_dibutuhkan); // Debug

          // Isi form edit
          document.getElementById('edit_id').value = id;
          document.getElementById('edit_keterangan').value = keterangan;
          document.getElementById('edit_solusi').value = solusi;

          // Set action form
          document.getElementById('editForm').action = "<?php echo e(url('rule')); ?>/" + id;

          // Set gejala yang dipilih
          if (gejala_dibutuhkan) {
            try {
              // Coba parse sebagai JSON jika disimpan sebagai array
              let gejalaArray;
              try {
                gejalaArray = JSON.parse(gejala_dibutuhkan);
              } catch (e) {
                // Jika bukan JSON, split berdasarkan koma
                gejalaArray = gejala_dibutuhkan.split(',').map(item => item.trim());
              }

              console.log('Gejala array:', gejalaArray); // Debug

              // Set nilai Select2
              $('#edit_gejala_dibutuhkan').val(gejalaArray).trigger('change');
            } catch (error) {
              console.error('Error parsing gejala:', error);
            }
          }
        });
      });

      // Handle tombol hapus
      const deleteButtons = document.querySelectorAll('.btn-delete-icon');

      deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const keterangan = this.getAttribute('data-keterangan');

          // Isi informasi data yang akan dihapus
          document.getElementById('deleteKeterangan').textContent = keterangan;

          // Set action form hapus
          document.getElementById('deleteForm').action = "<?php echo e(url('rule')); ?>/" + id;
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\diagnosa\resources\views/dashboard/rule.blade.php ENDPATH**/ ?>