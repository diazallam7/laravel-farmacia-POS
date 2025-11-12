@extends('template')

@section('title', 'Ver Venta')

@push('css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        /* Estilos personalizados para farmacia */
        .pharmacy-title {
            color: #0d9488;
            font-weight: 600;
        }
        
        .pharmacy-card {
            border: 2px solid #0d9488;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(13, 148, 136, 0.15);
            background: linear-gradient(to bottom, #ffffff 0%, #f0fdfa 100%);
        }
        
        .pharmacy-input-group .input-group-text {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            border: none;
            font-weight: 500;
        }
        
        .pharmacy-table-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
        }
        
        .pharmacy-footer {
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center pharmacy-title">
            <i class="fas fa-file-invoice-dollar me-2"></i>Ver Detalle de Venta
        </h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}" style="color: #0d9488;">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}" style="color: #0d9488;">Ventas</a></li>
            <li class="breadcrumb-item active">Ver Venta</li>
        </ol>
    </div>

    <div class="container w-100 border border-3 rounded p-4 mt-3" style="border-color: #0d9488 !important;">

        <div class="pharmacy-card p-3 mb-4">

            <!--Tipo de Comprobante-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-file-invoice"></i></span>
                        <input disabled type="text" class="form-control" value="Tipo de Comprobante: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ $venta->comprobante->tipo_comprobante }}">
                </div>
            </div>

            <!--Numero de Comprobante-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                        <input disabled type="text" class="form-control" value="Numero de Comprobante: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ $venta->numero_comprobante }}">
                </div>
            </div>

            <!--Cliente-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user-tag"></i></span>
                        <input disabled type="text" class="form-control" value="Cliente: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ $venta->cliente->persona->razon_social }}">
                </div>
            </div>

            
            <!--Usuario-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user-doctor"></i></span>
                        <input disabled type="text" class="form-control" value="Vendedor: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ $venta->user->name }}">
                </div>
            </div>


            <!--Fecha-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                        <input disabled type="text" class="form-control" value="Fecha: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d-m-Y') }}">
                </div>
            </div>

            <!--Hora-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                        <input disabled type="text" class="form-control" value="Hora: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" style="border-color: #0d9488;"
                        value="{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('H:i') }}">
                </div>
            </div>

            <!--Impuesto-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3 pharmacy-input-group">
                        <span class="input-group-text"><i class="fa-solid fa-percent"></i></span>
                        <input disabled type="text" class="form-control" value="Impuesto: ">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input id="input-impuesto" disabled type="text" class="form-control" 
                        style="border-color: #0d9488; background-color: #f0fdfa;" 
                        value="{{ $venta->impuesto }}">
                </div>
            </div>

        <!--Tabla producto-->
        <div class="card mb-4" style="border: 2px solid #0d9488; border-radius: 8px; overflow: hidden;">
            <div class="card-header pharmacy-table-header">
                <i class="fas fa-pills me-2"></i>
                Tabla de detalles de la Venta
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead class="pharmacy-table-header">
                        <tr>
                            <th><i class="fas fa-capsules me-1"></i>Producto</th>
                            <th><i class="fas fa-sort-numeric-up me-1"></i>Cantidad</th>
                            <th><i class="fas fa-dollar-sign me-1"></i>Precio de Venta</th>
                            <th><i class="fas fa-percentage me-1"></i>Descuento</th>
                            <th><i class="fas fa-calculator me-1"></i>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venta->productos as $item)
                            <tr>
                                <td><i class="fas fa-prescription-bottle me-2" style="color: #0d9488;"></i>{{ $item->nombre }}</td>
                                <td>{{ $item->pivot->cantidad }}</td>
                                <td>${{ number_format($item->pivot->precio_venta, 2) }}</td>
                                <td>${{ number_format($item->pivot->descuento, 2) }}</td>
                                <td class="sub-total fw-bold" style="color: #059669;">
                                    ${{number_format(($item->pivot->cantidad) * ($item->pivot->precio_venta) - ($item->pivot->descuento), 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="pharmacy-footer">
                        <tr>
                            <th colspan="5"></th>
                        </tr>
                        <tr>
                            <th colspan="4" style="color: #0d9488;"><i class="fas fa-plus me-2"></i>Sumas:</th>
                            <th id="th-sumas" style="color: #0d9488;"></th>
                        </tr>
                        <tr>
                            <th colspan="4" style="color: #0d9488;"><i class="fas fa-percent me-2"></i>IVA:</th>
                            <th id="th-iva" style="color: #0d9488;"></th>
                        </tr>
                        <tr>
                            <th colspan="4" style="color: #059669; font-size: 1.1rem;"><i class="fas fa-money-bill-wave me-2"></i>Total:</th>
                            <th id="th-total" style="color: #059669; font-size: 1.1rem;"></th>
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
                cont += parseFloat(filasSubtotal[i].innerHTML.replace('$', '').replace(',', ''));
            }
            $('#th-sumas').html('$' + cont.toFixed(2));
            $('#th-iva').html('$' + parseFloat(impuesto).toFixed(2));
            $('#th-total').html('$' + (cont + parseFloat(impuesto)).toFixed(2));
        }
    </script>
@endpush
