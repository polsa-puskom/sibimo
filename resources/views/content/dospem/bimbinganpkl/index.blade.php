@extends('layout.dospem.bimbingan-pkl-dospem')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Halaman Bimbingan PKL</h2>
            <p class="text-muted">Berikut daftar bimbingan yang diajukan oleh mahasiswa bimbinganmu.</p>
        </div>

        <div class="dashboard-card-status card">
            <div class="card-header-custom">
                <i class="bi bi-people-fill me-2"></i> Daftar Bimbingan Masuk
            </div>

            <div class="card-body">
                <div class="row">
                    @forelse ($bimbingan as $item)
                        <div class="col-md-6 mb-4">
                            <div class="card p-3 h-100 shadow-sm">
                                <h5 class="mb-2"><i class="bi bi-person"></i> {{ $item->mahasiswa->nama_mahasiswa }}</h5>
                                <p class="mb-1"><strong>Materi:</strong> {{ $item->materi }}</p>
                                @if ($item->file)
                                    <p class="mb-2">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <a href="{{ asset('storage/bimbingan/mahasiswa/' . $item->mahasiswa->nim . '/' . $item->file) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            Lihat File
                                        </a>
                                    </p>
                                @endif
                                <button class="btn btn-primary-custom mt-auto" data-bs-toggle="modal"
                                    data-bs-target="#modalTinjau{{ $item->id_bimbinganpkl }}">
                                    Tinjau
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info bimbingan-alert">
                                Belum ada pengajuan bimbingan dari mahasiswa.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Modal Respon Bimbingan PKL --}}
        @foreach ($bimbingan as $item)
            <div class="modal fade" id="modalTinjau{{ $item->id_bimbinganpkl }}" tabindex="-1"
                aria-labelledby="modalLabel{{ $item->id_bimbinganpkl }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tinjau Bimbingan - {{ $item->mahasiswa->nama_mahasiswa }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Info Mahasiswa --}}
                            <div class="mb-4 border rounded p-3">
                                <h6 class="fw-bold">Informasi dari Mahasiswa</h6>
                                <p><strong>Materi:</strong> {{ $item->materi }}</p>
                                <p><strong>Catatan:</strong> {{ $item->catatan }}</p>
                                @if ($item->file)
                                    <p>
                                        <i class="bi bi-file-earmark-text"></i>
                                        <a href="{{ asset('storage/bimbingan/mahasiswa/' . $item->mahasiswa->nim . '/' . $item->file) }}"
                                            target="_blank">
                                            Lihat / Unduh File
                                        </a>
                                    </p>
                                @endif
                            </div>

                            @php
                                $riwayat = \App\Models\BimbinganPkl::with('dosen')
                                    ->where('id_mahasiswa', $item->id_mahasiswa)
                                    ->where('id_bimbinganpkl', '!=', $item->id_bimbinganpkl)
                                    ->orderBy('tanggal_bimbingan', 'desc')
                                    ->orderBy('created_at', 'desc')
                                    ->first();
                            @endphp
                            <div class="mb-4 border rounded p-3 bg-light">
                                <h6 class="fw-bold">Komentar Bimbingan Sebelumnya</h6>
                                @if ($riwayat)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Tanggal: {{ \Carbon\Carbon::parse($riwayat->tanggal_bimbingan)->format('d-m-Y') }}</small>
                                            <span class="badge bg-{{ $riwayat->status === 'acc' ? 'success' : 'warning' }} text-dark">{{ strtoupper($riwayat->status) }}</span>
                                        </div>
                                        
                                        <p class="mb-1"><strong>Materi:</strong> {{ $riwayat->materi }}</p>
                                        <p class="mb-1"><strong>Balasan:</strong> {{ $riwayat->balasan ?? '-' }}</p>
                                        @if ($riwayat->file_balasan && $riwayat->dosen)
                                            <p class="mb-1"><strong>File Balasan:</strong>
                                                <a href="{{ asset('storage/bimbingan/dospem/' . $riwayat->dosen->id_dosen . '/' . $riwayat->file_balasan) }}" target="_blank">Unduh file</a>
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Belum ada komentar dari dosen sebelumnya.</p>
                                @endif
                            </div>

                            {{-- Form Respon --}}
                            <div class="border rounded p-3">
                                <h6 class="fw-bold">Form Balasan ke Mahasiswa</h6>
                                <form action="{{ route('dospem.bimbingan-pkl.respon', $item->id_bimbinganpkl) }}"
                                    method="POST" enctype="multipart/form-data"
                                    id="formBalasan-{{ $item->id_bimbinganpkl }}">
                                    @csrf
                                    <input type="hidden" name="status" id="status-{{ $item->id_bimbinganpkl }}">

                                    <div class="mb-3">
                                        <label class="form-label">Balasan</label>
                                        <textarea class="form-control" name="balasan" rows="3" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Upload File (PDF/DOC)</label>
                                        <input type="file" class="form-control" name="file_balasan"
                                            accept=".pdf,.doc,.docx">
                                    </div>

                                    {{-- ✅ Tambahan Input Tanggal Bimbingan --}}
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Bimbingan</label>
                                        <input type="date" class="form-control" name="tanggal_bimbingan" value="{{ date('Y-m-d') }}">
                                        <small class="text-muted">Kosongkan jika bimbingan dilakukan hari ini.</small>
                                    </div>


                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-danger me-2"
                                            onclick="submitBalasan('{{ $item->id_bimbinganpkl }}', 'revisi')">
                                            Revisi
                                        </button>
                                        <button type="button" class="btn btn-success"
                                            onclick="submitBalasan('{{ $item->id_bimbinganpkl }}', 'acc')">
                                            Acc
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function submitBalasan(id, status) {
            document.getElementById(`status-${id}`).value = status;
            document.getElementById(`formBalasan-${id}`).submit();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
