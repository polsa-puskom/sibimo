@extends('layout.admin.data-mahasiswa-admin')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Master Mahasiswa</h2>
            <p class="text-muted">Kelola data mahasiswa disini</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Data Mahasiswa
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

                <form method="GET" action="{{ url()->current() }}">
                    <div class="row g-2 align-items-end">
                        <!-- Search -->
                        <div class="col-md-4">
                            <label for="search" class="form-label mb-1">Cari Nama / NIM</label>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Cari NIM atau Nama">
                        </div>

                        <!-- Filter Prodi -->
                        <div class="col-md-3">
                            <label for="prodi" class="form-label mb-1">Filter Prodi</label>
                            <select name="prodi" class="form-select">
                                <option value="">-- Semua Prodi --</option>
                                @foreach ($listProdi as $item)
                                    <option value="{{ $item->id_prodi }}"
                                        {{ request('prodi') == $item->id_prodi ? 'selected' : '' }}>
                                        {{ $item->nama_prodi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tahun Masuk -->
                        <div class="col-md-2">
                            <input type="number" name="tahun_masuk" value="{{ request('tahun_masuk') }}"
                                class="form-control" placeholder="Tahun Masuk">
                        </div>

                        <!-- Urutan NIM -->
                        <div class="col-md-2">
                            <select name="order" class="form-select">
                                <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Urut NIM ↑ ASC
                                </option>
                                <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Urut NIM ↓ DESC
                                </option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-primary-custom mt-1"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <div class="g-2 align-items-end">
                    <!-- Tombol Buka Modal Tambah -->
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                        Tambah Mahasiswa
                    </button>

                    <!-- Tombol Buka Modal Import -->
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#importModal">
                        <i class='bx bxs-file-import'></i> Import Data Mahasiswa
                    </button>
                    <form method="POST" action="{{ route('admin.neo-feeder.sync-resource', 'mahasiswa') }}" class="d-inline"
                        onsubmit="return confirm('Sinkronkan data mahasiswa aktif dari NEO Feeder?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-arrow-repeat"></i> Sinkron Mahasiswa Feeder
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
                                <th>No</th>
                                <th>Nim</th>
                                <th>Nama Mahasiswa</th>
                                <th>Prodi</th>
                                <th>Tahun Masuk</th>
                                <th>No Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="check-item" name="ids[]"
                                            value="{{ $item->id_mahasiswa }}">
                                    </td>
                                    <td>{{ $data->firstItem() + $index }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->nama_mahasiswa }}</td>
                                    <td>{{ $item->prodi->nama_prodi ?? '-' }}</td>
                                    <td>{{ $item->tahun_masuk }}</td>
                                    <td>{{ $item->no_telepon }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal" data-id="{{ $item->id_mahasiswa }}"
                                            data-nim="{{ $item->nim }}" data-nama="{{ $item->nama_mahasiswa }}"
                                            data-prodi="{{ $item->id_prodi }}" data-tahun-masuk="{{ $item->tahun_masuk }}"
                                            data-telepon="{{ $item->no_telepon }}">

                                            Edit
                                        </button>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#resetpasswordModal" data-id="{{ $item->id_mahasiswa }}">
                                            Reset Password
                                        </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $item->id_mahasiswa }}">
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
                                            Belum ada data mahasiswa.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        {{-- ===================== MODAL CREATE ===================== --}}
        <div class="modal fade" id="createModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.data-mahasiswa.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">

                            <div class="mb-3">
                                <label>Nim Mahasiswa</label>
                                <input type="text" class="form-control" name="nim" maxlength="8"
                                    oninput="validateDigit(this, 8)"required>
                            </div>
                            <div class="mb-3">
                                <label>Nama Mahasiswa</label>
                                <input type="text" class="form-control" name="nama_mahasiswa" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_prodi" class="form-label">Program Studi</label>
                                <select name="id_prodi" id="id_prodi" class="form-control" required>
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach ($listProdi as $p)
                                        <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="tahun_masuk">Tahun Masuk</label>
                                <input type="number" class="form-control" name="tahun_masuk" required>
                            </div>

                            <div class="mb-3">
                                <label>No Telepon</label>
                                <input type="text" class="form-control" name="no_telepon"
                                    placeholder="Contoh : 08XXXXXXXXXX" maxlength="13"
                                    oninput="validateTelepon(this)"required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" value="mahasiswa123"
                                    readonly>
                            </div>
                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" class="form-control" name="password_confirmation"
                                    value="mahasiswa123" readonly>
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

        <!-- Modal Import -->
        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg rounded-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Data Mahasiswa</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.data-mahasiswa.import') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="file" class="form-label">Pilih File Excel</label>
                                <input type="file" name="file" id="file" class="form-control"
                                    accept=".xlsx,.xls" required>
                                <small class="text-muted">Format yang diterima: .xlsx, .xls</small>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <a href="{{ asset('template_import/import_mahasiswa.xlsx') }}"
                                class="btn btn-outline-primary" download>
                                <i class="bx bx-download"></i> Download Template
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-upload"></i> Import Data
                            </button>
                        </div>
                    </form>
                </div>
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
                            <h5 class="modal-title">Edit Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-3">
                                <label>Nim Mahasiswa</label>
                                <input type="text" class="form-control" name="nim" id="edit_nim" maxlength="8"
                                    oninput="validateDigit(this, 8)">
                            </div>
                            <div class="mb-3">
                                <label>Nama Mahasiswa</label>
                                <input type="text" class="form-control" name="nama_mahasiswa" id="edit_nama">
                            </div>
                            <div class="mb-3">
                                <label for="edit_prodi" class="form-label">Program Studi</label>
                                <select name="id_prodi" id="edit_prodi" class="form-control" required>
                                    <option value="">-- Pilih Prodi --</option>
                                    @foreach ($listProdi as $p)
                                        <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Tahun Masuk</label>
                                <input type="number" class="form-control" name="tahun_masuk" id="edit_tahun_masuk">
                            </div>
                            <div class="mb-3">
                                <label>No Telepon</label>
                                <input type="text" class="form-control" name="no_telepon" id="edit_telepon"
                                    placeholder="Contoh : 08XXXXXXXXXX" maxlength="13" oninput="validateTelepon(this)">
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
                            Yakin ingin menghapus data mahasiswa ini?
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
            const nim = button.getAttribute('data-nim');
            const nama = button.getAttribute('data-nama');
            const prodi = button.getAttribute('data-prodi');
            const tahun_masuk = button.getAttribute('data-tahun-masuk');
            const telepon = button.getAttribute('data-telepon');


            // Update form fields
            document.getElementById('edit_nim').value = nim;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_prodi').value = prodi;
            document.getElementById('edit_tahun_masuk').value = tahun_masuk;
            document.getElementById('edit_telepon').value = telepon;

            // Update form action URL dengan route yang benar
            const form = document.getElementById('editForm');
            form.action = "{{ route('admin.data-mahasiswa.update', ['id' => '__id__']) }}".replace('__id__',
                id); // Gunakan route name
        });

        // ============== MODAL HAPUS ==============
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('deleteForm');
            form.action = "{{ route('admin.data-mahasiswa.destroy', '') }}/" + id; // Gunakan route name
        });

        // ============== MODAL RESET PASSWORD ==============
        const resetpasswordModal = document.getElementById('resetpasswordModal');
        resetpasswordModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('resetForm');
            form.action = "{{ route('admin.data-mahasiswa.resetPassword', ':id') }}".replace(':id', id);

        });

        function validateDigit(input, expectedLength) {
            input.value = input.value.replace(/\D/g, ''); // hanya angka
            if (input.value.length < expectedLength) {
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }

            // opsional: mencegah input lebih panjang (redundan dgn maxlength)
            if (input.value.length > expectedLength) {
                input.value = input.value.slice(0, expectedLength);
            }
        }

        function validateTelepon(input) {
            input.value = input.value.replace(/\D/g, ''); // hanya angka
            const length = input.value.length;

            if (length < 11) {
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }

            if (length > 13) {
                input.value = input.value.slice(0, 13);
            }
        }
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
                .map(checkbox => parseInt(checkbox.value)); // Konversi ke integer

            if (selectedIds.length === 0) {
                alert('Pilih data yang akan dihapus!');
                return;
            }

            if (confirm('Apakah Anda yakin?')) {
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                selectedIds.forEach(id => formData.append('ids[]', id));

                fetch('{{ route('admin.data-mahasiswa.bulkDelete') }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        // Handle response non-JSON (misal error 500 HTML)
                        if (!response.headers.get('content-type')?.includes('application/json')) {
                            throw new Error('Response bukan JSON');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Gagal: ' + data.message);
                        }
                    })
                    .catch(error => {
                        alert('Error! Cek konsol untuk detail.');
                        console.error('Error:', error);
                    });
            }
        });
    </script>
@endsection
