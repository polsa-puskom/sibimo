@extends('layout.akademik.hasil-ujian-akademik')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Pengaturan Rentang Nilai Sidang</h2>
            <p class="text-muted mb-0">
                Atur batas minimum nilai angka untuk setiap nilai huruf dan status kelulusan.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-sliders me-2"></i> Skala Konversi Nilai
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    Batas atas dihitung otomatis dari batas minimum berikutnya. Nilai minimum 0 wajib tersedia
                    agar seluruh nilai 0–100 memiliki rentang.
                </div>

                <form method="POST" action="{{ route('akademik.skala-nilai-sidang.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Rentang Angka</th>
                                    <th style="min-width: 150px">Batas Minimum</th>
                                    <th style="min-width: 140px">Nilai Huruf</th>
                                    <th style="min-width: 170px">Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="gradeRanges">
                                @php
                                    $higherMinimum = null;
                                @endphp
                                @foreach ($ranges as $index => $range)
                                    @php
                                        $minimum = (float) ($range['nilai_min'] ?? 0);
                                        $rangeLabel = $higherMinimum === null
                                            ? number_format($minimum, 2) . ' – 100'
                                            : number_format($minimum, 2) . ' – < ' . number_format($higherMinimum, 2);
                                        $higherMinimum = $minimum;
                                    @endphp
                                    <tr>
                                        <td class="range-label">{{ $rangeLabel }}</td>
                                        <td>
                                            <input type="number" name="ranges[{{ $index }}][nilai_min]"
                                                class="form-control" min="0" max="100" step="0.01"
                                                value="{{ $range['nilai_min'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <input type="text" name="ranges[{{ $index }}][nilai_huruf]"
                                                class="form-control" maxlength="10"
                                                value="{{ $range['nilai_huruf'] ?? '' }}" required>
                                        </td>
                                        <td>
                                            <select name="ranges[{{ $index }}][keterangan]" class="form-select" required>
                                                <option value="lulus" @selected(($range['keterangan'] ?? '') === 'lulus')>Lulus</option>
                                                <option value="ujian ulang" @selected(($range['keterangan'] ?? '') === 'ujian ulang')>Ujian Ulang</option>
                                            </select>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-range">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-between">
                        <button type="button" class="btn btn-outline-primary" id="addRange">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Rentang
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const tbody = document.getElementById('gradeRanges');
            let nextIndex = {{ $ranges->count() }};

            const refreshRangeLabels = () => {
                const rows = Array.from(tbody.querySelectorAll('tr'))
                    .map((row) => {
                        const rawValue = row.querySelector('[name$="[nilai_min]"]').value.trim();
                        return { row, value: rawValue === '' ? null : Number(rawValue) };
                    })
                    .filter((range) => range.value !== null && Number.isFinite(range.value))
                    .sort((a, b) => b.value - a.value);

                rows.forEach((range, index) => {
                    const higherMinimum = index > 0 ? rows[index - 1].value : null;
                    range.row.querySelector('.range-label').textContent = higherMinimum === null
                        ? `${range.value.toFixed(2)} – 100`
                        : `${range.value.toFixed(2)} – < ${higherMinimum.toFixed(2)}`;
                });

                Array.from(tbody.querySelectorAll('tr')).forEach((row) => {
                    if (row.querySelector('[name$="[nilai_min]"]').value.trim() === '') {
                        row.querySelector('.range-label').textContent = 'Isi batas minimum';
                    }
                });
            };

            refreshRangeLabels();

            document.getElementById('addRange').addEventListener('click', () => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="range-label text-muted">Rentang ditentukan otomatis</td>
                    <td><input type="number" name="ranges[${nextIndex}][nilai_min]" class="form-control" min="0" max="100" step="0.01" required></td>
                    <td><input type="text" name="ranges[${nextIndex}][nilai_huruf]" class="form-control" maxlength="10" required></td>
                    <td>
                        <select name="ranges[${nextIndex}][keterangan]" class="form-select" required>
                            <option value="lulus">Lulus</option>
                            <option value="ujian ulang">Ujian Ulang</option>
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-outline-danger btn-sm remove-range">Hapus</button></td>
                `;
                tbody.appendChild(row);
                nextIndex += 1;
                refreshRangeLabels();
            });

            tbody.addEventListener('input', (event) => {
                if (event.target.matches('[name$="[nilai_min]"]')) {
                    refreshRangeLabels();
                }
            });

            tbody.addEventListener('click', (event) => {
                if (event.target.closest('.remove-range')) {
                    event.target.closest('tr').remove();
                    refreshRangeLabels();
                }
            });
        })();
    </script>
@endsection
