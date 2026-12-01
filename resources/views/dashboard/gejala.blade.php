@extends('layout.dashboard')

@push('style')
  <!-- DataTables CSS -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
  <!-- Header -->
  <div class="dashboard-header">
    <h2>Daftar Gejala Kerusakan</h2>
    <p class="text-muted">Kelola data gejala.</p>
  </div>

  <!-- Stats Cards-->
  <div class="dashboard-stats">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card warning">
          <div class="stat-icon" style="background: var(--light-orange); color: var(--accent-orange);">
            <i class="fas fa-bug"></i>
          </div>
          <div class="stat-number">{{ $gejala->count() }}</div>
          <div class="stat-text">Total Gejala yang Diketahui</div>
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
              <h5 class="mb-0">Daftar Data Gejala</h5>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus me-2"></i>Tambah Data
              </button>
            </div>

            <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Kode Gejala</th>
                    <th>Deskripsi</th>
                    <th width="120">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($gejala as $index => $item)
                    <tr>
                      <td>{{ $index + 1 }}</td>
                      <td><strong>{{ $item->kode }}</strong></td>
                      <td>{{ $item->deskripsi }}</td>
                      <td>
                        <div class="action-buttons-compact">
                          <!-- Tombol Edit -->
                          <button class="btn btn-edit-icon" data-bs-toggle="modal" data-bs-target="#editDataModal"
                            data-id="{{ $item->id }}" data-kode="{{ $item->kode }}"
                            data-deskripsi="{{ $item->deskripsi }}" title="Edit Data">
                            <i class="fas fa-edit"></i>
                          </button>

                          <!-- Tombol Hapus -->
                          <button type="button" class="btn btn-delete-icon" data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal" data-id="{{ $item->id }}"
                            data-kode="{{ $item->kode }}" title="Hapus Data">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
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
          <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Gejala</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('gejala.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi Gejala</label>
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsikan gejala..."
                required></textarea>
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
          <h5 class="modal-title" id="editDataModalLabel">Edit Data Gejala</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editForm" action="{{ route('gejala.update', $item->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-body">
            <input type="hidden" id="edit_id" name="id">
            <div class="mb-3">
              <label for="edit_deskripsi" class="form-label">Deskripsi Gejala</label>
              <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" required></textarea>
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
          <p class="text-muted" id="deleteItemInfo">Kode: <strong id="deleteKode"></strong></p>
          <p class="text-muted">Data yang dihapus tidak dapat dikembalikan!</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <form id="deleteForm" method="POST" action="{{ route('gejala.destroy', $item->id) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ya, Hapus Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('script')
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#dataTable').DataTable({
        responsive: true,
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        }
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Handle tombol edit - PERBAIKAN: class yang benar adalah 'btn-edit-icon'
      const editButtons = document.querySelectorAll('.btn-edit-icon');

      editButtons.forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const kode = this.getAttribute('data-kode');
          const deskripsi = this.getAttribute('data-deskripsi');

          //   console.log('Edit data:', {
          //     id,
          //     kode,
          //     deskripsi
          //   }); // Debug log

          // Isi form edit
          document.getElementById('edit_id').value = id;
          document.getElementById('edit_deskripsi').value = deskripsi;

          // Set action form
          document.getElementById('editForm').action = "{{ url('gejala') }}/" + id;
        });
      });

      // Handle tombol hapus
      const deleteButtons = document.querySelectorAll('.btn-delete-icon');

      deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const kode = this.getAttribute('data-kode');

          // Isi informasi data yang akan dihapus
          document.getElementById('deleteKode').textContent = kode;

          // Set action form hapus
          document.getElementById('deleteForm').action = "{{ url('gejala') }}/" + id;
        });
      });

      // Reset form tambah ketika modal ditutup
      const tambahModal = document.getElementById('tambahDataModal');
      tambahModal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('kode').value = '';
        document.getElementById('deskripsi').value = '';
      });

      // Reset form edit ketika modal ditutup
      const editModal = document.getElementById('editDataModal');
      editModal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('edit_id').value = '';
        document.getElementById('edit_deskripsi').value = '';
      });

      // Reset form hapus ketika modal ditutup
      const deleteModal = document.getElementById('deleteConfirmModal');
      deleteModal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('deleteKode').textContent = '';
        document.getElementById('deleteForm').action = '';
      });
    });
  </script>
@endpush
