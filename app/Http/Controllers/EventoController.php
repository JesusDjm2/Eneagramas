<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index()
    {
        /* $eventos = Evento::orderBy('created_at', 'desc')->get(); */
        $eventos = Evento::orderBy('fecha', 'desc')->get();
        return view('admin.index', compact('eventos'));
    }
    public function create()
    {
        return view('admin.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required',
            'ubicacion' => 'required|string|max:255',
            'fecha' => 'required|date',
            'hora' => 'required',
            'publicar' => 'required',
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('eventos', 'public');
        }

        Evento::create($data);

        return redirect()->route('eventos.index')->with('success', 'Evento creado con éxito.');
    }
    public function show(Evento $evento)
    {
        return view('admin.show', compact('evento'));
    }
    public function edit(Evento $evento)
    {
        return view('admin.edit', compact('evento'));
    }
    public function update(Request $request, Evento $evento)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required',
            'ubicacion' => 'required|string|max:255',
            'fecha' => 'required|date',
            'hora' => 'required',
            'publicar' => 'required|in:Si,No'
        ]);

        $evento->update([
            ...$data,
            'publicado' => $data['publicar']
        ]);

        return redirect()->route('eventos.index')->with('success', 'Evento actualizado correctamente.');
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();
        return redirect()->route('eventos.index');
    }
}
