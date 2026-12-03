<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    
    private array $reglas = [
        'nombre'      => 'required|string|max:100',
        'tipo'        => 'required|in:futbol,baloncesto,voleibol',
        'precio_hora' => 'required|numeric|gt:0|max:9999999999.99',
        'estado'      => 'required|boolean',
    ];

    
    private array $mensajes = [
        'nombre.required'      => 'El nombre es obligatorio.',
        'nombre.max'           => 'El nombre no puede tener más de 100 caracteres.',
        'tipo.required'        => 'Selecciona el tipo de cancha.',
        'tipo.in'              => 'El tipo debe ser fútbol, baloncesto o voleibol.',
        'precio_hora.required' => 'El precio por hora es obligatorio.',
        'precio_hora.numeric'  => 'El precio por hora debe ser un número.',
        'precio_hora.gt'       => 'El precio por hora debe ser mayor que cero.',
        'precio_hora.max'      => 'El precio por hora es demasiado alto.',
        'estado.required'      => 'Selecciona el estado.',
        'estado.boolean'       => 'El estado no es válido.',
    ];

    
    public function index()
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('canchas.index', compact('canchas'));
    }

   
    public function create()
    {
        return view('canchas.create');
    }

    
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas, $this->mensajes);
        Cancha::create($datos);

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha registrada correctamente.');
    }

    
    public function show(Cancha $cancha)
    {
        return redirect()->route('canchas.index');
    }

    public function edit(Cancha $cancha)
    {
        return view('canchas.edit', compact('cancha'));
    }

    
    public function update(Request $request, Cancha $cancha)
    {
        $datos = $request->validate($this->reglas, $this->mensajes);
        $cancha->update($datos);

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha actualizada correctamente.');
    }

    
    public function destroy(Cancha $cancha)
    {
        if ($cancha->reservas()->exists()) {
            return redirect()->route('canchas.index')
                ->with('error', "No se puede eliminar la cancha \"{$cancha->nombre}\" porque tiene reservas asociadas.");
        }

        $cancha->delete();

        return redirect()->route('canchas.index')
            ->with('success', 'Cancha eliminada correctamente.');
    }
}