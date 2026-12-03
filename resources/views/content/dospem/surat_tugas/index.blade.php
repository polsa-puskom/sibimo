@extends('layout.dospem.mahasiswa-pkl-dospem')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Surat Tugas</h2>
            <p class="text-muted">Daftar penugasan PKL dan TA yang dikirim Kaprodi kepada Anda.</p>
        </div>

        <div class="card dashboard-card-status mb-4">
            <div class="card-header-custom">
                <i class="bi bi-file-earmark-text me-2"></i> Surat Tugas PKL
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Judul Laporan</th>
                                <th>Tempat PKL</th>
                                <th>Tanggal Dikirim</th>
                                <th>Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratTugasPKL as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $suratTugasPKL->firstItem() + $index }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->judul_laporan }}</td>
                                    <td>{{ $item->tempat_pkl }}</td>
                                    <td>{{ $item->surat_tugas_sent_at->format('d M Y H:i') }}</td>
                                    <td>
                                        @if (trim((string) $item->surat_tugas_nomor) !== '')
                                            <div class="d-flex flex-wrap gap-1">
                                                <a href="{{ route('dospem.surat-tugas.pkl.lihat', $item->id_pengajuanpkl) }}"
                                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                                <a href="{{ route('dospem.surat-tugas.pkl.download', $item->id_pengajuanpkl) }}"
                                                    class="btn btn-outline-success btn-sm">
                                                    <i class="bi bi-download"></i> Unduh
                                                </a>
                                            </div>
                                        @else
                                            <span class="badge bg-warning text-dark">Nomor surat belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        Belum ada surat tugas PKL yang dikirim kepada Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $suratTugasPKL->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-file-earmark-text me-2"></i> Surat Tugas TA
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Judul Laporan</th>
                                <th>Tanggal Dikirim</th>
                                <th>Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratTugasTA as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $suratTugasTA->firstItem() + $index }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->judul_laporan }}</td>
                                    <td>{{ $item->surat_tugas_sent_at->format('d M Y H:i') }}</td>
                                    <td>
                                        @if (trim((string) $item->surat_tugas_nomor) !== '')
                                            <div class="d-flex flex-wrap gap-1">
                                                <a href="{{ route('dospem.surat-tugas.ta.lihat', $item->id_pengajuanta) }}"
                                                    class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                                <a href="{{ route('dospem.surat-tugas.ta.download', $item->id_pengajuanta) }}"
                                                    class="btn btn-outline-success btn-sm">
                                                    <i class="bi bi-download"></i> Unduh
                                                </a>
                                            </div>
                                        @else
                                            <span class="badge bg-warning text-dark">Nomor surat belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada surat tugas TA yang dikirim kepada Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $suratTugasTA->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
