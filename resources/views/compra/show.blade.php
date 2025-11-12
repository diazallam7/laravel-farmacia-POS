@extends('template')

@section('title', 'Ver Compra')

@push('css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        /* Estilos personalizados para tema farmacia */
        .pharmacy-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 2px solid #e5e7eb;
        }
        
        .pharmacy-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .input-group-text {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            border: none;
            font-weight: 500;
        }
        
        .form-control:disabled {
            background-color: #f9fafb;
            border-color: #14b8a6;
        }
        
        .table thead {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
        }
        
        .breadcrumb-item a {
            color: #0d9488;
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            color: #0f766e;
        }
        
        h1 {
            color: #0d9488;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Ver Compras</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
            <li class="breadcrumb-item active">Ver Compras</li>
        </ol>
    </div>

    <div class="container w-100 border border-3 rounded p-4 mt-3 pharmacy-card">

        <div class="card p-2 mb-4" style="border: none;">

            <!--Tipo de Comprobante-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-file-invoice"></i></span>
                        <input disabled type="text" class="form-control" value="Tipo de Comprobante: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ $compra->comprobante->tipo_comprobante }}">
                </div>
            </div>

            <!--Numero de Comprobante-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                        <input disabled type="text" class="form-control" value="Numero de Comprobante: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" value="{{ $compra->numero_comprobante }}">
                </div>
            </div>

            <!--Proveedor-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-truck-medical"></i></span>
                        <input disabled type="text" class="form-control" value="Proveedor: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ $compra->proveedore->persona->razon_social }}">
                </div>
            </div>

            <!--Fecha-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                        <input disabled type="text" class="form-control" value="Fecha: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($compra->fecha_hora)->format('d-m-Y') }}">
                </div>
            </div>

            <!--Hora-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                        <input disabled type="text" class="form-control" value="Hora: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($compra->fecha_hora)->format('H:i') }}">
                </div>
            </div>

            <!--Impuesto-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-percent"></i></span>
                        <input disabled type="text" class="form-control" value="Impuesto: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input id="input-impuesto" disabled type="text" class="form-control" value="{{ $compra->impuesto }}">
                </div>
            </div>

        </div>

        <!--Tabla producto-->
        <div class="card mb-4" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div class="pharmacy-header">
                <i class="fas fa-pills me-2"></i>
                Tabla de detalles de la compra
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio de Compra</th>
                            <th>Precio de Venta</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compra->productos as $item)
                            <tr>
                                <td>{{ $item->nombre }}</td>
                                <td>{{ $item->pivot->cantidad }}</td>
                                <td>{{ $item->pivot->precio_compra }}</td>
                                <td>{{ $item->pivot->precio_venta }}</td>
                                <td class="sub-total">{{ $item->pivot->cantidad * $item->pivot->precio_compra }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5"></th>
                        </tr>
                        <tr>
                            <th colspan="4">Sumas:</th>
                            <th id="th-sumas"></th>
                        </tr>
                        <tr>
                            <th colspan="4">Iva:</th>
                            <th id="th-iva"></th>
                        </tr>
                        <tr>
                            <th colspan="4">Total:</th>
                            <th id="th-total"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

@endsection

@push('js')
    <script>
        //variables
        let filasSubtotal = document.getElementsByClassName('sub-total');
        let cont = 0;
        let impuesto = $('#input-impuesto').val();

        $(document).ready(function() {
            calcularValores();
        });

        function calcularValores() {
            for (let i = 0; i < filasSubtotal.length; i++) {
                cont += parseFloat(filasSubtotal[i].innerHTML);
            }
            $('#th-sumas').html(cont);
            $('#th-iva').html(impuesto);
            $('#th-total').html(cont + parseFloat(impuesto));
        }
    </script>
@endpush
