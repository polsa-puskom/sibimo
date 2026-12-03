@extends('layout.dospem.revisi-ta-dospem')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="dashboard-header">
                <h2 class="ms-5 ms-lg-0">Pemeriksaan Revisi TA</h2>
                <p class="text-muted">Daftar mahasiswa beserta berkas revisi yang melibatkan peran Anda.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($revisiList as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->mahasiswa->nim }}</td>
                                        <td>{{ $item->mahasiswa->nama_mahasiswa }}</td>
                                        <td>
                                            <a
                                                href="{{ route('dosen.revisi-ta.show', $item->id_revisi_ta) }}"
                                                class="btn btn-primary btn-sm"
                                            >
                                                <i class="bi bi-folder2-open me-1"></i> Buka Revisi
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Belum ada berkas revisi mahasiswa yang melibatkan peran Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
