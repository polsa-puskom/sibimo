@extends('layout.admin.data-prodi-admin')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Master Prodi</h2>
            <p class="text-muted">Kelola data program studi disini</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Data Prodi
            </div>
            {{-- ALERT --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <div class="d-flex justify-content-end">
                    <form method="GET" action="{{ url()->current() }}" class="w-100" style="max-width: 500px;">
                        <div class="row g-2 align-items-end justify-content-end">

                            <!-- Search -->
                            <div class="col-md-8">
                                <label for="search" class="form-label mb-1">Cari Nama / Kode</label>
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Cari Kode Prodi atau Nama">
                            </div>
                            <!-- Submit Button -->
                            <div class="col-md-4 d-grid">
                                <button type="submit" class="btn btn-primary-custom mt-1"><i
                                        class="bi bi-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <div class="g-2 align-items-end">
                    <!-- Tombol Buka Modal Tambah -->
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                        Tambah Prodi
                    </button>
                    <form method="POST" action="{{ route('admin.neo-feeder.sync-resource', 'prodi') }}" class="d-inline"
                        onsubmit="return confirm('Sinkronkan data program studi dari NEO Feeder?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-arrow-repeat"></i> Sinkron Prodi Feeder
                        </button>
                    </form>

                    <!-- Ganti button menjadi checkbox -->
                    <div class="btn btn-warning btn-sm">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label" for="selectAll">Pilih Semua</label>
                    </div>

                    <!-- Tombol Hapus -->
                    <button type="button" class="btn btn-danger btn-sm" id="btnDeleteSelected">
                        <i class='bx bx-trash'></i> Hapus
                    </button>
                </div>
            </div>

            <div class="card-body">
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll"> <!-- Centang Semua -->
                                </th>
                                <th>NO</th>
                                <th>Nama Prodi</th>
                                <th>Kode Prodi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($prodi as $index => $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="check-item" name="ids[]"
                                            value="{{ $item->id_prodi }}">
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_prodi }}</td>
                                    <td>{{ $item->kd_prodi }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal" data-id="{{ $item->id_prodi }}"
                                            data-nama="{{ $item->nama_prodi }}" data-kd="{{ $item->kd_prodi }}">
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $item->id_prodi }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        @if (request()->has('q'))
                                            Data tidak ditemukan
                                        @else
                                            Belum ada data Prodi.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        {{-- ===================== MODAL CREATE ===================== --}}
        <div class="modal fade" id="createModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.data-prodi.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Prodi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Nama Prodi</label>
                                <input type="text" class="form-control" name="nama_prodi"
                                    style="text-transform: uppercase;" required>
                            </div>
                            <div class="mb-3">
                                <label>Kode prodi</label>
                                <input type="text" class="form-control" name="kd_prodi"
                                    style="text-transform: uppercase;" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===================== MODAL EDIT ===================== --}}
        <div class="modal fade" id="editModal" tabindex="-1">
            <div class="modal-dialog">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Pegawai</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-3">
                                <label>Nama Prodi</label>
                                <input type="text" class="form-control" name="nama_prodi"
                                    style="text-transform: uppercase;" id="edit_nama_prodi" required>
                            </div>
                            <div class="mb-3">
                                <label>Kode Prodi</label>
                                <input type="text" class="form-control" name="kd_prodi"
                                    style="text-transform: uppercase;" id="edit_kd_prodi" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-warning">Update</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===================== MODAL HAPUS ===================== --}}
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Yakin ingin menghapus data Dosen ini?
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===================== MODAL RESET PASSWORD ===================== --}}
        <div class="modal fade" id="resetpasswordModal" tabindex="-1">
            <div class="modal-dialog">
                <form id="resetForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Reset Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Yakin ingin mereset password ini?
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Ya, Reset</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
    <script>
        // ============== MODAL EDIT ==============
        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const kode = button.getAttribute('data-kd');

            // Update form fields
            document.getElementById('edit_nama_prodi').value = nama;
            document.getElementById('edit_kd_prodi').value = kode;

            // Update form action URL dengan route yang benar
            const form = document.getElementById('editForm');
            form.action = "{{ route('admin.data-prodi.update', ['id' => '__id__']) }}".replace('__id__', id);

            console.log('Form action set to: ', form.action);
        });

        // ============== MODAL HAPUS ==============
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('deleteForm');
            form.action = "{{ route('admin.data-prodi.destroy', '') }}/" + id; // Gunakan route name
        });
    </script>

    <script>
        // Fungsi Centang Semua
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.check-item');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        document.getElementById('btnDeleteSelected').addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.check-item:checked'))
                .map(checkbox => checkbox.value);

            if (selectedIds.length === 0) {
                alert('Pilih data yang akan dihapus!');
                return;
            }

            if (confirm('Apakah Anda yakin?')) {
                // Kirim data sebagai FormData
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                selectedIds.forEach(id => formData.append('ids[]', id)); // Gunakan "ids[]" untuk array

                fetch('{{ route('admin.data-prodi.bulkDelete') }}', {
                        method: 'POST',
                        body: formData // Tidak perlu header 'Content-Type'
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Gagal menghapus: ' + data.message);
                        }
                    })
                    .catch(error => {
                        alert('Terjadi kesalahan: Cek konsol browser untuk detail.');
                        console.error('Error:', error);
                    });
            }
        });
    </script>
@endsection
