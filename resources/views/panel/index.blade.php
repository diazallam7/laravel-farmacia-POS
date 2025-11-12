@extends('template')

@section('title', 'Panel')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

    @if (session('success'))
        <script>
            // script para que slaga la alerta
            let message = "{{ session('success') }}";
            Swal.fire({
                title: message,
                showClass: {
                    popup: `
      animate__animated
      animate__fadeInUp
      animate__faster
    `
                },
                hideClass: {
                    popup: `
      animate__animated
      animate__fadeOutDown
      animate__faster
    `
                }
            });
        </script>
    @endif

    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Panel</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"></li>
        </ol>
        <div class="row mt-5">
            <!-- Tarjetas de Resumen -->
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-user-group"></i><span class="m-1">Clientes</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Cliente;
                                $clientes = count(Cliente::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$clientes}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('clientes.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-tag"></i><span class="m-1">Categorías</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Categoria;
                                $categorias = count(Categoria::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$categorias}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('categorias.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-cart-shopping"></i><span class="m-1">Compras</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Compra;
                                $compras = count(Compra::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$compras}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('compras.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-prescription-bottle-medical"></i><span class="m-1">Marcas</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Marca;
                                $marcas = count(Marca::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$marcas}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('marcas.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-secondary text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-dollar-sign"></i><span class="m-1">Ventas</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Venta;
                                $ventas = count(Venta::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$ventas}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('ventas.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-user-plus"></i><span class="m-1">Usuarios</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\User;
                                $users = count(User::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$users}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('users.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-brands fa-shopify"></i><span class="m-1">Productos</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Producto;
                                $productos = count(Producto::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$productos}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('productos.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <i class="fa-solid fa-truck-fast"></i><span class="m-1">Proveedores</span>
                            </div>
                            <div class="col-4">
                                <?php
                                use App\Models\Proveedore;
                                $proveedores = count(Proveedore::all());
                                ?>
                                <p class="text-center fw-bold fs-4">{{$proveedores}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{route('proveedores.index')}}">Ver Más</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="row mt-4">
            <div class="col-12 text-center">
                <h2 class="mb-4">Gráficos</h2>
            </div>
        </div>
        <div class="row">
            <!-- Gráfico de Barras (Ventas por Mes) -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title text-center">Ventas por Mes</h3>
                        <div style="height: 300px;"> <!-- Contenedor con altura fija -->
                            <canvas id="ventasChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Gráfico de Dona (Productos más vendidos) -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title text-center">Productos + Vendidos Hoy</h3>
                        <div style="height: 300px;"> <!-- Contenedor con altura fija -->
                            <canvas id="productosChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('assets/demo/chart-bar-demo.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Cargar Ventas por Mes (Gráfico de Barras)
            fetch("/ventas-mensuales")
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById("ventasChart").getContext("2d");
                    const meses = data.map(item => item.mes);
                    const cantidades = data.map(item => item.cantidad);
    
                    new Chart(ctx, {
                        type: "bar",
                        data: {
                            labels: meses,
                            datasets: [{
                                label: "Ventas por Mes",
                                data: cantidades,
                                backgroundColor: ["#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0", "#9966FF", "#FF9F40"],
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: "#333" } },
                                y: { ticks: { color: "#333", stepSize: 1 } }
                            }
                        }
                    });
                });
    
            // Cargar Productos Más Vendidos (Gráfico de Dona)
            fetch("/productos-mas-vendidos")
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById("productosChart").getContext("2d");
                    
                    // Tomamos solo los productos del último día registrado
                    const ultimaFecha = Object.keys(data)[0];
                    const productosHoy = data[ultimaFecha] || [];
    
                    const nombres = productosHoy.map(p => p.nombre);
                    const cantidades = productosHoy.map(p => p.cantidad);
    
                    new Chart(ctx, {
                        type: "doughnut",
                        data: {
                            labels: nombres,
                            datasets: [{
                                data: cantidades,
                                backgroundColor: ["#FF6384", "#36A2EB", "#FFCE56"],
                                hoverOffset: 10
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: "left",
                                    labels: { font: { size: 14 } }
                                }
                            }
                        }
                    });
                });
        });
    </script>
@endpush
