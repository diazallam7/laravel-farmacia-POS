@extends('template')

@section('title', 'Crear Venta')

@push('css')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Estilos personalizados para farmacia */
        .pharmacy-header-primary {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: white;
            padding: 0.75rem;
            text-align: center;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(13, 148, 136, 0.2);
        }
        
        .pharmacy-header-success {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            padding: 0.75rem;
            text-align: center;
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(5, 150, 105, 0.2);
        }
        
        .pharmacy-border-primary {
            border: 3px solid #0d9488;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(13, 148, 136, 0.1);
        }
        
        .pharmacy-border-success {
            border: 3px solid #059669;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(5, 150, 105, 0.1);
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
        
        .pharmacy-table-header {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%) !important;
            color: white !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center" style="color: #0d9488;">
            <i class="fas fa-cash-register me-2"></i>Realizar Venta
        </h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}" style="color: #0d9488;">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}" style="color: #0d9488;">Ventas</a></li>
            <li class="breadcrumb-item active">Realizar Venta</li>
        </ol>
    </div>

    <form action="{{ route('ventas.store') }}" method="post">
        @csrf
        <div class="container mt-4">
            <div class="row gy-4">

                <!--Venta Producto -->
                <div class="col-md-8">
                    <div class="pharmacy-header-primary">
                        <i class="fas fa-pills me-2"></i>Detalles de la Venta
                    </div>
                    <!--Producto-->
                    <div class="p-3 pharmacy-border-primary">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="form-label" style="color: #0d9488; font-weight: 600;">
                                    <i class="fas fa-search me-1"></i>Buscar Producto:
                                </label>
                                <select name="producto_id" id="producto_id" class="form-control selectpicker"
                                    data-live-search="true" data-size="1" title="Buscar Producto">
                                    @foreach ($productos as $item)
                                        <option value="{{ $item->id }}-{{ $item->stock }}-{{ $item->precio_venta }}">
                                            {{ $item->codigo . ' ' . $item->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('proveedore_id')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end mb-4">
                                <div class="col-md-6 mb-2">
                                    <div class="row">
                                        <label for="stock" class="form-label col-sm-4" style="color: #0d9488; font-weight: 600;">
                                            <i class="fas fa-boxes me-1"></i>En Stock:
                                        </label>
                                        <div class="col-sm-8">
                                            <input disabled id="stock" type="text" class="form-control" style="border-color: #0d9488;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Cantidad-->

                            <div class="col-md-4 mb-2">
                                <label for="cantidad" class="form-label" style="color: #0d9488; font-weight: 600;">
                                    <i class="fas fa-sort-numeric-up me-1"></i>Cantidad:
                                </label>
                                <input type="number" name="cantidad" id="cantidad" class="form-control" style="border-color: #0d9488;">
                            </div>

                            <!--Precio de Venta-->

                            <div class="col-md-4 mb-2">
                                <label for="precio_venta" class="form-label" style="color: #0d9488; font-weight: 600;">
                                    <i class="fas fa-dollar-sign me-1"></i>Precio de Venta:
                                </label>
                                <input disabled type="number" name="precio_venta" id="precio_venta" class="form-control"
                                    step="0.1" style="border-color: #0d9488;">
                            </div>

                            <!--Descuento-->

                            <div class="col-md-4 mb-2">
                                <label for="descuento" class="form-label" style="color: #0d9488; font-weight: 600;">
                                    <i class="fas fa-percentage me-1"></i>Descuento:
                                </label>
                                <input type="number" name="descuento" id="descuento" class="form-control" style="border-color: #0d9488;">
                            </div>

                            <div class="col-md-12 mb-2 mt-2 text-center">
                                <button id="btn_agregar" class="btn btn-pharmacy-primary" type="button">
                                    <i class="fas fa-plus-circle me-2"></i>Agregar
                                </button>
                            </div>

                            <!--Tabla detalle venta-->
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="tabla_detalle" class="table table-hover">
                                        <thead class="pharmacy-table-header">
                                            <tr>
                                                <th>#</th>
                                                <th><i class="fas fa-capsules me-1"></i>Producto</th>
                                                <th><i class="fas fa-sort-numeric-up me-1"></i>Cantidad</th>
                                                <th><i class="fas fa-dollar-sign me-1"></i>Precio Venta</th>
                                                <th><i class="fas fa-percentage me-1"></i>Descuento</th>
                                                <th><i class="fas fa-calculator me-1"></i>Subtotal</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tbody>
                                        <tfoot style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
                                            <tr>
                                                <th></th>
                                                <th colspan="4" style="color: #0d9488;"><i class="fas fa-plus me-2"></i>Sumas</th>
                                                <th colspan="2" style="color: #0d9488;"><span id="sumas">0</span></th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th colspan="4" style="color: #0d9488;"><i class="fas fa-percent me-2"></i>IVA %</th>
                                                <th colspan="2" style="color: #0d9488;"><span id="iva">0</span></th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th colspan="4" style="color: #059669; font-weight: 600;"><i class="fas fa-money-bill-wave me-2"></i>Total</th>
                                                <th colspan="2" style="color: #059669; font-weight: 600;">
                                                    <input type="hidden" name="total" value="0" id="inputTotal">
                                                    <span id="total">0</span>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 mb-2">
                                <button id="cancelar" type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    <i class="fas fa-times-circle me-2"></i>Cancelar Venta
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Venta-->
                <div class="col-md-4">
                    <div class="pharmacy-header-success">
                        <i class="fas fa-info-circle me-2"></i>Datos Generales
                    </div>
                    <div class="p-3 pharmacy-border-success">
                        <div class="row">
                            <!--Cliente-->
                            <div class="col-md-12 mb-2">
                                <label for="cliente_id" class="form-label" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-user-tag me-1"></i>Cliente:
                                </label>
                                <select name="cliente_id" id="cliente_id" class="form-control selectpicker show-tick"
                                    data-live-search="true" title="Selecciona" data-size="2">
                                    @foreach ($clientes as $item)
                                        <option value="{{ $item->id }}">{{ $item->persona->razon_social }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cliente_id')
                                    <small class="text-danger"></small>
                                @enderror
                            </div>
                            <!--Tipo Comprobante-->
                            <div class="col-md-12 mb-2">
                                <label for="comprobante_id" class="form-label" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-file-invoice me-1"></i>Comprobante:
                                </label>
                                <select name="comprobante_id" id="comprobante_id"
                                    class="form-control selectpicker show-tick" title="Selecciona">
                                    @foreach ($comprobantes as $item)
                                        <option value="{{ $item->id }}">{{ $item->tipo_comprobante }}</option>
                                    @endforeach
                                </select>
                                @error('comprobante_id')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!--Numero Comprobante-->
                            <div class="col-md-12 mb-2">
                                <label for="numero_comprobante" class="form-label" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-hashtag me-1"></i>Nro de Comprobante:
                                </label>
                                <input required type="text" name="numero_comprobante" id="numero_comprobante"
                                    class="form-control" style="border-color: #059669;">
                                @error('tipo_comprobante')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!--Impuesto-->
                            <div class="col-md-6 mb-2">
                                <label for="impuesto" class="form-label" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-percent me-1"></i>Impuesto:
                                </label>
                                <input readonly type="text" name="impuesto" id="impuesto"
                                    class="form-control" style="border-color: #059669; background-color: #f0fdfa;">
                                @error('impuesto')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!--Fecha-->
                            <div class="col-md-6 mb-2">
                                <label for="fecha" class="form-label" style="color: #059669; font-weight: 600;">
                                    <i class="fas fa-calendar-alt me-1"></i>Fecha:
                                </label>
                                <input readonly type="date" name="fecha" id="fecha"
                                    class="form-control" style="border-color: #059669; background-color: #f0fdfa;" 
                                    value="<?php echo date('Y-m-d'); ?>">

                                <?php
                                use Carbon\Carbon;
                                
                                $fecha_hora = Carbon::now()->toDateTimeString();
                                ?>

                                <input type="hidden" name="fecha_hora" value="{{ $fecha_hora }}">
                            </div>
                            <input type="hidden" name="user_id" value="{{auth()->user()->id}}">
                            <!--Guardar-->
                            <div class="col-md-12 mb-2 text-center mt-3">
                                <button id="guardar" type="submit" class="btn btn-pharmacy-success">
                                    <i class="fas fa-save me-2"></i>Guardar Venta
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Modal cancelar compra -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%); color: white;">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">
                            <i class="fas fa-exclamation-triangle me-2"></i>Modal de Confirmación
                        </h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <i class="fas fa-question-circle me-2" style="color: #0d9488;"></i>
                        ¿Seguro que quieres cancelar la venta?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cerrar
                        </button>
                        <button id="btnCancelarVenta" type="button" class="btn btn-pharmacy-primary"
                            data-bs-dismiss="modal">
                            <i class="fas fa-check me-1"></i>Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#producto_id').change(mostrarValores);


            $('#btn_agregar').click(function() {
                agregarProducto();
            })

            $('#btnCancelarVenta').click(function() {
                 cancelarCompra();
             });

             desabilitarBotones();

             $('#impuesto').val(impuesto + '%');

        });

        let cont = 0;
        let subtotal = [];
        let sumas = 0;
        let iva = 0;
        let total = 0;

        const impuesto = 17;

        function mostrarValores() {
            let $dataProducto = document.getElementById('producto_id').value.split('-');
            $('#stock').val($dataProducto[1]);
            $('#precio_venta').val($dataProducto[2]);
        }

        function agregarProducto() {
            let $dataProducto = document.getElementById('producto_id').value.split('-');
            let idProducto =$dataProducto[0];
            let nameProducto = $('#producto_id option:selected').text();
            let cantidad = $('#cantidad').val();
            let precioVenta = $('#precio_venta').val();
            let descuento = $('#descuento').val();
            let stock = $('#stock').val();

            if (descuento == ''){
                descuento = 0;
            }

            if (idProducto != '' && cantidad != '' ) {


                if (parseInt(cantidad) > 0 && (cantidad % 1 == 0) && parseFloat(descuento)>=0) {
                    
                    if (parseFloat(cantidad) <= parseFloat(stock)) {
                        if ( parseInt(descuento) < parseInt(cantidad) * parseFloat(precioVenta) ) {
                        //calculo de los valores
                        subtotal[cont] = round(cantidad * precioVenta - descuento);
                        sumas += subtotal[cont];
                        iva = round(sumas / 100 * impuesto);
                        total = round(sumas + iva);

                        fila = '<tr id="fila' + cont + '">' +
                            '<th>' + (cont + 1) + '</th>' +
                            '<td><input type="hidden" name="arrayidProducto[]" value="' + idProducto + '"><i class="fas fa-prescription-bottle me-2" style="color: #0d9488;"></i>' + nameProducto +
                            '</td>' +
                            '<td><input type="hidden" name="arrayCantidad[]" value="' + cantidad + '">' + cantidad +
                            '</td>' +
                            '<td><input type="hidden" name="arrayprecioVenta[]" value="' + precioVenta + '">$' +
                            precioVenta + '</td>' +
                            '<td><input type="hidden" name="arrayDescuento[]" value="' + descuento + '">$' +
                            descuento + '</td>' +
                            '<td style="color: #059669; font-weight: 600;">$' + subtotal[cont] + '</td>' +
                            '<td><button class="btn btn-secondary btn-sm" type="button" onClick="eliminarProducto(' + cont +
                            ')"><i class="fa-solid fa-trash"></i></button></td>' +
                            '</tr>';

                        $('#tabla_detalle').append(fila);
                        limpiarCampos();
                        cont++;
                        desabilitarBotones();

                        $('#sumas').html(sumas);
                        $('#iva').html(iva);
                        $('#total').html(total);

                        $('#impuesto').val(iva);
                        $('#inputTotal').val(total);

                    } else {
                        showModal('Descuento Incorrecto.');
                    }

                    } else {
                        showModal('Cantidad Incorrecta.');
                    }

                } else {
                    showModal('Valores Incorrectos');
                }

            } else {
                showModal('Faltan campos por llenar');
            }
        }

        function cancelarCompra() {
            $('#tabla_detalle  tbody').empty();
            fila = '<tr>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '</tr>';
            $('#tabla_detalle').append(fila);

            cont = 0;
            subtotal = [];
            sumas = 0;
            iva = 0;
            total = 0;

            $('#sumas').html(sumas);
            $('#iva').html(iva);
            $('#total').html(total);
            $('#impuesto').val(impuesto + '%');
            $('#inputTotal').val(total);

            limpiarCampos();
            desabilitarBotones();
        }

        function eliminarProducto(indice) {
            sumas -= round(subtotal[indice]);
            iva = round(sumas / 100 * impuesto);
            total = round(sumas + iva);

            $('#sumas').html(sumas);
            $('#iva').html(iva);
            $('#total').html(total);

            $('#fila' + indice).remove();
            desabilitarBotones();
            $('#impuesto').val(iva);
            $('#inputTotal').val(total);
        }

        function round(num, decimales = 2) {
            var signo = (num >= 0 ? 1 : -1);
            num = num * signo;
            if (decimales === 0) //con 0 decimales
                return signo * Math.round(num);
            // round(x * 10 ^ decimales)
            num = num.toString().split('e');
            num = Math.round(+(num[0] + 'e' + (num[1] ? (+num[1] + decimales) : decimales)));
            // x * 10 ^ (-decimales)
            num = num.toString().split('e');
            return signo * (num[0] + 'e' + (num[1] ? (+num[1] - decimales) : -decimales));
        }

        function limpiarCampos() {
            select = $('#producto_id');
            select.selectpicker('val', '');
            $('#cantidad').val('');
            $('#precio_venta').val('');
            $('#descuento').val('');
            $('#stock').val('');

        }

        
        function desabilitarBotones(){
            if (total == 0) {
                $('#guardar').hide();
                $('#cancelar').hide();
            } else {
                $('#guardar').show();
                $('#cancelar').show();
            }
        }

        function showModal(message, icon = 'error') {
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "error",
                title: message
            });
        }
    </script>
@endpush
