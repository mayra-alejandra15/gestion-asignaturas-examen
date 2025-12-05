<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    public function create()
    {
        Asignatura::create([
            'nombre' => 'Sistemas Operativos',
            'nivel'  => 2
        ]);

        return response()->json(['message' => 'Asignatura creada con éxito']);
    }

    public function listar()
    {
        $asignaturas = Asignatura::all();

        return response()->json($asignaturas);
          if (request()->wantsJson()) {
        return response()->json($asignaturas);
    }

    return view('asignaturas.index', compact('asignaturas'));
       
    }
}
