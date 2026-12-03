@extends('layout.akademik.akses-pkl-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Akses Bimbingan PKL</h2>
            <p class="text-muted">Daftar mahasiswa yang telah disetujui pengajuan PKL-nya dan pengaturan akses bimbingan
                individual.</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-person-check me-2"></i>Daftar Mahasiswa Pengajuan Disetujui
            </div>

            <!-- Filter & Search -->
            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <form method="GET" action="{{ url()->current() }}">
                    <div class="row g-3 align-items-end">
                        <!-- Filter Prodi -->
                        <div class="col-md-3">
                            <label for="prodi" class="form-label">Filter Prodi</label>
                            <select name="prodi" id="prodi" class="form-select">
                                <option value="">-- Semua Prodi --</option>
                                @foreach ($prodiList as $prodi)
                                    <option value="{{ $prodi->id_prodi }}"
                                        {{ $prodiFilter == $prodi->id_prodi ? 'selected' : '' }}>
                                        {{ $prodi->nama_prodi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tahun Masuk -->
                        <div class="col-md-2">
                            <label for="tahun_masuk" class="form-label">Tahun Masuk</label>
                            <input type="number" name="tahun_masuk" id="tahun_masuk"
                                value="{{ request('tahun_masuk', $tahunMasuk) }}" class="form-control"
                                placeholder="Tahun Masuk">
                        </div>

                        <!-- Search -->
                        <div class="col-md-4">
                            <label for="q" class="form-label">Cari Mahasiswa</label>
                            <input type="text" name="q" id="q" value="{{ request('q') }}"
                                class="form-control" placeholder="Masukkan NIM atau Nama Mahasiswa">
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Kelas</th>
                                <th>Prodi</th>
                                <th>Judul</th>
                                <th>Pembimbing</th>
                                <th>Akses Bimbingan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengajuanList as $i => $item)
                                <tr>
                                    <td>{{ $pengajuanList->firstItem() + $i }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->mahasiswa->kelas }}</td>
                                    <td>{{ $item->mahasiswa->prodi->nama_prodi }}</td>
                                    <td>{{ $item->judul_laporan }}</td>
                                    <td>{{ $item->dosen->nama }}</td>
                                    <td class="status-cell">
                                        @if (is_null($item->akses_bimbingan))
                                            <span class="status-badge pending">Belum Dibuka</span>
                                        @elseif ($item->akses_bimbingan)
                                            <span class="status-badge approved">Dibuka</span>
                                        @else
                                            <span class="status-badge rejected">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="aksi-cell">
                                        <div class="action-buttons">
                                            @if (isset($buktiPembayaran[$item->id_mahasiswa]))
                                                <a href="{{ route('akademik.bukti-pembayaran.lihat', [$item->id_mahasiswa, 'pkl']) }}"
                                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                                    <i class="bi bi-receipt"></i> Lihat Bukti
                                                </a>
                                            @else
                                                <span class="badge bg-warning text-dark">Bukti belum tersedia</span>
                                            @endif
                                            @if (is_null($item->akses_bimbingan) || !$item->akses_bimbingan)
                                                <form
                                                    action="{{ route('akademik.akses-bimbingan-pkl.buka', $item->id_pengajuanpkl) }}"
                                                    method="POST" onsubmit="return confirm('Yakin buka akses?')">
                                                    @csrf @method('PUT')
                                                    <button class="btn btn-success btn-sm">Buka</button>
                                                </form>
                                            @endif
                                            @if ($item->akses_bimbingan)
                                                <form
                                                    action="{{ route('akademik.akses-bimbingan-pkl.tutup', $item->id_pengajuanpkl) }}"
                                                    method="POST" onsubmit="return confirm('Yakin tutup akses?')">
                                                    @csrf @method('PUT')
                                                    <button class="btn btn-danger btn-sm">Tutup</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada data ditemukan.</td>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
