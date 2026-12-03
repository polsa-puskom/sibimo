@extends('layout.akademik.dashboard-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Monitoring Bimbingan
                {{ $tipe === 'pkl' ? 'PKL' : ($tipe === 'ta' ? 'TA' : 'PKL dan TA') }}</h2>
            <p class="text-muted">
                Pantau proses bimbingan mahasiswa {{ $tipe === 'pkl' ? 'PKL' : ($tipe === 'ta' ? 'TA' : 'PKL dan TA') }}.
            </p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up me-2"></i> Riwayat Bimbingan</span>
                <form method="GET" class="d-flex">
                    <input type="hidden" name="tipe" value="{{ $tipe }}">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control form-control-sm me-2" placeholder="Cari nama/NIM...">
                    <button class="btn btn-primary-custom btn-sm">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Jenis</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Dosen Pembimbing</th>
                            <th>Tanggal Terakhir Bimbingan</th>
                            <th>Progres Bimbingan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($monitoring as $index => $item)
                            <tr>
                                <td class="text-center">{{ $monitoring->firstItem() + $index }}</td>
                                <td>
                                    @php
                                        $jenis = data_get($item, 'jenis') ?? ($tipe == 'pkl' ? 'PKL' : ($tipe == 'ta' ? 'TA' : '-'));
                                    @endphp
                                    <span class="badge bg-{{ $jenis == 'PKL' ? 'primary' : 'secondary' }}">{{ $jenis }}</span>
                                </td>
                                <td>{{ data_get($item, 'mahasiswa.nama_mahasiswa', '-') }}</td>
                                <td>{{ data_get($item, 'mahasiswa.nim', '-') }}</td>
                                <td>{{ data_get($item, 'dosen.nama', '-') }}</td>
                                <td>{{ data_get($item, 'tanggal_terakhir') ? \Carbon\Carbon::parse(data_get($item, 'tanggal_terakhir'))->format('d-m-Y') : '-' }}</td>
                                <td>{{ data_get($item, 'total_bimbingan', 0) }} kali</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data bimbingan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $monitoring->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
