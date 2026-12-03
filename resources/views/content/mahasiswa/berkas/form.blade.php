@extends('layout.mahasiswa.profil-mahasiswa')
@section('content')
    <main class="main-content">
        <div class="dashboard-header mb-4">
            <h2>Kelengkapan Berkas</h2>
            <p class="text-muted">Unggah dan kelola berkas pendukung mahasiswa.</p>
        </div>

        <div class="dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-folder2-open me-2"></i> Kelengkapan Berkas
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('mahasiswa.berkas-mahasiswa.upload') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="kk" class="form-label">Kartu Keluarga (PDF)</label>
                        <input type="file" id="kk" name="kk" class="form-control" accept="application/pdf">
                        @if ($mahasiswa->berkas && $mahasiswa->berkas->kk)
                            <a href="{{ asset('storage/berkas/kk/' . $mahasiswa->berkas->kk) }}" target="_blank"
                                class="btn btn-outline-success btn-sm mt-2">Lihat KK</a>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="akte_kelahiran" class="form-label">Akte Kelahiran (PDF)</label>
                        <input type="file" id="akte_kelahiran" name="akte_kelahiran" class="form-control"
                            accept="application/pdf">
                        @if ($mahasiswa->berkas && $mahasiswa->berkas->akte_kelahiran)
                            <a href="{{ asset('storage/berkas/akte_kelahiran/' . $mahasiswa->berkas->akte_kelahiran) }}"
                                target="_blank" class="btn btn-outline-success btn-sm mt-2">Lihat Akte</a>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="ijasah" class="form-label">Ijazah SLTA (PDF)</label>
                        <input type="file" id="ijasah" name="ijasah" class="form-control" accept="application/pdf">
                        @if ($mahasiswa->berkas && $mahasiswa->berkas->ijasah)
                            <a href="{{ asset('storage/berkas/ijasah/' . $mahasiswa->berkas->ijasah) }}" target="_blank"
                                class="btn btn-outline-success btn-sm mt-2">Lihat Ijazah</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary-custom">Simpan Berkas</button>
                </form>
            </div>
        </div>
    </main>

    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
