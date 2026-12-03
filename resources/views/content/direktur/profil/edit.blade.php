@extends('layout.direktur.profil-direktur')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Edit Profil Dosen</h2>
            <p class="text-muted">Kelola data pribadi Anda di sini</p>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard-card-status fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-person-lines-fill"></i> Biodata Dosen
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

                        <form action="{{ route('direktur.data-dosen.update', ['id' => $dosen->id_dosen]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            {{-- Gunakan class form-label dan form-control untuk semua input --}}
                            <div class="row">
                                <div class="form-section">
                                    <label for="nuptk" class="form-label">NUPTK</label>
                                    <input type="text" class="form-control" id="nuptk" name="nuptk"
                                        value="{{ old('nuptk', $dosen->nuptk) }}" maxlength="16"
                                        oninput="validateDigit(this, 16)"required>
                                </div>

                                <div class="form-section">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="{{ old('nama', $dosen->nama) }}" required>
                                </div>

                                <div class="form-section">
                                    <label class="form-label">Pembimbing Akademik</label>
                                    <select class="form-select" name="pembimbing_akademik" required>
                                        <option value="Y" {{ $dosen->pembimbing_akademik == 'Y' ? 'selected' : '' }}>Ya
                                        </option>
                                        <option value="N" {{ $dosen->pembimbing_akademik == 'N' ? 'selected' : '' }}>
                                            Tidak</option>
                                    </select>
                                </div>

                                <div class="form-section">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="L" {{ $dosen->jenis_kelamin == 'L' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="P" {{ $dosen->jenis_kelamin == 'P' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>
                                </div>

                                <div class="form-section">
                                    <label for="no_telepon" class="form-label">No Telepon</label>
                                    <input type="text" class="form-control" id="no_telepon" name="no_telepon"
                                        value="{{ old('no_telepon', $dosen->no_telepon) }}"
                                        placeholder="Contoh : 08XXXXXXXXXX" maxlength="13" oninput="validateTelepon(this)">
                                </div>

                                <div class="form-section">
                                    <label for="agama" class="form-label">Agama</label>
                                    <input type="text" class="form-control" id="agama" name="agama"
                                        value="{{ old('agama', $dosen->agama) }}">
                                </div>

                                <div class="form-section">
                                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir"
                                        value="{{ old('tgl_lahir', $dosen->tgl_lahir) }}">
                                </div>

                                <div class="form-section">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                        value="{{ old('tempat_lahir', $dosen->tempat_lahir) }}">
                                </div>

                                <div class="form-section">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $dosen->email) }}">
                                </div>
                                {{-- ================= GANTI PASSWORD ================= --}}
                                <h5 class="mt-5 mb-3 border-bottom pb-2">Ubah Password</h5>

                                <div class="form-section">
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-control" />
                                </div>

                                <div class="form-section">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password
                                        Baru</label>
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
