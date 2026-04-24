<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use Illuminate\Http\Request;

use App\Models\Produccion;
use App\Http\Requests\StoreProduccionRequest;
use App\Http\Requests\UpdateProduccionRequest;

class ProduccionController extends Controller
{
    public function index()
    {
        $producciones = Produccion::all();
        return view('producciones.index', compact('producciones'));
    }

    public function create()
    {
        return view('producciones.create');
    }

    public function store(StoreProduccionRequest $request)
    {
        Produccion::create($request->validated());
        return redirect()->route('producciones.index')->with('success', 'Producción musical registrada con éxito.');
    }

    public function show(Produccion $produccion)
    {
        return view('producciones.show', compact('produccion'));
    }

    public function edit(Produccion $produccion)
    {
        return view('producciones.edit', compact('produccion'));
    }

    public function update(UpdateProduccionRequest $request, Produccion $produccion)
    {
        $produccion->update($request->validated());
        return redirect()->route('producciones.index')->with('success', 'Producción actualizada con éxito.');
    }

    public function destroy(Produccion $produccion)
    {
        $produccion->delete();
        return redirect()->route('producciones.index')->with('success', 'Producción eliminada con éxito.');
    }
}
