@extends('layout.perpus.distribusi-pkl-perpus')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Distribusi PKL</h2>
            <p class="text-muted">Monitoring data distribusi laporan PKL mahasiswa</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Tabel Data Distribusi Laporan PKL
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
                                @foreach ($prodiList as $item)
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
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Prodi</th>
                                <th>File Distribusi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $item)
                                <tr>
                                    <td>{{ $data->firstItem() + $index }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                                    <td>
                                        @if ($item->file_fullbab)
                                            <a href="{{ asset('storage/distribusi/pkl/' . $item->file_fullbab) }}"
                                                target="_blank" class="btn btn-sm btn-info">Lihat PDF</a>
                                        @else
                                            <span class="text-danger">Belum Ada</span>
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
                    {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
