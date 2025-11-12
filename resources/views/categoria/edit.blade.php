@extends('template')

@section('title', 'Editar categoria')

@push('css')
<style>
    #descripcion{
        resize:none;
    }
    
    /* Estilos personalizados tema farmacéutico */
    .page-header {
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.2);
    }
    
    .form-container {
        background: white;
        border: 2px solid #0d9488;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.1);
    }
    
    .form-label {
        color: #0d9488;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .form-control:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 0.2rem rgba(13, 148, 136, 0.25);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        border: none;
        padding: 0.6rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }
    
    .btn-secondary {
        padding: 0.6rem 2rem;
        font-weight: 600;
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
<div class="container-fluid px-4">
    <!-- Encabezado con gradiente -->
    <div class="page-header">
        <h1 class="mt-0 mb-2"><i class="fas fa-edit me-2"></i>Editar Categoría</h1>
        <p class="mb-0 opacity-90">Actualiza la información de la categoría seleccionada</p>
    </div>
    
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}"><i class="fas fa-home me-1"></i>Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{route('categorias.index')}}"><i class="fas fa-tags me-1"></i>Categorías</a></li>
        <li class="breadcrumb-item active">Editar Categoría</li>    
    </ol>
    
    <!-- Contenedor del formulario con estilos mejorados -->
    <div class="form-container">
        <form action="{{route('categorias.update',['categoria'=>$categoria])}}" method="post">
            @method('PATCH')
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">
                        <i class="fas fa-tag me-1"></i>Nombre:
                    </label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{old('nombre',$categoria->caracteristica->nombre)}}">
                    @error('nombre')
                    <small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>{{$message}}</small>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="descripcion" class="form-label">
                        <i class="fas fa-align-left me-1"></i>Descripción:
                    </label>
                    @error('descripcion')
                        <small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>{{$message}}</small>
                    @enderror
                    <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{old('descripcion',$categoria->caracteristica->descripcion)}}</textarea>
                </div>

                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync-alt me-2"></i>Actualizar
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo me-2"></i>Reiniciar
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
    
@endpush
