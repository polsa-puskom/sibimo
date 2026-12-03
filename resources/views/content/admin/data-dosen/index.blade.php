@extends('layout.admin.data-dosen-admin')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Master Dosen</h2>
            <p class="text-muted">Kelola data dosen disini</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Data Dosen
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
                                <label for="search" class="form-label mb-1">Cari Nama / NUPTK</label>
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Cari NUPTK atau Nama">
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
                        Tambah Dosen
                    </button>

                    <!-- Tombol Buka Modal Import -->
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#importModal">
                        <i class='bx bxs-file-import'></i> Import Data Dosen
                    </button>
                    <form method="POST" action="{{ route('admin.neo-feeder.sync-resource', 'dosen') }}" class="d-inline"
                        onsubmit="return confirm('Sinkronkan data dosen aktif dari NEO Feeder?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-arrow-repeat"></i> Sinkron Dosen Feeder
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
                                <th>NUPTK</th>
                                <th>Nama Dosen</th>
                                <th>Email</th>
                                <th>No Telepon</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="check-item" name="ids[]"
                                            value="{{ $item->id_dosen }}">
                                    </td>
                                    <td>{{ $data->firstItem() + $index }}</td>
                                    <td>{{ $item->nuptk }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->no_telepon }}</td>
                                    <td>
                                        @foreach ($item->roles as $role)
                                            <span class="badge bg-info text-dark">{{ $role->role }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editModal" data-id="{{ $item->id_dosen }}"
                                            data-nuptk="{{ $item->nuptk }}" data-nama="{{ $item->nama }}"
                                            data-email="{{ $item->email }}" data-telepon="{{ $item->no_telepon }}"
                                            data-role="{{ $item->dosen_role ? implode(',', $item->dosen_role->pluck('role')->toArray()) : '' }}">
                                            Edit
                                        </button>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#resetpasswordModal" data-id="{{ $item->id_dosen }}">
                                            Reset Password
                                        </button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $item->id_dosen }}">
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
                                            Belum ada data Dosen.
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
                <form method="POST" action="{{ route('admin.data-dosen.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Dosen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">

                            <div class="mb-3">
                                <label>NUPTK Dosen</label>
                                <input type="text" class="form-control" name="nuptk" maxlength="16"
                                    oninput="validateDigit(this, 16)"required>
                            </div>
                            <div class="mb-3">
                                <label>Nama Dosen</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>No Telepon</label>
                                <input type="text" class="form-control" name="no_telepon"
                                    placeholder="Contoh : 08XXXXXXXXXX" maxlength="13"
                                    oninput="validateTelepon(this)"required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Pilih Role</label><br>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="kaprodi"
                                        id="role1">
                                    <label class="form-check-label" for="role1">Kaprodi</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="dospem"
                                        id="role2">
                                    <label class="form-check-label" for="role2">Dosen
                                        Pembimbing</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="direktur"
                                        id="role3">
                                    <label class="form-check-label" for="role3">Direktur</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" value="dosen123" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" class="form-control" name="password_confirmation"
                                    value="dosen123" readonly>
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
                        <h5 class="modal-title">Import Data Dosen</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.data-dosen.import') }}" method="POST" enctype="multipart/form-data">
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
                            <a href="{{ asset('template_import/import_dosen.xlsx') }}" class="btn btn-outline-primary"
                                download>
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
                            <h5 class="modal-title">Edit Dosen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-3">
                                <label>NUPTK Dosen</label>
                                <input type="text" class="form-control" name="nuptk" id="edit_nuptk"
                                    maxlength="16" oninput="validateDigit(this, 16)" required>
                            </div>
                            <div class="mb-3">
                                <label>Nama Dosen</label>
                                <input type="text" class="form-control" name="nama" id="edit_nama" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" id="edit_email" required>
                            </div>
                            <div class="mb-3">
                                <label>No Telepon</label>
                                <input type="text" class="form-control" name="no_telepon" id="edit_telepon"
                                    placeholder="Contoh : 08XXXXXXXXXX" maxlength="13"
                                    oninput="validateTelepon(this)"required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Role</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="kaprodi"
                                        id="edit_role_kaprodi">
                                    <label class="form-check-label" for="edit_role_kaprodi">Kaprodi</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="dospem"
                                        id="edit_role_dospem">
                                    <label class="form-check-label" for="edit_role_dospem">Dosen
                                        Pembimbing</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="direktur"
                                        id="edit_role_direktur">
                                    <label class="form-check-label" for="edit_role_direktur">Direktur</label>
                                </div>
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
            const nuptk = button.getAttribute('data-nuptk');
            const nama = button.getAttribute('data-nama');
            const email = button.getAttribute('data-email');
            const telepon = button.getAttribute('data-telepon');
            const roles = button.getAttribute('data-role');

            // Update form fields
            document.getElementById('edit_nuptk').value = nuptk;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_telepon').value = telepon;

            // Reset checkbox role
            const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');
            roleCheckboxes.forEach(cb => cb.checked = false);

            // Centang role yang sesuai
            if (roles) {
                roles.split(',').forEach(role => {
                    const checkbox = document.getElementById('edit_role_' + role.trim());
                    if (checkbox) checkbox.checked = true;
                });
            }

            // Update form action URL dengan route yang benar
            const form = document.getElementById('editForm');
            form.action = "{{ route('admin.data-dosen.update', ['id' => '__id__']) }}".replace('__id__', id);

            console.log('Form action set to: ', form.action);
        });

        // ============== MODAL HAPUS ==============
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('deleteForm');
            form.action = "{{ route('admin.data-dosen.destroy', '') }}/" + id; // Gunakan route name
        });

        // ============== MODAL RESET PASSWORD ==============
        const resetpasswordModal = document.getElementById('resetpasswordModal');
        resetpasswordModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            // Update form action URL dengan route yang benar
            const form = document.getElementById('resetForm');
            form.action = "{{ route('admin.data-dosen.resetPassword', ':id') }}".replace(':id', id);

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

                fetch('{{ route('admin.data-dosen.bulkDelete') }}', {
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
