<?php

namespace App\Http\Controllers;

use App\Models\proyecto;
use App\Models\tarea;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|min:5'
        ]);
        
        $proyecto = new proyecto();
        $proyecto->user_id = auth()->user()->id;
        $proyecto->titulo = $request->titulo;
        $proyecto->descripcion = $request->descripcion;
        $proyecto->save();
        return redirect('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $proyectos = proyecto::with('tareas')->findOrFail($id);
        return view('tareas', compact('proyectos'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(proyecto $proyecto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, proyecto $proyecto)
    {
        $proyecto->titulo = $request->titulo;
        $proyecto->descripcion = $request->descripcion;
        $proyecto->update();
        return redirect('dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(proyecto $proyecto)
    {
        $proyecto->delete();
        return redirect('dashboard');
    }
}
