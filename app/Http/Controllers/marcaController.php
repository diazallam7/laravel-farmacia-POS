<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Requests\StoreMarcaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use Illuminate\Http\Request;
use App\Models\Caracteristica;
use App\Models\Marca;
use Illuminate\Support\Facades\DB;
use Exception;

class MarcaController extends Controller implements HasMiddleware
{
    public static function middleware(): array {
        return [
            new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('ver-marca|crear-marca|editar-marca|eliminar-marca'), only: ['index']),
            new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('crear-marca'), only: ['create', 'store']),
            new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('editar-marca'), only: ['edit', 'update']),
            new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('eliminar-marca'), only: ['destroy']),
        ];
    }

    /**
     * Muestra la lista de marcas.
     */
    public function index()
    {
        $marcas = Marca::with('caracteristica')->latest()->get();
        return view('marca.index', compact('marcas'));
    }

    /**
     * Muestra el formulario de creación.
     */
    public function create()
    {
        return view('marca.create');
    }

    /**
     * Guarda una nueva marca en la base de datos.
     */
    public function store(StoreMarcaRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $caracteristica = Caracteristica::create($request->validated());
            $marca = Marca::create(['caracteristica_id' => $caracteristica->id]);

            DB::commit();
            return redirect()->route('marcas.index')->with('success', 'Marca Registrada');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al registrar la marca.');
        }
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Marca $marca)
    {
        return view('marca.edit', compact('marca'));
    }

    /**
     * Actualiza una marca existente.
     */
    public function update(UpdateMarcaRequest $request, Marca $marca)
    {
        
        $marca->caracteristica->update($request->validated());
            return redirect()->route('marcas.index')->with('success', 'Marca Editada');
        
    }

    /**
     * Elimina o restaura una marca.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $marca = Marca::findOrFail($id);
            $estadoNuevo = $marca->caracteristica->estado ? 0 : 1;
            $mensaje = $estadoNuevo ? 'Marca Restaurada' : 'Marca Eliminada';

            $marca->caracteristica()->update(['estado' => $estadoNuevo]);

            DB::commit();
            return redirect()->route('marcas.index')->with('success', $mensaje);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al eliminar/restaurar la marca.');
        }
    }
}
