<div class="sidebar" id="mainSidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4><i class="bi bi-menu-button-wide"></i> Menu</h4>
        <button class="btn btn-sm d-md-none" id="closeSidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <ul class="nav flex-column">

        <!-- Menu utama -->
        <li class="nav-item">
            <a href="{{ route('perpustakaan.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('perpustakaan.distribusi-pkl.index') }}" class="nav-link distribusi">
                <i class="bi bi-pencil-square"></i>Distribusi PKL
            </a>
        </li>

    </ul>
</div>
