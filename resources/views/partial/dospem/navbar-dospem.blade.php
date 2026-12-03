<nav class="navbar navbar-main navbar-expand-md fixed-top">
    <div class="container">
        <!-- Brand/Logo -->
        <a class="navbar-brand" href="{{ route('dospem.dashboard.index') }}">
            <span>Si</span>Bimo
        </a>

        <!-- Menu Profil & Keluar -->
        <div class="d-flex align-items-center">
            <div class="dropdown profile-dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="me-2 d-none d-md-block text-end">
                        <div class="fw-semibold text-dark">{{ $name }}</div>
                        <div class="small text-muted">{{ ucfirst($role) }}</div>
                    </div>
                    <div class="bg-light rounded-circle p-2">
                        <i class="bi bi-person-circle fs-5 text-primary"></i>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                    <!-- Profil -->
                    <li>
                        @if (isset($dosen))
                            <a class="dropdown-item"
                                href="{{ route('dospem.data-dosen.edit', ['id' => $dosen->id_dosen]) }}">
                                <i class="bi bi-person me-2"></i>Profil
                            </a>
                        @else
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i>Profil
                            </a>
                        @endif
                    </li>

                    <!-- Divider -->
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <!-- Tombol Switch Role -->
                    @php
                        $availableRoles = \App\Models\DosenRole::where('id_dosen', auth()->user()->id_dosen ?? null)
                            ->pluck('role')
                            ->toArray();
                    @endphp

                    @if (in_array('kaprodi', $availableRoles))
                        <li>
                            <a class="dropdown-item" href="{{ route('switch-role', ['role' => 'kaprodi']) }}">
                                <i class="bi bi-people me-2"></i>Dashboard Kaprodi
                            </a>
                        </li>
                    @endif

                    @if (in_array('direktur', $availableRoles))
                        <li>
                            <a class="dropdown-item" href="{{ route('switch-role', ['role' => 'direktur']) }}">
                                <i class="bi bi-building me-2"></i>Dashboard Direktur
                            </a>
                        </li>
                    @endif

                    @if (in_array('kaprodi', $availableRoles) || in_array('direktur', $availableRoles))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                    @endif

                    <!-- Keluar -->
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
