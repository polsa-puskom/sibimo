@extends('layout.kaprodi.pengajuan-ta-kaprodi')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Pengajuan TA Mahasiswa</h2>
            <p class="text-muted">Kelola pengajuan TA mahasiswa prodi Anda.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card dashboard-card-status">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder-check me-2"></i> Daftar Pengajuan TA</span>
                <form method="GET" class="d-flex">
                    <!-- Input Tahun Masuk -->
                    <input type="number" name="tahun_masuk" value="{{ request('tahun_masuk') }}"
                        class="form-control form-control-sm me-2" placeholder="Tahun Masuk">

                    <!-- Input Search -->
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control form-control-sm me-2" placeholder="Cari nama / NIM...">

                    <button class="btn btn-primary-custom btn-sm">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nim</th>
                            <th>Kelas</th>
                            <th>Judul Laporan</th>
                            <th class="status-cell">Status</th>
                            <th>Dosen Pembimbing</th>
                            <th>Progres</th>
                            <th class="aksi-cell">Surat Tugas</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengajuanTA as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                <td>{{ $item->mahasiswa->nim }}</td>
                                <td>{{ $item->mahasiswa->kelas }}</td>
                                <td>{{ $item->judul_laporan }}</td>
                                <td class="status-cell">
                                    @if ($item->status == 'approved')
                                        <span class="status-badge approved">Acc</span>
                                    @elseif ($item->status == 'rejected')
                                        <span class="status-badge rejected" data-bs-toggle="tooltip"
                                            title="{{ $item->alasan_reject }}">Revisi</span>
                                    @else
                                        <span class="status-badge pending">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $item->dosen ? $item->dosen->nama : '-' }}</td>
                                <td class="text-center">{{ App\Models\RiwayatBimbinganTA::where('id_mahasiswa', $item->id_mahasiswa)->count() }}</td>
                                <td class="aksi-cell text-center">
                                    @if ($item->status == 'pending')
                                        <div class="action-buttons">
                                            <button type="button" class="btn btn-approve btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#approveModal{{ $item->id_pengajuanta }}">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-reject btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#rejectModal{{ $item->id_pengajuanta }}">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </div>
                                    @elseif($item->status === 'approved')
                                        @if (!$item->dosen)
                                            <span class="text-muted">Pembimbing belum ditentukan</span>
                                        @elseif ($item->surat_tugas_sent_at)
                                            <span class="status-badge approved">Terkirim</span>
                                            <a href="{{ route('kaprodi.pengajuan-ta.surat-tugas.preview', $item->id_pengajuanta) }}"
                                                class="btn btn-outline-secondary btn-sm mt-1">
                                                <i class="bi bi-eye"></i> Pratinjau
                                            </a>
                                        @else
                                            <a href="{{ route('kaprodi.pengajuan-ta.surat-tugas.preview', $item->id_pengajuanta) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> Pratinjau Surat Tugas
                                            </a>
                                        @endif
                                    @elseif($item->status === 'rejected')
                                        <span class="status-badge rejected"
                                            title="{{ $item->alasan_reject }}">Revisi</span>
                                    @else
                                        <em>-</em>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada pengajuan TA.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $pengajuanTA->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @foreach ($pengajuanTA as $item)
            <!-- Modal Approve -->
            <div class="modal fade" id="approveModal{{ $item->id_pengajuanta }}" tabindex="-1"
                aria-labelledby="approveModalLabel{{ $item->id_pengajuanta }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('kaprodi.pengajuan-ta.approve', $item->id_pengajuanta) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Setujui Pengajuan TA</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="id_dosen">Pilih Dosen Pembimbing</label>
                                <select name="id_dosen" id="id_dosen" class="form-select" required>
                                    <option value="">-- Pilih Dosen --</option>
                                    @foreach ($dosenSemua as $dosen)
                                        <option value="{{ $dosen->id_dosen }}"
                                            {{ $item->id_dosen == $dosen->id_dosen ? 'selected' : '' }}>
                                            {{ $dosen->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Setujui</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Reject -->
            <div class="modal fade" id="rejectModal{{ $item->id_pengajuanta }}" tabindex="-1"
                aria-labelledby="rejectModalLabel{{ $item->id_pengajuanta }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('kaprodi.pengajuan-ta.reject', $item->id_pengajuanta) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tolak Pengajuan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="alasan_reject">Alasan Penolakan</label>
                                <textarea name="alasan_reject" class="form-control" rows="4" required placeholder="Tuliskan alasan penolakan..."></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Tolak</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
