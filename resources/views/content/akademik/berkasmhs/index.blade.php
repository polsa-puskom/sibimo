@extends('layout.akademik.berkas-mhs-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Data Berkas Mahasiswa</h2>
            <p class="text-muted">Berikut adalah berkas mahasiswa yang telah dikumpulkan.</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Daftar Berkas Mahasiswa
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
                                <th>Kelas</th>
                                <th>No HP</th>
                                <th>KK</th>
                                <th>Akte</th>
                                <th>Ijazah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswa as $index => $item)
                                <tr>
                                    <td>{{ $mahasiswa->firstItem() + $index }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->nama_mahasiswa }}</td>
                                    <td>{{ $item->prodi->nama_prodi ?? '-' }}</td>
                                    <td>{{ $item->kelas }}</td>
                                    <td>{{ $item->no_telepon }}</td>
                                    {{-- KK --}}
                                    <td class="text-center">
                                        @if ($item->berkas && $item->berkas->kk)
                                            <a href="{{ asset('storage/berkas/kk/' . $item->berkas->kk) }}"
                                                target="_blank">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    {{-- Akte --}}
                                    <td class="text-center">
                                        @if ($item->berkas && $item->berkas->akte_kelahiran)
                                            <a href="{{ asset('storage/berkas/akte_kelahiran/' . $item->berkas->akte_kelahiran) }}"
                                                target="_blank">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    {{-- Ijazah --}}
                                    <td class="text-center">
                                        @if ($item->berkas && $item->berkas->ijasah)
                                            <a href="{{ asset('storage/berkas/ijasah/' . $item->berkas->ijasah) }}"
                                                target="_blank">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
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
                    {{ $mahasiswa->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
