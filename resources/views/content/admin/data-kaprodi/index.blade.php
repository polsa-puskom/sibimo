@extends('layout.admin.data-kaprodi-admin')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Kaprodi</h2>
            <p class="text-muted">Kelola data Kaprodi disini</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Data Kaprodi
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
                                <label for="search" class="form-label mb-1">Cari nama dosen / prodi</label>
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Cari nama dosen / prodi">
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
                        Tambah Kaprodi
                    </button>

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
                                <th>Nama Dosen</th>
                                <th>Kaprodi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kaprodi as $index => $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="check-item" name="ids[]"
                                            value="{{ $item->id_kaprodi }}">
                                    </td>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->dosen->nama ?? '-' }}</td>
                                    <td>{{ $item->prodi->nama_prodi ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $item->id_kaprodi }}"
                                            data-id_dosen="{{ $item->id_dosen }}" data-id_prodi="{{ $item->id_prodi }}"
                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                            Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $item->id_kaprodi }}">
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
                <form method="POST" action="{{ route('admin.data-kaprodi.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Kaprodi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="id_dosen" class="form-label">Nama Dosen</label>
                                <select name="id_dosen" id="id_dosen" class="form-control" required>
                                    <option value="">-- Pilih Dosen --</option>
                                    @foreach ($dosen as $d)
                                        <option value="{{ $d->id_dosen }}">{{ $d->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="id_prodi" class="form-label">Program Studi</label>
                                <select name="id_prodi" id="id_prodi" class="form-control" required>
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach ($prodi as $p)
                                        <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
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
                            <h5 class="modal-title">Edit Kaprodi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_dosen" class="form-label">Nama Dosen</label>
                                <select name="id_dosen" id="edit_dosen" class="form-control" required>
                                    <option value="">-- Pilih Dosen --</option>
                                    @foreach ($dosen as $d)
                                        <option value="{{ $d->id_dosen }}">{{ $d->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_prodi" class="form-label">Program Studi</label>
                                <select name="id_prodi" id="edit_prodi" class="form-control" required>
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach ($prodi as $p)
                                        <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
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
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
    <script>
        // ============== MODAL EDIT ==============
        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const idDosen = button.getAttribute('data-id_dosen');
            const idProdi = button.getAttribute('data-id_prodi');

            // Update form fields
            document.getElementById('edit_dosen').value = idDosen;
            document.getElementById('edit_prodi').value = idProdi;

            // Update form action URL dengan route yang benar
            const form = document.getElementById('editForm');
            form.action = "{{ route('admin.data-kaprodi.update', ['id' => '__id__']) }}".replace('__id__', id);

            console.log('Form action set to: ', form.action);
        });

        // ============== MODAL HAPUS ==============
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('deleteForm');
            form.action = "{{ route('admin.data-kaprodi.destroy', '') }}/" + id; // Gunakan route name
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

                fetch('{{ route('admin.data-kaprodi.bulkDelete') }}', {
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
