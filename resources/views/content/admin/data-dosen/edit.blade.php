<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    {{-- PERHATIAN --}}
    {{-- SEMUA CREATE DIBUAT MENGGUNAKAN MODAL PADA INDEX --}}
    {{-- FILE INI HANYA SEBAGAI BACKUP --}}
<!-- Navbar untuk toggle sidebar di perangkat kecil -->
    <nav class="navbar navbar-dark bg-dark d-md-none">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand">Dashboard</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (offcanvas di mobile, tetap terlihat di desktop) -->
            <div class="col-md-3 col-lg-2 d-none d-md-block bg-dark text-white vh-100 p-3">
                <h4 class="text-white mb-4">Dashboard</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="{{ route('admin.dashboard.index') }}" class="nav-link text-white">Beranda</a></li>
                    <li class="nav-item"><a href="#" class="nav-link text-white">Profil</a></li>
                    <li class="nav-item"><a href="{{ route('admin.data-mahasiswa.index') }}" class="nav-link text-white">Data Mahasiswa</a></li>
                    <li class="nav-item"><a href="{{ route('admin.data-dosen.index') }}" class="nav-link text-white">Data Dosen</a></li>
                    <li class="nav-item"><a href="{{ route('admin.data-pegawai.index') }}" class="nav-link text-white">Data Pegawai</a></li>
                    <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link text-white">Keluar</a></li>
                </ul>
            </div>

            <!-- Offcanvas untuk sidebar di mobile -->
            <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="offcanvasSidebar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Dashboard</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a href="{{ route('admin.dashboard.index') }}" class="nav-link text-white">Beranda</a></li>
                        <li class="nav-item"><a href="#" class="nav-link text-white">Profil</a></li>
                        <li class="nav-item"><a href="{{ route('admin.data-mahasiswa.index') }}" class="nav-link text-white">Data Mahasiswa</a></li>
                        <li class="nav-item"><a href="{{ route('admin.data-dosen.index') }}" class="nav-link text-white">Data Dosen</a></li>
                        <li class="nav-item"><a href="{{ route('admin.data-pegawai.index') }}" class="nav-link text-white">Data Pegawai</a></li>
                        <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link text-white">Keluar</a></li>
                    </ul>
                </div>
            </div>

            <main class="col-md-9 col-lg-10 p-4">
                <h2>Edit Dosen</h2>
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <form action="{{ route('admin.data-dosen.update', $dosen->id_dosen) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama_dosen" class="form-label">Nama Dosen</label>
                        <input type="text" name="nama" id="nama_dosen" class="form-control" value="{{ $dosen->nama }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Mahasiswa</label>
                        <input type="email" name="email" class="form-control" value="{{ $dosen->email }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="no_telepon" class="form-label">No Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="{{ $dosen->no_telepon }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="kaprodi" {{ $dosen->auth->role == 'kaprodi' ? 'selected' : '' }}>Kaprodi</option>
                            <option value="dospem" {{ $dosen->auth->role == 'dospem' ? 'selected' : '' }}>Dosen Pembimbing</option>
                            <option value="direktur" {{ $dosen->auth->role == 'direktur' ? 'selected' : '' }}>Direktur</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control" />
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" />
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.data-dosen.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
