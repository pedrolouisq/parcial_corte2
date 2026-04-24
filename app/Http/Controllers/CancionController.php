<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cancion;
use App\Http\Requests\StoreCancionRequest;
use App\Http\Requests\UpdateCancionRequest;

class CancionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $canciones = Cancion::all();
        return view('canciones.index', compact('canciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('canciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCancionRequest $request)
    {
        Cancion::create($request->validated());
        return redirect()->route('canciones.index')->with('success', 'Canción registrada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cancion $cancione)
    {
        return view('canciones.show', compact('cancione'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cancion $cancione)
    {
        return view('canciones.edit', compact('cancione'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCancionRequest $request, Cancion $cancione)
    {
        $cancione->update($request->validated());
        return redirect()->route('canciones.index')->with('success', 'Canción actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cancion $cancione)
    {
        $cancione->delete();
        return redirect()->route('canciones.index')->with('success', 'Canción eliminada con éxito.');
    }
}
