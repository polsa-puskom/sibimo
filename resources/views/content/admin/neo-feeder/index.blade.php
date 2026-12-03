@extends('layout.admin.dashboard-admin')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>GET NEO Feeder</h2>
            <p class="text-muted">Ambil dan tinjau data Tahun Akademik, Program Studi, mahasiswa aktif, dan dosen aktif sebelum sinkronisasi.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mx-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-plug"></i> Koneksi Feeder</div>
            <div class="card-body">
                <p class="mb-2"><strong>URL API:</strong> <code>{{ $feederUrl }}</code></p>
                @if (!$configured)
                    <div class="alert alert-warning mb-3">
                        API belum siap digunakan. Periksa URL, kredensial, dan status integrasi pada menu Konfigurasi API.
                    </div>
                @endif
                @unless ($integrationActive)
                    <div class="alert alert-secondary">Integrasi NEO Feeder sedang dinonaktifkan.</div>
                @endunless

                @if ($allowInsecureHttp && str_starts_with(strtolower($feederUrl), 'http://'))
                    <div class="alert alert-danger">
                        Koneksi HTTP aktif tanpa enkripsi. Username, password, token, dan data Feeder dapat disadap atau diubah selama transit, terutama melalui internet publik. Gunakan HTTPS bila tersedia.
                    </div>
                @endif

                <p class="text-muted small mb-3">
                    Sinkronisasi mencocokkan prodi dengan kode prodi, mahasiswa dengan NIM, dan dosen dengan NUPTK.
                    Data lokal yang tidak ditemukan di Feeder tidak dihapus. Sinkron mahasiswa memakai kode prodi yang sudah ada di SIBIMO;
                    sinkronkan Prodi terlebih dahulu bila diperlukan. Role dosen tetap ditetapkan manual oleh Admin.
                </p>
                <form method="POST" action="{{ route('admin.neo-feeder.preview') }}">
                    @csrf
                    <button class="btn btn-primary" type="submit" @disabled(!$configured)>
                        <i class="bi bi-cloud-download"></i> GET dan Preview
                    </button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.neo-feeder.configuration') }}">
                        <i class="bi bi-gear"></i> Konfigurasi API
                    </a>
                </form>
            </div>
        </div>

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-list-check"></i> Pilih Data untuk Data Master</div>
            <div class="card-body">
                <ul class="nav nav-tabs mb-3" role="tablist">
                    @foreach ([
                        'mahasiswa' => ['Mahasiswa', 'bi-person'],
                        'prodi' => ['Program Studi', 'bi-diagram-3'],
                        'dosen' => ['Dosen', 'bi-person-badge'],
                        'tahun-akademik' => ['Tahun Akademik', 'bi-calendar-range'],
                    ] as $resource => $tab)
                        <li class="nav-item">
                            <button class="nav-link {{ (session('neo_feeder_active_resource', 'mahasiswa')) === $resource ? 'active' : '' }}"
                                data-bs-toggle="tab" data-bs-target="#neo-{{ $resource }}" type="button" role="tab">
                                <i class="bi {{ $tab[1] }}"></i> {{ $tab[0] }}
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content">
                    @foreach ([
                        'mahasiswa' => 'Mahasiswa',
                        'prodi' => 'Program Studi',
                        'dosen' => 'Dosen',
                        'tahun-akademik' => 'Tahun Akademik',
                    ] as $resource => $label)
                        <div class="tab-pane fade {{ (session('neo_feeder_active_resource', 'mahasiswa')) === $resource ? 'show active' : '' }}" id="neo-{{ $resource }}" role="tabpanel">
                            @if ($resource === 'mahasiswa')
                                <form method="POST" action="{{ route('admin.neo-feeder.preview-resource', $resource) }}" class="row g-2 mb-3">
                                    @csrf
                                    <div class="col-md-4">
                                        <label class="form-label">Angkatan</label>
                                        <input type="number" name="angkatan" class="form-control"
                                            value="{{ request('angkatan', request('tahun_masuk')) }}" placeholder="Contoh: 2024">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Program Studi</label>
                                        <select name="id_prodi" class="form-select">
                                            <option value="">Semua Program Studi</option>
                                            @foreach ($prodiOptions as $prodi)
                                                <option value="{{ $prodi->id_prodi }}" @selected((string) request('id_prodi') === (string) $prodi->id_prodi)>
                                                    {{ $prodi->kd_prodi }} - {{ $prodi->nama_prodi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button class="btn btn-primary" type="submit" @disabled(!$configured)>
                                            <i class="bi bi-cloud-download"></i> Ambil Data Mahasiswa
                                        </button>
                                    </div>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.neo-feeder.preview-resource', $resource) }}" class="mb-3">
                                    @csrf
                                    <button class="btn btn-primary" type="submit" @disabled(!$configured)>
                                        <i class="bi bi-cloud-download"></i> Ambil Data {{ $label }}
                                    </button>
                                </form>
                            @endif

                            @if (session('neo_feeder_resource_preview') && session('neo_feeder_resource_preview.resource') === $resource)
                                @php($resourcePreview = session('neo_feeder_resource_preview'))
                                <form method="POST" action="{{ route('admin.neo-feeder.import-selected', $resource) }}"
                                    onsubmit="return confirm('Impor data yang dicentang ke data master SIBIMO?');">
                                    @csrf
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">{{ count($resourcePreview['rows']) }} data ditemukan</span>
                                        <button type="button" class="btn btn-outline-primary btn-sm neo-select-all-button">
                                            <i class="bi bi-check2-square"></i> Pilih Semua
                                        </button>
                                        <button class="btn btn-success btn-sm" type="submit">
                                            <i class="bi bi-download"></i> Import yang Dicentang
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width:40px"><input type="checkbox" class="form-check-input neo-select-all"></th>
                                                    <th>Nama</th>
                                                    <th>Kode/NIM/NUPTK</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($resourcePreview['rows'] as $row)
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="selected[]" value="{{ $row['key'] }}"
                                                                class="form-check-input neo-row-check">
                                                        </td>
                                                        <td>{{ $row['name'] ?: '-' }}</td>
                                                        <td>{{ $row['code'] ?? $row['key'] ?: '-' }}</td>
                                                        <td>{{ $row['status'] ?: '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="4" class="text-center text-muted">Tidak ada data yang cocok.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if (session('neo_feeder_preview'))
            @php($preview = session('neo_feeder_preview'))
            <div class="card dashboard-card-status mx-3 mb-4">
                <div class="card-header-custom"><i class="bi bi-eye"></i> Preview data Feeder</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr><th>Jenis Data</th><th>Total dari Feeder</th><th>Dipilih</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>Tahun Akademik</td><td>{{ $preview['counts']['tahun_ajaran'] }}</td><td>{{ $preview['counts']['tahun_ajaran'] }} tahun</td></tr>
                                <tr><td>Program Studi</td><td>{{ $preview['counts']['prodi'] }}</td><td>{{ $preview['counts']['prodi'] }}</td></tr>
                                <tr><td>Mahasiswa</td><td>{{ $preview['counts']['mahasiswa_total'] }}</td><td>{{ $preview['counts']['mahasiswa_aktif'] }} aktif</td></tr>
                                <tr><td>Dosen</td><td>{{ $preview['counts']['dosen_total'] }}</td><td>{{ $preview['counts']['dosen_aktif'] }} aktif</td></tr>
                            </tbody>
                        </table>
                    </div>

                    @foreach (['tahun_ajaran' => 'Contoh Tahun Akademik', 'prodi' => 'Contoh Program Studi', 'mahasiswa' => 'Contoh Mahasiswa Aktif', 'dosen' => 'Contoh Dosen Aktif'] as $key => $heading)
                        <h6 class="mt-4">{{ $heading }}</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tbody>
                                    @forelse ($preview['samples'][$key] as $sample)
                                        <tr>
                                            @foreach ($sample as $value)
                                                <td>{{ $value }}</td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr><td class="text-muted">Tidak ada data untuk ditampilkan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endforeach

                    <div class="alert alert-info">
                        Menekan sinkronisasi akan mengambil data terbaru dari Feeder dan menambah/memperbarui data yang cocok.
                        Sandi awal akun baru: mahasiswa <code>mahasiswa123</code>, dosen <code>dosen123</code>.
                        Dosen baru belum mendapat role sampai Admin menetapkannya.
                    </div>
                    <form method="POST" action="{{ route('admin.neo-feeder.sync') }}"
                        onsubmit="return confirm('Sinkronkan data terbaru dari NEO Feeder sekarang?');">
                        @csrf
                        <button class="btn btn-success" type="submit" @disabled(!$configured)>
                            <i class="bi bi-arrow-repeat"></i> Konfirmasi Sinkronisasi
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if (session('neo_feeder_result'))
            @php($result = session('neo_feeder_result'))
            <div class="card dashboard-card-status mx-3 mb-4">
                <div class="card-header-custom"><i class="bi bi-check2-circle"></i> Hasil Sinkronisasi</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr><th>Jenis Data</th><th>Baru</th><th>Diperbarui</th><th>Akun dibuat</th><th>Dilewati</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Tahun Akademik</td>
                                    <td>{{ $result['tahun_ajaran']['created'] }}</td>
                                    <td>{{ $result['tahun_ajaran']['updated'] }}</td>
                                    <td>-</td>
                                    <td>{{ $result['tahun_ajaran']['skipped'] }}</td>
                                </tr>
                                <tr>
                                    <td>Program Studi</td>
                                    <td>{{ $result['prodi']['created'] }}</td>
                                    <td>{{ $result['prodi']['updated'] }}</td>
                                    <td>-</td>
                                    <td>{{ $result['prodi']['skipped'] }}</td>
                                </tr>
                                <tr>
                                    <td>Mahasiswa aktif</td>
                                    <td>{{ $result['mahasiswa']['created'] }}</td>
                                    <td>{{ $result['mahasiswa']['updated'] }}</td>
                                    <td>{{ $result['mahasiswa']['accounts_created'] }}</td>
                                    <td>{{ $result['mahasiswa']['skipped'] }}</td>
                                </tr>
                                <tr>
                                    <td>Dosen aktif</td>
                                    <td>{{ $result['dosen']['created'] }}</td>
                                    <td>{{ $result['dosen']['updated'] }}</td>
                                    <td>{{ $result['dosen']['accounts_created'] }}</td>
                                    <td>{{ $result['dosen']['skipped'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @if ($result['dosen']['without_email'] > 0)
                        <div class="alert alert-warning mb-0">
                            {{ $result['dosen']['without_email'] }} data dosen tidak memiliki email unik; datanya disimpan tetapi akun login tidak dibuat.
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-calendar-range"></i> Tahun Akademik</div>
            <div class="card-body">
                <p class="text-muted small">Status NEO Feeder hanya ditampilkan sebagai referensi. Periode aktif SIBIMO dikelola terpisah dan tidak menggantikan filter tahun angkatan mahasiswa.</p>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr><th>No</th><th>Tahun Akademik</th><th>Status NEO Feeder</th><th>Status SIBIMO</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($academicPeriods as $index => $period)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $period->nama_tahun_ajaran ?: $period->id_feeder }}</td>
                                    <td>
                                        <span class="badge {{ $period->feeder_aktif ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $period->feeder_aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $period->aktif ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $period->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        @unless ($period->aktif)
                                            <form method="POST" action="{{ route('admin.neo-feeder.period.activate', $period->id_tahun_akademik) }}">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-sm btn-outline-primary" type="submit">Jadikan Aktif</button>
                                            </form>
                                        @else
                                            <span class="text-muted">Periode aktif</span>
                                        @endunless
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data. Jalankan GET dan sinkronisasi NEO Feeder terlebih dahulu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateNeoSelectionCount(table) {
        const form = table.closest('form');
        if (!form) {
            return;
        }

        const checkboxes = table.querySelectorAll('.neo-row-check');
        const selected = table.querySelectorAll('.neo-row-check:checked').length;
        const importButton = form.querySelector('button[type="submit"]');
        const headerCheckbox = table.querySelector('.neo-select-all');

        if (headerCheckbox) {
            headerCheckbox.checked = checkboxes.length > 0 && selected === checkboxes.length;
            headerCheckbox.indeterminate = selected > 0 && selected < checkboxes.length;
        }

        if (importButton) {
            importButton.innerHTML = '<i class="bi bi-download"></i> Import ' + selected + ' Terpilih';
        }
    }

    document.querySelectorAll('.neo-select-all').forEach(function (selectAll) {
        selectAll.addEventListener('change', function () {
            const table = selectAll.closest('table');
            table.querySelectorAll('.neo-row-check').forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });
            updateNeoSelectionCount(table);
        });
    });

    document.querySelectorAll('.neo-select-all-button').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = button.closest('form');
            const table = form.querySelector('table');
            const checkboxes = table.querySelectorAll('.neo-row-check');
            const shouldSelect = Array.from(checkboxes).some(function (checkbox) {
                return !checkbox.checked;
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = shouldSelect;
            });

            const headerCheckbox = table.querySelector('.neo-select-all');
            if (headerCheckbox) {
                headerCheckbox.checked = shouldSelect;
            }

            button.innerHTML = shouldSelect
                ? '<i class="bi bi-x-square"></i> Batalkan Semua'
                : '<i class="bi bi-check2-square"></i> Pilih Semua';
            updateNeoSelectionCount(table);
        });
    });

    document.querySelectorAll('.neo-row-check').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            updateNeoSelectionCount(checkbox.closest('table'));
        });
    });
});
</script>
