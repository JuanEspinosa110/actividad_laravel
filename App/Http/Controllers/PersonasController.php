<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personas;

class PersonasController extends Controller
{
    public function index()
    {
        $personas = Personas::all();
        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        return view('personas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'email' => 'required|email|unique:personas',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
        ]);
    

        Personas::create($request->all());
    
        return redirect()->route('personas.index')->with('success', 'Persona creada exitosamente');
    }

    public function edit (Personas $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Personas $persona)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'email' => 'required|email|unique:personas',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
        ]);

        $persona->update($request->all());

        return redirect()->route('personas.index')->with('success', 'Persona actualizada correctamente');
    }

    public function destroy(Personas $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Persona eliminada.');
    }


}


