@extends('layout.mahasiswa.profil-mahasiswa')
@section('content')
    <main class="main-content">
        <div class="dashboard-header mb-30">
            <h2>Edit Profil Mahasiswa</h2>
            <p class="text-muted">Kelola data pribadi Anda di sini</p>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard-card-status fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-person-lines-fill"></i> Biodata Mahasiswa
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

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Biodata Diri</h5>
                        </div>

                        {{-- FORM DATA --}}
                        <form action="{{ route('mahasiswa.data-mahasiswa.update', ['id' => $mahasiswa->id_mahasiswa]) }}"
                            method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Gunakan class form-label dan form-control untuk semua input --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nim" class="form-label">NIM</label>
                                    <input type="text" name="nim" id="nim" class="form-control"
                                        placeholder="Masukkan 8 digit NIM" value="{{ old('nim', $mahasiswa->nim) }}"
                                        maxlength="8" oninput="validateDigit(this, 8)">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nama_mahasiswa" class="form-label">Nama</label>
                                    <input type="text" name="nama_mahasiswa" class="form-control"
                                        value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}">
                                </div>
                                <div class="mb-3">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control">
                                        <option value="">Pilih</option>
                                        <option value="L"
                                            {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P"
                                            {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select name="agama" id="agama" class="form-control">
                                        <option value="">Pilih Agama</option>
                                        @foreach (['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                            <option value="{{ $agama }}"
                                                {{ old('agama', $mahasiswa->agama) === $agama ? 'selected' : '' }}>
                                                {{ $agama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $mahasiswa->email) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="no_telepon" class="form-label">No Telepon</label>
                                    <input type="text" name="no_telepon" id="no_telepon" class="form-control"
                                        value="{{ old('no_telepon', $mahasiswa->no_telepon) }}"
                                        placeholder="Contoh : 08XXXXXXXXXX" maxlength="13" oninput="validateTelepon(this)">
                                </div>


                                <div class="mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <input type="text" name="kelas" class="form-control"
                                        value="{{ old('kelas', $mahasiswa->kelas) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="prodi" class="form-label">Program Studi</label>
                                    <input type="text" class="form-control"
                                        value="{{ $mahasiswa->prodi->nama_prodi ?? '-' }}" disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="tahun_masuk" class="form-label">Tahun Masuk POLSA</label>
                                    <input type="text" class="form-control" value="{{ $mahasiswa->tahun_masuk }}"
                                        disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="nisn" class="form-label">NISN</label>
                                    <input type="text" name="nisn" id="nisn" class="form-control"
                                        placeholder="Masukkan 10 digit NISN" value="{{ old('nisn', $mahasiswa->nisn) }}"
                                        maxlength="10" oninput="validateDigit(this, 10)">
                                </div>

                                <div class="mb-3">
                                    <label for="asal_slta" class="form-label">Asal SLTA</label>
                                    <input type="text" name="asal_slta" class="form-control"
                                        value="{{ old('asal_slta', $mahasiswa->asal_slta) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="jurusan_slta" class="form-label">Jurusan SLTA</label>
                                    <input type="text" name="jurusan_slta" class="form-control"
                                        value="{{ old('jurusan_slta', $mahasiswa->jurusan_slta) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="alamat_slta" class="form-label">Alamat SLTA</label>
                                    <input type="address" name="alamat_slta" class="form-control"
                                        value="{{ old('alamat_slta', $mahasiswa->alamat_slta) }}">
                                </div>
                                <div class="mb-3">
                                    <label for="nik" class="form-label">NIK</label>
                                    <input type="text" name="nik" id="nik" class="form-control"
                                        placeholder="Masukkan 16 digit NIK" value="{{ old('nik', $mahasiswa->nik) }}"
                                        maxlength="16" oninput="validateDigit(this, 16)">
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="rt" class="form-label">RT</label>
                                        <input type="number" name="rt" class="form-control"
                                            value="{{ old('rt', $mahasiswa->rt) }}">
                                    </div>
                                    <div class="col">
                                        <label for="rw" class="form-label">RW</label>
                                        <input type="number" name="rw" class="form-control"
                                            value="{{ old('rw', $mahasiswa->rw) }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="dusun" class="form-label">Dusun</label>
                                    <input type="text" name="dusun" class="form-control"
                                        value="{{ old('dusun', $mahasiswa->dusun) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="kelurahan" class="form-label">Kelurahan</label>
                                    <input type="text" name="kelurahan" class="form-control"
                                        value="{{ old('kelurahan', $mahasiswa->kelurahan) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="kode_pos" class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos" class="form-control"
                                        value="{{ old('kode_pos', $mahasiswa->kode_pos) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                                    <input type="address" name="alamat_lengkap" class="form-control"
                                        value="{{ old('alamat_lengkap', $mahasiswa->alamat_lengkap) }}">
                                </div>

                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control"
                                            value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}">
                                    </div>
                                    @php
                                        $maxTanggalLahir = \Carbon\Carbon::now()->subYears(17)->format('Y-m-d');
                                    @endphp

                                    <div class="col">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control"
                                            value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}"
                                            max="{{ $maxTanggalLahir }}">
                                    </div>

                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Biodata Ayah</h5>
                            </div>

                            <div class="row">
                                <div class="mb-3">
                                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="form-control"
                                        value="{{ old('nama_ayah', $mahasiswa->nama_ayah) }}">
                                </div>

                                <div class="mb-3">
                                    @php
                                        $maxTanggal = \Carbon\Carbon::yesterday()->format('Y-m-d');
                                    @endphp
                                    <div class="col">
                                        <label for="tanggal_lahir_ayah" class="form-label">Tanggal Lahir Ayah</label>
                                        <input type="date" name="tanggal_lahir_ayah" class="form-control"
                                            value="{{ old('tanggal_lahir_ayah', $mahasiswa->tanggal_lahir_ayah) }}"
                                            max="{{ $maxTanggal }}">
                                    </div>
                                    <div class="col">
                                        <label for="nik_ayah" class="form-label">NIK Ayah</label>
                                        <input type="text" name="nik_ayah" id="nik_ayah" class="form-control"
                                            placeholder="Masukkan 16 digit NIK Ayah"
                                            value="{{ old('nik_ayah', $mahasiswa->nik_ayah) }}" maxlength="16"
                                            oninput="validateDigit(this, 16)">
                                    </div>
                                    <div class="col">
                                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                                        <input type="text" name="pekerjaan_ayah" class="form-control"
                                            value="{{ old('pekerjaan_ayah', $mahasiswa->pekerjaan_ayah) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Biodata Ibu</h5>
                            </div>
                            <div class="row">
                                <div class="mb-3">
                                    <label for="nama_ibu_kandung" class="form-label">Nama Ibu Kandung</label>
                                    <input type="text" name="nama_ibu_kandung" class="form-control"
                                        value="{{ old('nama_ibu_kandung', $mahasiswa->nama_ibu_kandung) }}">
                                </div>

                                <div class="mb-4">
                                    @php
                                        $maxTanggal = \Carbon\Carbon::yesterday()->format('Y-m-d');
                                    @endphp
                                    <div class="col">
                                        <label for="tanggal_lahir_ibu" class="form-label">Tanggal Lahir Ibu</label>
                                        <input type="date" name="tanggal_lahir_ibu" class="form-control"
                                            value="{{ old('tanggal_lahir_ibu', $mahasiswa->tanggal_lahir_ibu) }}">
                                    </div>
                                    <div class="col">
                                        <label for="nik_ibu" class="form-label">NIK Ibu</label>
                                        <input type="text" name="nik_ibu" id="nik_ibu" class="form-control"
                                            placeholder="Masukkan 16 digit NIK Ibu"
                                            value="{{ old('nik_ibu', $mahasiswa->nik_ibu) }}" maxlength="16"
                                            oninput="validateDigit(this, 16)">
                                    </div>
                                    <div class="col">
                                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                                        <input type="text" name="pekerjaan_ibu" class="form-control"
                                            value="{{ old('pekerjaan_ibu', $mahasiswa->pekerjaan_ibu) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-control" />
                                </div>

                                <div class="mb-3">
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

    </main>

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
