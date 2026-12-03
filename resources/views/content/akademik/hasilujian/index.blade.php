@extends('layout.akademik.hasil-ujian-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-column flex-md-row">
                <div>
                    <h2>Rekap Ujian TA</h2>
                    <p class="text-muted">Berikut adalah rekap ujian TA mahasiswa termasuk ketua dan penguji sidang.</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                        <i class="bi bi-printer"></i> Cetak Rekap
                    </button>
                </div>
            </div>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder-symlink me-2"></i> Tabel Rekap Hasil Ujian TA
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
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>Ketua Sidang</th>
                                <th>Penguji</th>
                                <th>Hari/Tanggal</th>
                                <th>Jam</th>
                                <th>Keterangan</th>
                                <th>Nilai Ketua</th>
                                <th>Nilai Penguji</th>
                                <th>Nilai Pembimbing</th>
                                <th>Berita Acara</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penilaianList as $index => $sidang)
                                <tr>
                                    <td>{{ $penilaianList->firstItem() + $index }}</td>
                                    <td>{{ $sidang->sidang->mahasiswa->nim }}</td>
                                    <td>{{ $sidang->sidang->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $sidang->sidang->mahasiswa->prodi->nama_prodi }}</td>
                                    <td>{{ $sidang->sidang->ketua->nama ?? '-' }}</td>
                                    <td>{{ $sidang->sidang->penguji->nama ?? '-' }}</td>
                                    <td>{{ $sidang->sidang->formatted_tanggal ?? '-' }}</td>
                                    <td>{{ $sidang->sidang->formatted_jam ?? '-' }}</td>
                                    <td><span class="status-badge approved">{{ $sidang->keterangan ?? '-' }}</span>
                                    </td>
                                    <td><a href="{{ route('akademik.hasil-ujian.laporan_nilai.ketua', $sidang->sidang->id_sidang) }}"
                                            class="btn btn-sm btn-primary" target="_blank">
                                            Download
                                        </a>
                                    </td>
                                    <td><a href="{{ route('akademik.hasil-ujian.laporan_nilai.penguji', $sidang->sidang->id_sidang) }}"
                                            class="btn btn-sm btn-primary" target="_blank">
                                            Download
                                        </a>
                                    </td>
                                    <td><a href="{{ route('akademik.hasil-ujian.laporan_nilai.pembimbing', $sidang->sidang->id_sidang) }}"
                                            class="btn btn-sm btn-primary" target="_blank">
                                            Download
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('akademik.hasil-ujian.berita_acara', $sidang->sidang->id_sidang) }}"
                                            class="btn btn-sm btn-primary" target="_blank">
                                            Download
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $penilaianList->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>

                <!-- Signature Section for Print -->
                <div class="signature-section">
                    <div class="signature-container" style="margin-top: 60px;">
                        <div style="text-align: center;">
                            <div style="width: 200px; margin: 0 auto;">
                                <p>Pembuat,</p>
                                <div style="height: 80px;"></div>
                                <div class="signature-line" style="margin-top: 30px;"></div>
                                <p style="font-size: 0.8rem; margin-top: 5px;">Kaprodi</p>
                            </div>
                        </div>
                        <div style="text-align: center;">
                            <div style="width: 200px; margin: 0 auto;">
                                <p>Mengesahkan,</p>
                                <div style="height: 80px;"></div>
                                <div class="signature-line" style="margin-top: 30px;"></div>
                                <p style="font-size: 0.8rem; margin-top: 5px;">Akademik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
