<?php

namespace App\Http\Controllers;

use App\Models\tarea;
use App\Models\proyecto;
use Illuminate\Http\Request;
use DB;
class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(proyecto $proyecto)
    {
        $tareas = $proyecto->tareas()->get();
        $proyect = proyecto::all();
        return view('tareas', compact('tareas', 'proyect'));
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
        $tarea = new tarea();
        $tarea->titulo = $request->titulo;
        $tarea->proyecto_id = $request->proyecto_id;
        $tarea->estado = $request->estado;
        $tarea->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(tarea $tarea, $id)
    {



    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tarea $tarea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, tarea $tarea, $id)
    {
        $tarea = tarea::find($id);
        $tarea->titulo = $request->titulo;
        $tarea->estado = $request->estado;
        $tarea->update();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tarea $tarea, proyecto $proyecto, $id)
    {
        $tarea = tarea::find($id);
        $tarea->delete();
        return redirect()->back();
    }
}
