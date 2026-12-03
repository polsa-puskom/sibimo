@extends('layout.kaprodi.dashboard-kaprodi')
@section('content')
    <style>
        @media print {
            /* Sembunyikan elemen yang tidak perlu */
            .no-print, .dashboard-header, .card-header-custom, .filter-wrapper,
            .pagination, .btn, .sidebar, .navbar, .footer, nav, .no-screen {
                display: none !important;
            }

            /* Tampilkan header dan footer cetak */
            .print-header, .print-footer {
                display: block !important;
            }

            /* Atur body dan container */
            body {
                font-family: 'Times New Roman', serif !important;
                font-size: 12pt !important;
                line-height: 1.4 !important;
                margin: 0 !important;
                padding: 15mm 20mm !important;
                background: white !important;
            }

            @page {
                size: A4 landscape;
                margin: 15mm 20mm;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .dashboard-card-status {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
            }

            .card-body {
                padding: 0 !important;
            }

            /* Header laporan */
            .print-header {
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 2px solid #000;
                padding-bottom: 20px;
            }

            .print-header h2 {
                font-size: 18pt !important;
                font-weight: bold !important;
                margin: 0 0 10px 0 !important;
            }

            .print-header p {
                font-size: 11pt !important;
                margin: 0 !important;
            }

            /* Tabel */
            .table {
                width: 100% !important;
                margin-bottom: 20px !important;
                border-collapse: collapse !important;
                font-size: 10pt !important;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
                padding: 6px !important;
                vertical-align: top !important;
                word-wrap: break-word !important;
            }

            .table th {
                background-color: #f8f9fa !important;
                font-weight: bold !important;
                text-align: center !important;
                font-size: 11pt !important;
            }

            .table td {
                font-size: 10pt !important;
            }

            .table th:nth-child(1), .table td:nth-child(1) { width: 5% !important; }
            .table th:nth-child(2), .table td:nth-child(2) { width: 20% !important; }
            .table th:nth-child(3), .table td:nth-child(3) { width: 12% !important; }
            .table th:nth-child(4), .table td:nth-child(4) { width: 8% !important; }
            .table th:nth-child(5), .table td:nth-child(5) { width: 25% !important; }
            .table th:nth-child(6), .table td:nth-child(6) { width: 15% !important; }
            .table th:nth-child(7), .table td:nth-child(7) { width: 15% !important; }

            .table-responsive {
                overflow: visible !important;
            }

            /* Footer laporan */
            .print-footer {
                margin-top: 50px;
                text-align: center;
                font-size: 10pt !important;
                border-top: 1px solid #000;
                padding-top: 20px;
            }

            /* Page break */
            .page-break {
                page-break-before: always;
            }

            /* Badge styling */
            .badge {
                background-color: transparent !important;
                color: #000 !important;
                border: 1px solid #000 !important;
                padding: 2px 6px !important;
                font-size: 9pt !important;
            }
        }
    </style>

    <style>
        /* Sembunyikan header dan footer cetak di layar normal */
        .print-header, .print-footer {
            display: none;
        }
    </style>

    <!-- Header untuk cetak -->
    <div class="print-header no-screen">
        <h2>LAPORAN BIMBINGAN PKL</h2>
        <p>Program Studi {{ auth()->user()->dosen->kaprodi->prodi->nama_prodi ?? 'Tidak Diketahui' }}</p>
        <p>Fakultas Teknik - Politeknik Sawunggalih Aji</p>
        <p>Tanggal: {{ date('d F Y') }}</p>
        @if(request('filter_dosen'))
            <p><strong>Filter Dosen:</strong> {{ $dosenSemua->where('id_dosen', request('filter_dosen'))->first()->nama ?? 'Tidak Diketahui' }}</p>
        @endif
    </div>

    <div class="main-content" id="mainContent">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="dashboard-header mb-4">
            <h2>Laporan PKL</h2>
            <p class="text-muted">Pantau proses bimbingan mahasiswa PKL Anda.</p>
        </div>

        <div class="card dashboard-card-status">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-text me-2"></i> Laporan PKL</span>
                <button type="button" class="btn btn-secondary btn-sm no-print" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>

            <!-- Summary by Dosen -->
            <div class="card shadow-sm mb-4 p-3 no-print">
                <h5 class="mb-3"><i class="bi bi-graph-up me-2"></i>Jumlah PKL Mahasiswa Per Dosen</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Dosen Pembimbing</th>
                                <th>Jumlah Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($summary as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('kaprodi.laporan-pkl.index', ['filter_dosen' => $item['dosen']->id_dosen]) }}" class="text-decoration-none">
                                            {{ $item['dosen']->nama }}
                                        </a>
                                    </td>
                                    <td class="text-center"><strong>{{ $item['count'] }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data PKL.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="filter-wrapper card shadow-sm mb-4 p-3">
                <form method="GET" action="{{ url()->current() }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label for="search" class="form-label mb-1">Cari Nama / NIM</label>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Cari NIM atau Nama">
                        </div>

                        <div class="col-md-4">
                            <label for="filter_dosen" class="form-label mb-1">Filter Dosen</label>
                            <select name="filter_dosen" class="form-select">
                                <option value="">-- Semua Dosen --</option>
                                @foreach ($dosenSemua as $dosen)
                                    <option value="{{ $dosen->id_dosen }}" {{ $filterDosen == $dosen->id_dosen ? 'selected' : '' }}>
                                        {{ $dosen->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary-custom mt-1">Cari</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Judul Laporan</th>
                            <th>Tempat PKL</th>
                            <th>Dosen Pembimbing</th>
                            <th class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $index => $item)
                            @php
                                $pengajuan = $item->pengajuanPkl->first();
                                $missingProfileFields = $item->missingProfileFieldsForPklCard();
                            @endphp
                            @if($pengajuan)
                            <tr>
                                <td class="text-center">{{ $mahasiswa->firstItem() + $index }}</td>
                                <td>{{ $item->nama_mahasiswa }}</td>
                                <td>{{ $item->nim }}</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $pengajuan->judul_laporan ?? '-' }}</td>
                                <td>{{ $pengajuan->tempat_pkl ?? '-' }}</td>
                                <td>{{ $pengajuan->dosen->nama ?? '-' }}</td>
                                <td class="text-center no-print">
                                    @if ($missingProfileFields)
                                        <button type="button" class="btn btn-outline-secondary btn-sm" disabled
                                            title="Profil belum lengkap: {{ implode(', ', $missingProfileFields) }}">
                                            <i class="bi bi-exclamation-circle me-1"></i> Profil Belum Lengkap
                                        </button>
                                    @else
                                        <a href="{{ route('kaprodi.laporan-pkl.cetak-kartu', $item->id_mahasiswa) }}"
                                            class="btn btn-outline-primary btn-sm" target="_blank">
                                            <i class="bi bi-printer me-1"></i> Kartu
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data pengajuan PKL.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $mahasiswa->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <!-- Footer untuk cetak -->
        <div class="print-footer no-screen">
            <p>Jumlah Data: {{ $mahasiswa->total() }} mahasiswa</p>
            <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
            <p>Oleh: {{ auth()->user()->dosen->nama ?? 'Tidak Diketahui' }}</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
