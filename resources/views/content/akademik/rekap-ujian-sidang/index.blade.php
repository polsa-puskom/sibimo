@extends('layout.akademik.hasil-ujian-akademik')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-column flex-md-row">
                <div>
                    <h2>Rekap Ujian Sidang TA</h2>
                    <p class="text-muted mb-0">Jumlah keterlibatan dosen pada seluruh data sidang TA.</p>
                </div>
                <a href="{{ route('akademik.rekap-ujian-sidang.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-clipboard-data me-2"></i> Rekap Jumlah Sidang per Dosen
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Dosen</th>
                                <th>Pembimbing</th>
                                <th>Penguji</th>
                                <th>Ketua Sidang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dosenList as $index => $dosen)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $dosen->nama }}</td>
                                    <td class="text-center">{{ $dosen->jumlah_pembimbing }}</td>
                                    <td class="text-center">{{ $dosen->jumlah_penguji }}</td>
                                    <td class="text-center">{{ $dosen->jumlah_ketua }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Data dosen belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
