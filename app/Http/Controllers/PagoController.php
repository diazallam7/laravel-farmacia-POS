<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PagoController extends Controller
{
    public function crearPago($monto)
    {
        $response = Http::post('https://api.pagopar.com/api/comercios/1.1/iniciar-transaccion', [
            'token' => env('PAGOPAR_TOKEN'), // desde tu .env
            'public_key' => env('PAGOPAR_PUBLIC_KEY'), // desde tu .env
            'monto_total' => $monto,
            'comprador_email' => 'cliente@email.com',  // correo del cliente
            'descripcion_resumen' => 'Compra en mi tienda Laravel',
            'ruc' => '44444401-7', // opcional
            'razon_social' => 'Cliente Prueba',
            'items' => [
                [
                    'item_id' => 1,
                    'item_descripcion' => 'Producto Test',
                    'item_cantidad' => 1,
                    'item_precio' => $monto,
                ],
            ],
            'cancel_url' => url('/cancelado'),
            'success_url' => url('/exito'),
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['respuesta']['link'])) {
            return redirect($data['respuesta']['link']);
        } else {
            return "Error al iniciar pago: " . ($data['respuesta']['mensaje'] ?? 'Desconocido');
        }
    }
}

