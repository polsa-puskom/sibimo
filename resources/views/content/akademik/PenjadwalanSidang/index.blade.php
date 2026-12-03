@extends('layout.akademik.penjadwalan-ujian-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Penjadwalan Ujian TA</h2>
            <p class="text-muted">Kelola data penjadwalan ujian TA mahasiswa</p>
        </div>

        @if (session('msg'))
            <div class="error-message">
                {{ session('msg') }}
            </div>
        @endif

        {{-- =======================
        CARD CRUD SLOT RUANG DAN WAKTU
    ======================== --}}
        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Tambahkan Ruang Sidang
            </div>
            <div class="card-body">
                {{-- Tambah Ruang --}}
                <form action="{{ route('akademik.penjadwalan-sidang.storeruang') }}" method="POST" class="row g-2 mb-3">
                    @csrf
                    <div class="col-md-6">
                        <input type="text" name="nama_ruang" class="form-control" placeholder="Nama Ruang" required>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success w-100" type="submit">Tambah</button>
                    </div>
                </form>

                {{-- Tabel Ruang --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Ruang</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ruangList as $i => $ruang)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $ruang->nama_ruang }}</td>
                                    <td>
                                        {{-- Edit --}}
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editRuang{{ $ruang->id_ruang_sidang }}">
                                            Edit
                                        </button>
                                        {{-- Hapus --}}
                                        <form
                                            action="{{ route('akademik.penjadwalan-sidang.destroyruang', $ruang->id_ruang_sidang) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin hapus ruang ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Modal Edit Ruang --}}
                                <div class="modal fade" id="editRuang{{ $ruang->id_ruang_sidang }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form
                                                action="{{ route('akademik.penjadwalan-sidang.updateruang', $ruang->id_ruang_sidang) }}"
                                                method="POST">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h5>Edit Ruang</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="text" name="nama_ruang" value="{{ $ruang->nama_ruang }}"
                                                        class="form-control" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada ruang sidang</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Tambahkan Periode Waktu Sidang
            </div>
            <div class="card-body">
                {{-- Tambah Slot --}}
                <form action="{{ route('akademik.penjadwalan-sidang.storewaktu') }}" method="POST" class="row g-2 mb-3">
                    @csrf
                    <div class="col-md-3">
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success w-100" type="submit">Tambah</button>
                    </div>
                </form>

                {{-- Tabel Slot Waktu --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($slotWaktuList as $i => $waktu)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $waktu->jam_mulai }}</td>
                                    <td>{{ $waktu->jam_selesai }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editWaktu{{ $waktu->id_waktu_sidang }}">Edit</button>
                                        <form
                                            action="{{ route('akademik.penjadwalan-sidang.destroywaktu', $waktu->id_waktu_sidang) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin hapus slot waktu ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Modal Edit Slot Waktu --}}
                                <div class="modal fade" id="editWaktu{{ $waktu->id_waktu_sidang }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form
                                                action="{{ route('akademik.penjadwalan-sidang.updatewaktu', $waktu->id_waktu_sidang) }}"
                                                method="POST">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h5>Edit Slot Waktu</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body row g-2">
                                                    <div class="col-md-6">
                                                        <input type="time" name="jam_mulai"
                                                            value="{{ $waktu->jam_mulai }}" class="form-control"
                                                            required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="time" name="jam_selesai"
                                                            value="{{ $waktu->jam_selesai }}" class="form-control"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada slot waktu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card dashboard-card-status">

            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Tabel Penjadwalan
            </div>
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
                                @foreach ($prodi as $item)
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
                            <button type="submit" class="btn btn-primary mt-1"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>Judul</th>
                                <th>Dosen Pembimbing</th>
                                <th>Biodata Mahasiswa</th>
                                <th>AKsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengajuanList as $index => $item)
                                <tr>
                                    <td>{{ $pengajuanList->firstItem() + $index }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->prodi->nama_prodi }}</td>
                                    <td>{{ $item->pengajuanTA->judul_laporan }}</td>
                                    <td>{{ $item->dosen->nama }}</td>
                                    <td class="text-center">
                                        <!-- Tombol untuk membuka modal -->
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#modalBio{{ $item->mahasiswa->id_mahasiswa }}">
                                            Lihat
                                        </button>
                                    </td>

                                    <td class="text-center">
                                        @php
                                            $status = $item->mahasiswa->sidang->status ?? 'belum_dijadwalkan';
                                        @endphp
                                        @if ($status === 'belum_dijadwalkan')
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalJadwal{{ $item->mahasiswa->id_mahasiswa }}">Jadwalkan</button>
                                        @elseif ($status === 'dijadwalkan')
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalLihat{{ $item->mahasiswa->id_mahasiswa }}">Lihat</button>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalJadwalUlang{{ $item->mahasiswa->id_mahasiswa }}">Jadwal
                                                Ulang</button>
                                        @elseif ($status === 'selesai')
                                            <span class="text-muted">Sidang Telah Selesai</span>
                                        @endif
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
                    {{ $pengajuanList->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        @foreach ($pengajuanList as $item)
            <!-- Modal Biodata Mahasiswa -->
            <div class="modal fade" id="modalBio{{ $item->mahasiswa->id_mahasiswa }}" tabindex="-1"
                aria-labelledby="modalBioLabel{{ $item->mahasiswa->id_mahasiswa }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalBioLabel{{ $item->mahasiswa->id_mahasiswa }}">Biodata
                                Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center">
                            <h6 style="text-align: left">A. Biodata Mahasiswa</h6>
                            <table border="0">
                                <tr align="left">
                                    <th>Nama</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                </tr>
                                <tr align="left">
                                    <th>NIM</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Program Studi</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Kelas</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->kelas }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Tahun Masuk</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->tahun_masuk }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Tempat/Tgl Lahir</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->tempat_lahir }},
                                        {{ \Carbon\Carbon::parse($item->mahasiswa->tanggal_lahir)->translatedFormat('d F Y') }}
                                    </td>
                                </tr>
                                <tr align="left">
                                    <th>Jenis Kelamin</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->jenis_kelamin }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Agama</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->agama }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Alamat</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->alamat_lengkap }}</td>
                                </tr>
                                <tr align="left">
                                    <th>No Telepon</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->no_telepon }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Judul Tugas Akhir</th>
                                    <td>:</td>
                                    <td>{{ $item->pengajuanTA->judul_laporan ?? '-' }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Dosen Pembimbing</th>
                                    <td>:</td>
                                    <td>{{ $item->pengajuanTA->dosen->nama ?? '-' }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Asal SLTA</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->asal_slta }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Jurusan SLTA</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->jurusan_slta }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Alamat SLTA</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->alamat_slta }}</td>
                                </tr>
                            </table>

                            <hr>
                            <h6 style="text-align: left">B. Biodata Keluarga</h6>
                            <table border="0">
                                <tr align="left">
                                    <th>Nama Ayah</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->nama_ayah }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Pekerjaan Ayah</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->pekerjaan_ayah }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Nama Ibu</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->nama_ibu_kandung }}</td>
                                </tr>
                                <tr align="left">
                                    <th>Pekerjaan Ibu</th>
                                    <td>:</td>
                                    <td>{{ $item->mahasiswa->pekerjaan_ibu }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Jadwalkan --}} <div class="modal fade" id="modalJadwal{{ $item->mahasiswa->id_mahasiswa }}"
                tabindex="-1" aria-labelledby="modalJadwalLabel{{ $item->mahasiswa->id_mahasiswa }}"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('akademik.penjadwalan-sidang.store') }}" method="POST"> @csrf <input
                                type="hidden" name="id_mahasiswa" value="{{ $item->mahasiswa->id_mahasiswa }}">
                            <div class="modal-header">
                                <h5 class="modal-title">Jadwalkan Sidang</h5> <button type="button" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3"> <label>Tanggal Sidang</label> <input type="date"
                                        name="tanggal_sidang" class="form-control" required> </div>
                                <div class="mb-3"> <label>Jam Sidang</label> <select name="id_waktu_sidang"
                                        class="form-select" required>
                                        <option value="">-- Pilih Jam Sidang --</option>
                                        @foreach ($slotWaktuList as $slot)
                                            <option value="{{ $slot->id_waktu_sidang }}"> {{ $slot->jam_mulai }} -
                                                {{ $slot->jam_selesai }} </option>
                                        @endforeach
                                    </select> </div>
                                <div class="mb-3"> <label>Ruangan</label> <select name="id_ruang_sidang"
                                        class="form-select" required>
                                        <option value="">-- Pilih Ruang --</option>
                                        @foreach ($ruangList as $ruang)
                                            <option value="{{ $ruang->id_ruang_sidang }}">{{ $ruang->nama_ruang }}
                                            </option>
                                        @endforeach
                                    </select> </div>
                                <div class="mb-2"> <label>Dosen Pembimbing</label> <select name="id_dosen_pembimbing"
                                        class="form-select" readonly>
                                        <option value="{{ $item->dosen->id_dosen }}">{{ $item->dosen->nama }}</option>
                                    </select> </div>
                                <div class="mb-2"> <label>Dosen Penguji</label> <select name="id_dosen_penguji"
                                        class="form-select select2-dosen" required>
                                        <option value="">-- Pilih Dosen Penguji --</option>
                                        @foreach ($dosenList as $dosen)
                                            @if ($dosen->id_dosen != $item->dosen->id_dosen)
                                                <option value="{{ $dosen->id_dosen }}">{{ $dosen->nama }}</option>
                                            @endif
                                        @endforeach
                                    </select> </div>
                                <div class="mb-2"> <label>Ketua Sidang</label> <select name="id_dosen_ketua"
                                        class="form-select select2-dosen" required>
                                        <option value="">-- Pilih Ketua Sidang --</option>
                                        @foreach ($dosenList as $dosen)
                                            @if ($dosen->id_dosen != $item->dosen->id_dosen)
                                                <option value="{{ $dosen->id_dosen }}">{{ $dosen->nama }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer"> <button class="btn btn-primary" type="submit">Simpan
                                    Jadwal</button> </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal Lihat --}}
            <div class="modal fade" id="modalLihat{{ $item->mahasiswa->id_mahasiswa }}" tabindex="-1"
                aria-labelledby="modalLihatLabel{{ $item->mahasiswa->id_mahasiswa }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Jadwal Sidang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                </tr>
                                <tr>
                                    <th>NIM</th>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                </tr>
                                <tr>
                                    <th>Judul</th>
                                    <td>{{ $item->pengajuanTA->judul_laporan }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $item->mahasiswa->sidang->formatted_tanggal ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu</th>
                                    <td>{{ $item->mahasiswa->sidang->formatted_jam ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tempat</th>
                                    <td>{{ $item->mahasiswa->sidang->ruang->nama_ruang ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Pembimbing</th>
                                    <td>{{ $item->mahasiswa->sidang->pembimbing->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Penguji</th>
                                    <td>{{ $item->mahasiswa->sidang->penguji->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Ketua</th>
                                    <td>{{ $item->mahasiswa->sidang->ketua->nama ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Jadwal Ulang --}}
            <div class="modal fade" id="modalJadwalUlang{{ $item->mahasiswa->id_mahasiswa }}" tabindex="-1"
                aria-labelledby="modalJadwalUlangLabel{{ $item->mahasiswa->id_mahasiswa }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('akademik.penjadwalan-sidang.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_mahasiswa" value="{{ $item->mahasiswa->id_mahasiswa }}">

                            <div class="modal-header">
                                <h5 class="modal-title">Jadwalkan Ulang Sidang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Tanggal Sidang</label>
                                    <input type="date" name="tanggal_sidang"
                                        value="{{ $item->mahasiswa->sidang->tanggal_sidang ?? '' }}" class="form-control"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label>Jam Sidang</label>
                                    <select name="id_waktu_sidang" class="form-select" required>
                                        <option value="">-- Pilih Jam Sidang --</option>
                                        @foreach ($slotWaktuList as $slot)
                                            <option value="{{ $slot->id_waktu_sidang }}"
                                                {{ isset($item->mahasiswa->sidang->id_waktu_sidang) && $item->mahasiswa->sidang->id_waktu_sidang == $slot->id_waktu_sidang ? 'selected' : '' }}>
                                                {{ $slot->jam_mulai }} - {{ $slot->jam_selesai }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Ruangan</label>
                                    <select name="id_ruang_sidang" class="form-select" required>
                                        <option value="">-- Pilih Ruang --</option>
                                        @foreach ($ruangList as $ruang)
                                            <option value="{{ $ruang->id_ruang_sidang }}"
                                                {{ isset($item->mahasiswa->sidang->id_ruang_sidang) && $item->mahasiswa->sidang->id_ruang_sidang == $ruang->id_ruang_sidang ? 'selected' : '' }}>
                                                {{ $ruang->nama_ruang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Dosen Pembimbing</label>
                                    <select name="id_dosen_pembimbing" class="form-select" readonly>
                                        <option value="{{ $item->dosen->id_dosen }}">{{ $item->dosen->nama }}</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Dosen Penguji</label>
                                    <select name="id_dosen_penguji" class="form-select select2-dosen" required>
                                        @foreach ($dosenList as $dosen)
                                            <option value="{{ $dosen->id_dosen }}"
                                                {{ isset($item->mahasiswa->sidang->id_dosen_penguji) && $item->mahasiswa->sidang->id_dosen_penguji == $dosen->id_dosen ? 'selected' : '' }}>
                                                {{ $dosen->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Ketua Sidang</label>
                                    <select name="id_dosen_ketua" class="form-select select2-dosen" required>
                                        @foreach ($dosenList as $dosen)
                                            <option value="{{ $dosen->id_dosen }}"
                                                {{ isset($item->mahasiswa->sidang->id_dosen_ketua) && $item->mahasiswa->sidang->id_dosen_ketua == $dosen->id_dosen ? 'selected' : '' }}>
                                                {{ $dosen->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Update Jadwal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function() {
            $('.select2-dosen').each(function() {
                const $select = $(this);
                $select.select2({
                    dropdownParent: $select.closest('.modal'),
                    width: '100%'
                });
            });
        });
    </script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
