@extends('template')

@section('title', 'Ver Ventas')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <style>
        /* Estilos personalizados para farmacia */
        .pharmacy-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 4px rgba(13, 148, 136, 0.1);
        }
        
        .pharmacy-card {
            border: 2px solid #0d9488;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .btn-pharmacy-primary {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-pharmacy-primary:hover {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(13, 148, 136, 0.3);
        }
        
        .btn-pharmacy-success {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            color: white;
        }
        
        .btn-pharmacy-success:hover {
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
        }
        
        .btn-pharmacy-danger {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            border: none;
            color: white;
        }
        
        .btn-pharmacy-danger:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
        }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <script>
            // script para que salga la alerta
            let message = "{{ session('success') }}";
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: message
            });
        </script>
    @endif

    <div class="container-fluid px-4">
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}" style="color: #0d9488;">Inicio</a></li>
            <li class="breadcrumb-item active">Ventas</li>
        </ol>
        <div class="mb-4">
            <a href="{{ route('ventas.create') }}">
                <button type="button" class="btn btn-pharmacy-primary">
                    <i class="fas fa-plus-circle me-2"></i>Añadir Nueva Venta
                </button>
            </a>
        </div>

        <div class="pharmacy-card mb-4">
            <div class="pharmacy-header">
                <i class="fas fa-table me-2"></i>
                Tabla de Ventas Registradas
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped">
                    <thead style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%); color: white;">
                        <tr>
                            <th><i class="fas fa-file-invoice me-1"></i>Comprobante:</th>
                            <th><i class="fas fa-user-tag me-1"></i>Cliente:</th>
                            <th><i class="fas fa-calendar-alt me-1"></i>Fecha y Hora:</th>
                            <th><i class="fas fa-user-doctor me-1"></i>Usuario:</th>
                            <th><i class="fas fa-dollar-sign me-1"></i>Total:</th>
                            <th><i class="fas fa-cogs me-1"></i>Acciones:</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ventas as $item)
                            <tr>
                                <td>
                                    <p class="fw-semibold mb-1" style="color: #0d9488;">
                                        <i class="fas fa-receipt me-1"></i>{{ $item->comprobante->tipo_comprobante }}
                                    </p>
                                    <p class="text-muted mb-0">{{ $item->numero_comprobante }}</p>
                                </td>
                                <td>
                                    <p class="fw-semibold mb-1" style="color: #059669;">{{ ucfirst($item->cliente->persona->tipo_persona) }}</p>
                                    <p class="text-muted mb-0">{{ $item->cliente->persona->razon_social }}</p>
                                </td>
                                <td>
                                    <i class="fas fa-clock me-1" style="color: #0d9488;"></i>
                                    {{ \Carbon\Carbon::parse($item->fecha_hora)->format('d-m-Y') .
                                        '    ' .
                                        \Carbon\Carbon::parse($item->fecha_hora)->format('H:i') }}
                                </td>
                                <td>
                                    <i class="fas fa-user-circle me-1" style="color: #0d9488;"></i>{{$item->user->name}}
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); font-size: 0.9rem;">
                                        ${{ number_format($item->total, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <form action="{{ route('ventas.show', ['venta' => $item]) }}">
                                            <button type="submit" class="btn btn-pharmacy-success btn-sm">
                                                <i class="fas fa-eye me-1"></i>Ver
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal-{{ $item->id }}">
                                            <i class="fas fa-trash-alt me-1"></i>Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal de confirmación con estilos farmacia -->
                            <div class="modal fade" id="confirmModal-{{ $item->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%); color: white;">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                <i class="fas fa-exclamation-triangle me-2"></i>Mensaje de Confirmación
                                            </h1>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <i class="fas fa-question-circle me-2" style="color: #0d9488;"></i>
                                            ¿Quieres eliminar este registro?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i>Cerrar
                                            </button>
                                            <form action="{{ route('ventas.destroy', ['venta' => $item->id]) }}"
                                                method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-pharmacy-danger">
                                                    <i class="fas fa-check me-1"></i>Confirmar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush
