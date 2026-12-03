@extends('layout.akademik.profil-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Edit Profil Pegawai</h2>
            <p class="text-muted">Kelola data pribadi Anda di sini</p>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard-card-status fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-person-lines-fill"></i> Biodata Pegawai
                    </div>
                    {{-- Alert sukses / error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="card-body">
                        {{-- FORM DATA --}}

                        <form action="{{ route('akademik.data-pegawai.update', ['id' => $pegawai->id_pegawai]) }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                            {{-- Gunakan class form-label dan form-control untuk semua input --}}
                            <div class="row">
                                <div class="form-section">
                                    <label for="nip" class="form-label">NIP</label>
                                    <input type="text" class="form-control" id="nip" name="nip"
                                        value="{{ old('nip', $pegawai->nip) }}" maxlength="10"
                                        oninput="validateDigit(this, 10)" required>
                                </div>

                                <div class="form-section">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama_pegawai"
                                        value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required>
                                </div>

                                <div class="form-section">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="L" {{ $pegawai->jenis_kelamin == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P" {{ $pegawai->jenis_kelamin == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-section">
                                    <label for="no_telepon" class="form-label">No Telepon</label>
                                    <input type="text" class="form-control" id="no_telepon" name="no_telepon"
                                        value="{{ old('no_telepon', $pegawai->no_telepon) }}"
                                        placeholder="Contoh : 08XXXXXXXXXX" maxlength="13" oninput="validateTelepon(this)">
                                </div>

                                <div class="form-section">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <input type="text" class="form-control" id="alamat" name="alamat"
                                        value="{{ old('alamat', $pegawai->alamat) }}">
                                </div>

                                <div class="form-section">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $pegawai->email) }}">
                                </div>

                                {{-- ================= GANTI PASSWORD ================= --}}
                                <h5 class="mt-5 mb-3 border-bottom pb-2">Ubah Password</h5>

                                <div class="form-section">
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-control" />
                                </div>

                                <div class="form-section">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control" />
                                </div>
                            </div>

                            {{-- Tombol Submit --}}
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>

    <script>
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
@endsection
