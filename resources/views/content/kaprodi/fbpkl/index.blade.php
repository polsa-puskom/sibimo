@extends('layout.kaprodi.bimbingan-fb-kaprodi')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Bimbingan Full Bab PKL</h2>
            <p class="text-muted">Daftar bimbingan mahasiswa yang perlu Anda review dan respons.</p>
        </div>

        <div class="dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-journal-text me-2"></i> Daftar Bimbingan Full Bab
            </div>

            <div class="card-body">
                <div class="row">
                    @forelse ($bimbingan as $item)
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="fw-bold text-primary">
                                        <i class="bi bi-person-circle me-1 text-secondary"></i>
                                        {{ $item->mahasiswa->nama_mahasiswa }} ({{ $item->mahasiswa->nim }})
                                    </h5>
                                    <p class="mb-2">
                                        <strong>Catatan Mahasiswa:</strong> {{ $item->note }}
                                    </p>
                                    @if ($item->file_fb)
                                        <p class="mb-3">
                                            <strong>File Full Bab:</strong>
                                            <a href="{{ asset('storage/fullbabpkl/mahasiswa/' . ($item->mahasiswa->nim ?? \Illuminate\Support\Str::slug($item->mahasiswa->nama_mahasiswa)) . '/' . $item->file_fb) }}"
                                                class="text-decoration-underline text-info" target="_blank">Lihat File</a>
                                        </p>
                                    @endif
                                    <button class="btn btn-primary-custom btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalTinjau{{ $item->id_bimbinganpkl }}">
                                        <i class="bi bi-search me-1"></i> Tinjau
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info bimbingan-alert">
                                Belum ada pengajuan bimbingan full bab dari mahasiswa.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @foreach ($bimbingan as $item)
            <!-- Modal Tinjau -->
            <div class="modal fade" id="modalTinjau{{ $item->id_bimbinganpkl }}" tabindex="-1"
                aria-labelledby="modalLabel{{ $item->id_bimbinganpkl }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tinjau Full Bab Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-4 border rounded p-3">
                                <h6>Informasi dari Mahasiswa</h6>
                                <p><strong>Nama:</strong> {{ $item->mahasiswa->nama_mahasiswa }}</p>
                                <p><strong>Catatan:</strong> {{ $item->note }}</p>
                                @if ($item->file_fb)
                                    <p>
                                        <strong>File:</strong>
                                        <a href="{{ asset('storage/fullbabpkl/mahasiswa/' . ($item->mahasiswa->nim ?? \Illuminate\Support\Str::slug($item->mahasiswa->nama_mahasiswa)) . '/' . $item->file_fb) }}"
                                            target="_blank" class="text-decoration-underline text-info">
                                            Lihat / Unduh File
                                        </a>
                                    </p>
                                @endif
                            </div>

                            <div class="border rounded p-3">
                                <h6>Form Balasan ke Mahasiswa</h6>
                                <form action="{{ route('kaprodi.fullbab-pkl.respon', $item->id_bimbinganpkl) }}"
                                    method="POST" enctype="multipart/form-data"
                                    id="formBalasan-{{ $item->id_bimbinganpkl }}">
                                    @csrf
                                    <input type="hidden" name="status_fb" id="status-{{ $item->id_bimbinganpkl }}">

                                    <div class="mb-3">
                                        <label for="note_fb_balasan" class="form-label">Balasan</label>
                                        <textarea class="form-control" name="note_fb_balasan" rows="3" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="balasan_fb" class="form-label">Upload File Balasan</label>
                                        <input type="file" class="form-control" name="balasan_fb"
                                            accept=".pdf,.doc,.docx">
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-danger me-2"
                                            onclick="submitBalasan('{{ $item->id_bimbinganpkl }}', 'tolak')">
                                            <i class="bi bi-x-circle me-1"></i> Revisi
                                        </button>

                                        <button type="button" class="btn btn-success"
                                            onclick="submitBalasan('{{ $item->id_bimbinganpkl }}', 'setujui')">
                                            <i class="bi bi-check-circle me-1"></i> Acc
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
        function submitBalasan(id, status_fb) {
            const statusInput = document.getElementById('status-' + id);
            statusInput.value = status_fb;
            document.getElementById('formBalasan-' + id).submit();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
