@extends('layout.dospem.mahasiswa-ta-dospem')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Mahasiswa Bimbingan TA</h2>
            <p class="text-muted">Berikut daftar mahasiswa yang kamu bimbing dalam kegiatan PKL.</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill me-2"></i> Daftar Mahasiswa</span>
                <form action="" method="GET" class="d-flex">
                    <!-- Input Tahun Masuk -->
                    <input type="number" name="tahun_masuk" value="{{ request('tahun_masuk', $tahunMasuk) }}"
                        class="form-control form-control-sm me-2" placeholder="Tahun Masuk">

                    <!-- Input Pencarian -->
                    <input type="text" name="search" class="form-control form-control-sm me-2"
                        placeholder="Cari nama / NIM..." value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary-custom btn-sm">Cari</button>
                </form>
            </div>

            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NO</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Judul TA</th>
                                <th class="detail-cell">Detail</th>
                                <th>Progres</th>
                                <th class="aksi-cell">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bimbingan as $index => $item)
                                @php
                                    $jumlah = $item->jumlah_bimbingan;
                                    $aktif = $item->aktif;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->kelas }}</td>
                                    <td>{{ $item->judul_laporan }}</td>
                                    <td class="detail-cell">
                                        <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $item->id_pengajuanta }}">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                    </td>
                                    <td class="text-center">{{ $jumlah }}</td>
                                    <td class="aksi-cell text-center">
                                        @if ($jumlah < 8)
                                            <span class="status-badge never">Belum Dapat Diselesaikan</span>
                                        @elseif ($aktif)
                                            <form
                                                action="{{ route('dospem.bimbingan-pkl.selesaikan-bimbingan-ta', $aktif->id_bimbinganta) }}"
                                                method="POST" onsubmit="return confirm('Yakin?')" class="d-inline">
                                                @csrf @method('PUT')
                                                <button class="btn btn-approve btn-sm">
                                                    <i class="bi bi-check-circle"></i> Selesaikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="status-badge approved">Sudah Diselesaikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data mahasiswa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="text-muted fst-italic mt-3">
                    Anda dapat menyelesaikan bimbingan mahasiswa jika sudah melakukan >= 8x bimbingan
                </p>

                <div class="d-flex justify-content-center mt-3">
                    {{ $bimbingan->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

        @foreach ($bimbingan as $item)
            <!-- Modal Riwayat -->
            <div class="modal fade" id="modalDetail{{ $item->id_pengajuanta }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Riwayat - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            @if ($item->riwayat->isEmpty())
                                <p class="text-muted">Belum ada bimbingan.</p>
                            @else
                                <ul class="list-group">
                                    @foreach ($item->riwayat as $r)
                                        <li class="list-group-item">
                                            <strong>{{ \Carbon\Carbon::parse($r->tanggal_bimbingan)->format('d M Y') }}</strong><br>
                                            Materi: {{ $r->materi }}<br>
                                            Status:
                                            <span
                                                class="badge bg-{{ $r->status == 'acc' ? 'success' : ($r->status == 'revisi' ? 'danger' : 'warning') }}">
                                                {{ strtoupper($r->status) }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
