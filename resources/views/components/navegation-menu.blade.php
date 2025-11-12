<style>
    .pharmacy-sidebar {
        background: linear-gradient(180deg, #0f766e 0%, #0d9488 100%) !important;
    }
    .pharmacy-sidebar .sb-sidenav-menu-heading {
        color: #99f6e4 !important;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    .pharmacy-sidebar .nav-link {
        color: #d1fae5 !important;
        transition: all 0.3s ease;
    }
    .pharmacy-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
        border-left: 3px solid #5eead4;
    }
    .pharmacy-sidebar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
        border-left: 3px solid #5eead4;
    }
    .pharmacy-sidebar .sb-nav-link-icon {
        color: #5eead4 !important;
    }
    .pharmacy-sidebar .sb-sidenav-collapse-arrow {
        color: #99f6e4 !important;
    }
    .pharmacy-sidebar .sb-sidenav-menu-nested .nav-link {
        padding-left: 3rem;
        font-size: 0.9rem;
    }
    .pharmacy-sidebar .sb-sidenav-footer {
        background-color: rgba(0, 0, 0, 0.2) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #ffffff !important;
    }
    .pharmacy-sidebar .sb-sidenav-footer .small {
        color: #99f6e4 !important;
    }
</style>

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion pharmacy-sidebar" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                
                <div class="sb-sidenav-menu-heading">Inicio</div>
                <a class="nav-link" href="{{ route('panel') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-house-medical"></i></div>
                    Panel
                </a>
                <div class="sb-sidenav-menu-heading">Módulos</div>

                @can('ver-compra')
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                    Compras
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{route('compras.index')}}">
                            <i class="fas fa-list me-2"></i>Ver
                        </a>
                        <a class="nav-link" href="{{route('compras.create')}}">
                            <i class="fas fa-plus-circle me-2"></i>Crear
                        </a>
                    </nav>
                </div>
                @endcan

                @can('ver-venta')
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseVenta" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                    Ventas
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseVenta" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{route('ventas.index')}}">
                            <i class="fas fa-list me-2"></i>Ver
                        </a>
                        <a class="nav-link" href="{{route('ventas.create')}}">
                            <i class="fas fa-plus-circle me-2"></i>Crear
                        </a>
                    </nav>
                </div>
                @endcan

                @can('ver-categoria')
                <a class="nav-link" href="{{ route('categorias.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                    Categorías
                </a>
                @endcan
                
                @can('ver-marca')
                <a class="nav-link" href="{{ route('marcas.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-prescription-bottle-medical"></i></div>
                    Marcas
                </a>
                @endcan
               
                @can('ver-presentacione')
                <a class="nav-link" href="{{ route('presentaciones.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-capsules"></i></div>
                    Presentaciones
                </a>
                @endcan
             
                @can('ver-producto')
                <a class="nav-link" href="{{ route('productos.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-pills"></i></div>
                    Productos
                </a>
                @endcan
                
                @can('ver-cliente')
                <a class="nav-link" href="{{ route('clientes.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Clientes
                </a>     
                @endcan
               
                @can('ver-proveedore')
                <a class="nav-link" href="{{ route('proveedores.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck-medical"></i></div>
                    Proveedores
                </a> 
                @endcan
                      
                
                <div class="sb-sidenav-menu-heading">Administración</div>
                @can('ver-user')
                <a class="nav-link" href="{{ route('users.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-doctor"></i></div>
                    Usuarios
                </a>     
                @endcan
                 
                @can('ver-role')
                <a class="nav-link" href="{{ route('roles.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-shield"></i></div>
                    Roles
                </a> 
                @endcan
                     
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Bienvenido:</div>
            <strong>{{auth()->user()->name}}</strong>
        </div>
    </nav>
</div>
