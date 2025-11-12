@extends('template')

@section('title', 'Compras')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <style>
        /* Estilos personalizados para tema farmacia */
        .pharmacy-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(5, 150, 105, 0.3);
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 8px;
        }
        
        .breadcrumb-item a {
            color: #0d9488;
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            color: #0f766e;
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
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Compras</li>
        </ol>
        @can('crear-compra')
        <div class="mb-4">
            <a href="{{ route('compras.create') }}"><button type="button" class="btn btn-pharmacy-primary">
                <i class="fas fa-plus-circle me-2"></i>Añadir Nueva Compra
            </button></a>
        </div>
        @endcan
        

        <div class="card mb-4">
            <div class="pharmacy-header">
                <i class="fas fa-shopping-cart me-2"></i>
                Tabla Compra
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Comprobante:</th>
                            <th>Proveedor:</th>
                            <th>Fecha y Hora:</th>
                            <th>Total</th>
                            @can('editar-compra','eliminar-compra')
                            <th>Acciones</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compras as $item)
                            <tr>
                                <td>
                                    <p class="fw-semibold mb-1">{{$item->comprobante->tipo_comprobante}}</p>
                                    <p class="text-muted mb-0">{{$item->numero_comprobante}}</p>
                                </td>
                                <td>
                                    <p class="fw-semibold mb-1">{{ucfirst($item->proveedore->persona->tipo_persona)}}</p>
                                    <p class="text-muted mb-0">{{$item->proveedore->persona->razon_social}}</p>
                                </td>
                                <td>
                                    {{
                                    \Carbon\Carbon::parse($item->fecha_hora)->format('d-m-Y') .'    '.
                                    \Carbon\Carbon::parse($item->fecha_hora)->format('H:i')
                                    }}
                                </td>
                                <td>
                                    {{$item->total}}
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">

                                        @can('mostrar-compra')
                                        <form action="{{route('compras.show', ['compra'=>$item])}}">
                                            <button type="submit" class="btn btn-pharmacy-success">
                                                <i class="fas fa-eye me-1"></i>Ver
                                            </button>
                                        </form>
                                        @endcan
                                        @can('eliminar-compra')
                                        <button type="button" class="btn btn-secondary ms-1" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal-{{ $item->id }}">
                                            <i class="fas fa-trash-alt me-1"></i>Eliminar
                                        </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>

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
                                            ¿Quieres eliminar este registro?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cerrar</button>
                                            <form action="{{ route('compras.destroy', ['compra' => $item->id]) }}"
                                                method="post">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-danger">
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
