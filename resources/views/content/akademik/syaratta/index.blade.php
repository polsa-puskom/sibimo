@extends('layout.akademik.syarat-ta-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Unggahan Persyaratan TA Mahasiswa</h2>
            <p class="text-muted">Unggahan file persyaratan TA yang telah diunggah oleh mahasiswa.</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-person-check me-2"></i> Unggahan File Mahasiswa
            </div>

            <!-- Filter & Search -->
            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <form method="GET" action="{{ url()->current() }}">
                    <div class="row g-3 align-items-end">
                        <!-- Filter Prodi -->
                        <div class="col-md-4">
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

                        <!-- Submit -->
                        <div class="col-md-2 d-grid">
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
                                <th>Prodi</th>
                                <th>Kelas</th>
                                <th>KRS</th>
                                <th>Form Distribusi</th>
                                <th>Lembar Bimbingan</th>
                                <th>Lembar Persetujuan PKL</th>
                                <th>Pengesahan PKL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $i => $item)
                                <tr>
                                    <td>{{ $data->firstItem() + $i }}</td>
                                    <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                    <td>{{ $item->mahasiswa->nim }}</td>
                                    <td>{{ $item->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                                    <td>{{ $item->mahasiswa->kelas ?? '-' }}</td>

                                    {{-- KRS --}}
                                    <td class="status-cell">
                                        @if ($item->krs)
                                            <button class="btn btn-sm btn-info modal-trigger" data-bs-toggle="modal"
                                                data-bs-target="#modalKrs{{ $item->id_syarat_ta }}" type="button">
                                                Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- Distribusi --}}
                                    <td class="aksi-cell">
                                        @if ($item->form_distribusi)
                                            <button class="btn btn-sm btn-info modal-trigger" data-bs-toggle="modal"
                                                data-bs-target="#modalDistribusi{{ $item->id_syarat_ta }}"
                                                type="button">
                                                Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- Lembar Bimbingan --}}
                                    <td>
                                        @if ($item->lembar_bimbingan_pkl)
                                            <button class="btn btn-sm btn-info modal-trigger" data-bs-toggle="modal"
                                                data-bs-target="#modalLembar{{ $item->id_syarat_ta }}" type="button">
                                                Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->lembar_persetujuan_pkl)
                                            <button class="btn btn-sm btn-info modal-trigger" data-bs-toggle="modal"
                                                data-bs-target="#modalPersetujuanPKL{{ $item->id_syarat_ta }}" type="button">
                                                Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->pengesahan_pkl)
                                            <button class="btn btn-sm btn-info modal-trigger" data-bs-toggle="modal"
                                                data-bs-target="#modalPengesahanPKL{{ $item->id_syarat_ta }}" type="button">
                                                Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        @if (request()->has('q'))
                                            Data tidak ditemukan.
                                        @else
                                            Belum ada data unggahan persyaratan TA.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modals - Moved outside the table -->
    @forelse ($data as $i => $item)
        {{-- Modal KRS --}}
        @if ($item->krs)
            <div class="modal fade" id="modalKrs{{ $item->id_syarat_ta }}" tabindex="-1"
                aria-labelledby="modalKrsLabel{{ $item->id_syarat_ta }}" aria-hidden="true" data-bs-backdrop="true"
                data-bs-keyboard="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalKrsLabel{{ $item->id_syarat_ta }}">
                                File KRS - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center p-3">
                            <div class="image-container" style="max-height: 70vh; overflow-y: auto;">
                                @if (strtolower(pathinfo($item->krs, PATHINFO_EXTENSION)) === 'pdf')
                                    <iframe src="{{ asset('storage/syarat-ta/krs/' . $item->krs) }}"
                                        title="KRS {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="width: 100%; height: 70vh; border: 0;"></iframe>
                                @else
                                    <img src="{{ asset('storage/syarat-ta/krs/' . $item->krs) }}"
                                        class="img-fluid rounded" alt="KRS {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="max-width: 100%; height: auto;">
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('storage/syarat-ta/krs/' . $item->krs) }}" class="btn btn-primary"
                                target="_blank">Buka di Tab Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Modal Form Distribusi --}}
        @if ($item->form_distribusi)
            <div class="modal fade" id="modalDistribusi{{ $item->id_syarat_ta }}" tabindex="-1"
                aria-labelledby="modalDistribusiLabel{{ $item->id_syarat_ta }}" aria-hidden="true"
                data-bs-backdrop="true" data-bs-keyboard="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDistribusiLabel{{ $item->id_syarat_ta }}">
                                Form Distribusi - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center p-3">
                            <div class="image-container" style="max-height: 70vh; overflow-y: auto;">
                                @if (strtolower(pathinfo($item->form_distribusi, PATHINFO_EXTENSION)) === 'pdf')
                                    <iframe
                                        src="{{ asset('storage/syarat-ta/lembar-distribusi/' . $item->form_distribusi) }}"
                                        title="Form Distribusi {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="width: 100%; height: 70vh; border: 0;"></iframe>
                                @else
                                    <img src="{{ asset('storage/syarat-ta/lembar-distribusi/' . $item->form_distribusi) }}"
                                        class="img-fluid rounded"
                                        alt="Form Distribusi {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="max-width: 100%; height: auto;">
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('storage/syarat-ta/lembar-distribusi/' . $item->form_distribusi) }}"
                                class="btn btn-primary" target="_blank">Buka di Tab Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Modal Lembar Bimbingan --}}
        @if ($item->lembar_bimbingan_pkl)
            <div class="modal fade" id="modalLembar{{ $item->id_syarat_ta }}" tabindex="-1"
                aria-labelledby="modalLembarLabel{{ $item->id_syarat_ta }}" aria-hidden="true"
                data-bs-backdrop="true" data-bs-keyboard="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLembarLabel{{ $item->id_syarat_ta }}">
                                Lembar Bimbingan - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center p-3">
                            <div class="image-container" style="max-height: 70vh; overflow-y: auto;">
                                @if (strtolower(pathinfo($item->lembar_bimbingan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                                    <iframe
                                        src="{{ asset('storage/syarat-ta/lembar-bimbingan/' . $item->lembar_bimbingan_pkl) }}"
                                        title="Lembar Bimbingan {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="width: 100%; height: 70vh; border: 0;"></iframe>
                                @else
                                    <img src="{{ asset('storage/syarat-ta/lembar-bimbingan/' . $item->lembar_bimbingan_pkl) }}"
                                        class="img-fluid rounded"
                                        alt="Lembar Bimbingan {{ $item->mahasiswa->nama_mahasiswa }}"
                                        style="max-width: 100%; height: auto;">
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('storage/syarat-ta/lembar-bimbingan/' . $item->lembar_bimbingan_pkl) }}"
                                class="btn btn-primary" target="_blank">Buka di Tab Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($item->lembar_persetujuan_pkl)
            <div class="modal fade" id="modalPersetujuanPKL{{ $item->id_syarat_ta }}" tabindex="-1"
                aria-labelledby="modalPersetujuanPKLLabel{{ $item->id_syarat_ta }}" aria-hidden="true"
                data-bs-backdrop="true" data-bs-keyboard="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalPersetujuanPKLLabel{{ $item->id_syarat_ta }}">
                                Lembar Persetujuan PKL - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center p-3">
                            @if (strtolower(pathinfo($item->lembar_persetujuan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                                <iframe
                                    src="{{ asset('storage/syarat-ta/lembar-persetujuan-pkl/' . $item->lembar_persetujuan_pkl) }}"
                                    title="Lembar Persetujuan PKL {{ $item->mahasiswa->nama_mahasiswa }}"
                                    style="width: 100%; height: 70vh; border: 0;"></iframe>
                            @else
                                <img src="{{ asset('storage/syarat-ta/lembar-persetujuan-pkl/' . $item->lembar_persetujuan_pkl) }}"
                                    class="img-fluid rounded" alt="Lembar Persetujuan PKL">
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('storage/syarat-ta/lembar-persetujuan-pkl/' . $item->lembar_persetujuan_pkl) }}"
                                class="btn btn-primary" target="_blank">Buka di Tab Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($item->pengesahan_pkl)
            <div class="modal fade" id="modalPengesahanPKL{{ $item->id_syarat_ta }}" tabindex="-1"
                aria-labelledby="modalPengesahanPKLLabel{{ $item->id_syarat_ta }}" aria-hidden="true"
                data-bs-backdrop="true" data-bs-keyboard="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalPengesahanPKLLabel{{ $item->id_syarat_ta }}">
                                Pengesahan PKL - {{ $item->mahasiswa->nama_mahasiswa }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center p-3">
                            @if (strtolower(pathinfo($item->pengesahan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                                <iframe src="{{ asset('storage/syarat-ta/pengesahan-pkl/' . $item->pengesahan_pkl) }}"
                                    title="Pengesahan PKL {{ $item->mahasiswa->nama_mahasiswa }}"
                                    style="width: 100%; height: 70vh; border: 0;"></iframe>
                            @else
                                <img src="{{ asset('storage/syarat-ta/pengesahan-pkl/' . $item->pengesahan_pkl) }}"
                                    class="img-fluid rounded" alt="Pengesahan PKL">
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('storage/syarat-ta/pengesahan-pkl/' . $item->pengesahan_pkl) }}"
                                class="btn btn-primary" target="_blank">Buka di Tab Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @empty
    @endforelse

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
