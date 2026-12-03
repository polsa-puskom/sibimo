@extends('layout.akademik.hasil-ujian-akademik')

@section('page-title', 'Daftar Wisudawan')
@section('active-menu', 'DaftarWisudawan')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-column flex-md-row">
                <div>
                    <h2>Daftar Wisudawan</h2>
                    <p class="text-muted mb-0">Mahasiswa dengan revisi Tugas Akhir yang telah disetujui seluruh dosen, dikelompokkan berdasarkan program studi.</p>
                </div>
                <a href="{{ route('akademik.daftar-wisudawan.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>

        @forelse ($wisudawanPerProdi as $namaProdi => $daftarWisudawan)
            <div class="card dashboard-card-status mb-4">
                <div class="card-header-custom">
                    <i class="bi bi-mortarboard me-2"></i>{{ $namaProdi }}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>NAMA</th>
                                    <th>Prodi</th>
                                    <th>Judul TA</th>
                                    <th>Tanggal Sidang</th>
                                    <th>Lembar Pengesahan</th>
                                    <th>Lembar Persetujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($daftarWisudawan as $index => $wisudawan)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $wisudawan->nim }}</td>
                                        <td>{{ $wisudawan->nama_mahasiswa }}</td>
                                        <td>{{ $wisudawan->nama_prodi }}</td>
                                        <td>{{ $wisudawan->judul_laporan }}</td>
                                        <td class="text-center">
                                            {{ $wisudawan->tanggal_sidang ? \Illuminate\Support\Carbon::parse($wisudawan->tanggal_sidang)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($wisudawan->file_lembar_pengesahan)
                                                <a href="{{ route('akademik.daftar-wisudawan.berkas', ['idMahasiswa' => $wisudawan->id_mahasiswa, 'jenis' => 'lembar-pengesahan']) }}"
                                                    class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">
                                                    <i class="bi bi-eye me-1"></i>Lihat
                                                </a>
                                            @else
                                                <span class="text-muted">Belum diunggah</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($wisudawan->file_lembar_persetujuan)
                                                <a href="{{ route('akademik.daftar-wisudawan.berkas', ['idMahasiswa' => $wisudawan->id_mahasiswa, 'jenis' => 'lembar-persetujuan']) }}"
                                                    class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">
                                                    <i class="bi bi-eye me-1"></i>Lihat
                                                </a>
                                            @else
                                                <span class="text-muted">Belum diunggah</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card dashboard-card-status mb-4">
                <div class="card-header-custom">
                    <i class="bi bi-mortarboard me-2"></i>Daftar Wisudawan
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>NAMA</th>
                                    <th>Prodi</th>
                                    <th>Judul TA</th>
                                    <th>Tanggal Sidang</th>
                                    <th>Lembar Pengesahan</th>
                                    <th>Lembar Persetujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Belum ada mahasiswa yang memenuhi syarat wisuda.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
