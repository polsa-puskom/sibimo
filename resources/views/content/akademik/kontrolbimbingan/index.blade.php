@extends('layout.akademik.kontrol-bimbingan-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Kontrol Bimbingan Mahasiswa</h2>
            <p class="text-muted">Kelola periode bimbingan PKL dan TA</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- ======== KONTROL BIMBINGAN GLOBAL PKL & TA ======== --}}
        @foreach (['pkl' => 'PKL', 'ta' => 'TA'] as $jenis => $label)
            @php
                $kontrols = $jenis === 'pkl' ? $kontrolsPkl : $kontrolsTa;
                $actionUrl = route('akademik.kontrol-bimbingan.store');
            @endphp

            {{-- CARD WRAPPER --}}
            <div class="dashboard-card-status">
                <div class="card-header-custom">
                    <i class="bi bi-gear-fill"></i> Kontrol Bimbingan {{ $label }}
                </div>

                <div class="d-flex justify-content-end mb-3 px-3">
                    <form method="GET" action="{{ url()->current() }}" class="d-flex gap-2 align-items-end">
                        <div>
                            <label for="tahun_masuk" class="form-label mb-1">Tahun Masuk</label>
                            <input type="number" name="tahun_masuk" id="tahun_masuk" value="{{ request('tahun_masuk') }}"
                                placeholder="Contoh: 2022" class="form-control" style="min-width: 160px;">
                        </div>
                        <button type="submit" class="btn btn-primary-custom mt-1"><i class="bi bi-search"></i></button>
                    </form>
                </div>


                {{-- TABEL PERIODE --}}
                <div class="card-body">
                    <div class="table-responsive px-3">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Prodi</th>
                                    <th>Tahun Masuk</th>
                                    <th>Status</th>
                                    <th>Mulai</th>
                                    <th>Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kontrols as $i => $item)
                                    <tr>
                                        <td>{{ $kontrols->firstItem() + $i }}</td>
                                        <td>{{ $item->prodi->nama_prodi }}</td>
                                        <td>{{ $item->tahun_masuk }}</td>
                                        <td>
                                            <span class="status-badge {{ $item->status_akses ? 'approved' : 'rejected' }}">
                                                {{ $item->status_akses ? 'Dibuka' : 'Ditutup' }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-muted text-center">Belum ada periode aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- PAGINATION --}}
                        <div class="d-flex justify-content-center mt-2">
                            {{ $kontrols->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>

                {{-- FORM PENGATURAN --}}
                <div class="p-4">
                    @php
                        $actionUrl = route('akademik.kontrol-bimbingan.store'); // <-- Gunakan ini selalu
                    @endphp
                    <form action="{{ $actionUrl }}" method="POST">
                        @csrf
                        {{-- Tidak perlu @method PUT karena update kita treat seperti store --}}

                        <input type="hidden" name="jenis_bimbingan" value="{{ $jenis }}">

                        <div class="mb-3">
                            <label class="form-label">Pilih Prodi:</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($prodis as $prodi)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="id_prodi[]"
                                            value="{{ $prodi->id_prodi }}"
                                            id="prodi_{{ $jenis }}_{{ $prodi->id_prodi }}">
                                        <label class="form-check-label"
                                            for="prodi_{{ $jenis }}_{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Masuk:</label>
                            <input type="number" name="tahun_masuk" class="form-control" value="{{ old('tahun_masuk') }}"
                                placeholder="Misal: 2022" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Akses:</label>
                            <select name="status_akses" class="form-select" required>
                                <option value="1">Dibuka</option>
                                <option value="0">Ditutup</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Mulai:</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required
                                value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Selesai:</label>
                                <input type="date" name="tanggal_selesai" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom mt-1">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        @endforeach

        {{-- ======== AKSES MANUAL ======== --}}
        <div class="dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-person-plus-fill"></i> Akses Manual Bimbingan
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('akademik.kontrol-bimbingan.manual.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Mahasiswa:</label>
                            <select name="id_mahasiswa" class="form-select select2-mahasiswa" required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach ($mahasiswas as $mhs)
                                    <option value="{{ $mhs->id_mahasiswa }}">{{ $mhs->nim }} -
                                        {{ $mhs->nama_mahasiswa }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jenis Bimbingan:</label>
                            <select name="jenis_bimbingan" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="pkl">PKL</option>
                                <option value="ta">TA</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-primary-custom" type="submit">Tambah Akses</button>
                        </div>
                    </div>
                </form>

                @foreach (['pkl' => 'PKL', 'ta' => 'TA'] as $jenis => $label)
                    <h6 class="mt-4">Daftar Akses Manual untuk {{ $label }}</h6>
                    @if ($manuals[$jenis]->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>#</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($manuals[$jenis] as $i => $manual)
                                        <tr>
                                            <td class="text-center">{{ $i + 1 }}</td>
                                            <td>{{ $manual->mahasiswa->nim }}</td>
                                            <td>{{ $manual->mahasiswa->nama_mahasiswa }}</td>
                                            <td class="text-center">
                                                <form
                                                    action="{{ route('akademik.kontrol-bimbingan.manual.destroy', $manual->id_akses_bimbingan_manual) }}"
                                                    method="POST" onsubmit="return confirm('Hapus akses ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Belum ada akses manual untuk {{ $label }}.</p>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2-mahasiswa').select2({
                placeholder: "-- Pilih Mahasiswa --",
                allowClear: true
            });
        });
    </script>
@endsection
