@extends('template')

@section('title', 'categorias')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <style>
        /* Agregando estilos personalizados para tema farmacéutico */
        .page-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.2);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            font-weight: 600;
            padding: 1rem 1.5rem;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            border: none;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(13, 148, 136, 0.05);
        }
        
        .breadcrumb {
            background-color: #f8f9fa;
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }
        
        .breadcrumb-item a {
            color: #0d9488;
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-item a:hover {
            color: #14b8a6;
        }
    </style>
@endpush

@section('content')

    @if (session('success'))
        <script>
            // script para que slaga la alerta 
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
            <li class="breadcrumb-item"><a href="{{ route('panel') }}"><i class="fas fa-home me-1"></i>Inicio</a></li>
            <li class="breadcrumb-item active">Categorías</li>
        </ol>
        
        <div class="mb-4">
            @can('crear-categoria')
                <!-- Botón con icono mejorado -->
                <a href="{{ route('categorias.create') }}">
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Añadir Nueva Categoría
                    </button>
                </a>
            @endcan
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-2"></i>
                Tabla de Categorías
            </div>
            <div class="card-body">
                <table id="datatablesSimple", class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th style="width: 50%;">Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categorias as $categoria)
                            <tr>
                                <td>
                                    <i class="fas fa-tag text-teal me-2"></i>
                                    {{ $categoria->caracteristica->nombre }}
                                </td>
                                <td>
                                    {{ $categoria->caracteristica->descripcion }}
                                </td>
                                <td style="width: 100px;">
                                    @if ($categoria->caracteristica->estado == 1)
                                        <span class="fw-bolder p-1 rounded bg-success text-white"
                                            style="display: block; width: 80px; margin: 0 auto; text-align: center; padding: 10px;">
                                            <i class="fas fa-check-circle me-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="fw-bolder p-1 rounded bg-secondary text-white"
                                            style="display: block; width: 80px; margin: 0 auto; text-align: center; padding: 5px;">
                                            <i class="fas fa-times-circle me-1"></i>Eliminado
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        @can('editar-categoria')
                                            <form action="{{ route('categorias.edit', ['categoria' => $categoria]) }}"
                                                method="get">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-edit me-1"></i>Editar
                                                </button>
                                            </form>
                                        @endcan

                                        @can('eliminar-categoria')
                                            @if ($categoria->caracteristica->estado == 0)
                                                <button type="button" class="btn btn-success" right; data-bs-toggle="modal"
                                                    data-bs-target="#confirmModal-{{ $categoria->id }}">
                                                    <i class="fas fa-undo me-1"></i>Restaurar
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-secondary" right;
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmModal-{{ $categoria->id }}">
                                                    <i class="fas fa-trash-alt me-1"></i>Eliminar
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            <!-- Modal -->
                            <div class="modal fade" id="confirmModal-{{ $categoria->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%); color: white;">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                <i class="fas fa-question-circle me-2"></i>Mensaje de Confirmación
                                            </h1>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            {{ $categoria->caracteristica->estado == 1 ? '¿Quieres eliminar esta categoría?' : '¿Quieres restaurar esta categoría?' }}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i>Cerrar
                                            </button>
                                            <form
                                                action="{{ route('categorias.destroy', ['categoria' => $categoria->id]) }}"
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
