<style>
    .pharmacy-navbar {
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%) !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .pharmacy-navbar .navbar-brand {
        font-weight: 600;
        font-size: 1.3rem;
        color: #ffffff !important;
    }
    .pharmacy-navbar .navbar-brand i {
        color: #ffffff;
        margin-right: 8px;
    }
    .pharmacy-navbar .btn-link {
        color: #ffffff !important;
    }
    .pharmacy-navbar .nav-link {
        color: #ffffff !important;
    }
    .pharmacy-navbar .dropdown-menu {
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>

<nav class="sb-topnav navbar navbar-expand pharmacy-navbar">
    <a class="navbar-brand ps-3" href="{{ route('panel') }}">
        <i class="fas fa-pills"></i> FarmaPOS
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="d-flex ms-auto">
        <ul class="navbar-nav">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-md fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{ route('profiles.index') }}">
                        <i class="fas fa-cog me-2"></i>Configuraciones
                    </a></li>
                    <li><a class="dropdown-item" href="#!">
                        <i class="fas fa-clipboard-list me-2"></i>Registro de Actividad
                    </a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                    </a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
