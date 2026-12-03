<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    // Reglas de los campos que escribe el usuario
    // (valor y estado inicial NO vienen del formulario: los pone el servidor)
    private array $reglas = [
        'cancha_id' => ['required', 'exists:canchas,id'],
        'cliente'   => ['required', 'string', 'max:150'],
        'telefono'  => ['required', 'string', 'max:20'],
        'fecha'     => ['required', 'date'],
        // Regla 2: formato HH:MM y minutos en 00 (hora exacta)
        'hora'      => ['required', 'date_format:H:i', 'regex:/^\d{2}:00$/'],
    ];

    private array $mensajes = [
        'cancha_id.required' => 'Selecciona una cancha.',
        'cancha_id.exists'   => 'La cancha seleccionada no existe.',
        'cliente.required'   => 'El nombre del cliente es obligatorio.',
        'cliente.max'        => 'El nombre del cliente no puede tener más de 150 caracteres.',
        'telefono.required'  => 'El teléfono es obligatorio.',
        'telefono.max'       => 'El teléfono no puede tener más de 20 caracteres.',
        'fecha.required'     => 'La fecha es obligatoria.',
        'fecha.date'         => 'La fecha no es válida.',
        'hora.required'      => 'La hora es obligatoria.',
        'hora.date_format'   => 'La hora debe tener el formato HH:MM, por ejemplo 14:00.',
        'hora.regex'         => 'La reserva debe comenzar en una hora exacta, por ejemplo 14:00 o 15:00.',
        'estado.required'    => 'Selecciona el estado.',
        'estado.in'          => 'El estado debe ser pendiente, confirmada o cancelada.',
    ];

    // Estados que ocupan el horario (las canceladas no lo ocupan)
    private array $estadosQueOcupan = ['pendiente', 'confirmada'];

    // Listar
    public function index()
    {
        $reservas = Reserva::with('cancha')
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('reservas.index', compact('reservas'));
    }

    // Formulario de registro
    public function create()
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('reservas.create', compact('canchas'));
    }

    // Guardar nueva reserva
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas, $this->mensajes);

        $cancha = Cancha::findOrFail($datos['cancha_id']);

        // Regla 8: no se puede reservar una cancha inactiva
        if (! $cancha->estado) {
            return back()->withInput()
                ->withErrors(['cancha_id' => "No se puede reservar la cancha \"{$cancha->nombre}\" porque está inactiva."]);
        }

        // Regla 10: no puede haber otra reserva vigente en la misma cancha, fecha y hora
        if ($this->horarioOcupado($datos['cancha_id'], $datos['fecha'], $datos['hora'])) {
            return back()->withInput()
                ->withErrors(['hora' => 'Ya existe una reserva pendiente o confirmada para esta cancha en esa fecha y hora.']);
        }

        $datos['valor']  = $cancha->precio_hora;   // Regla 5: calculado en el servidor
        $datos['estado'] = 'pendiente';            // Regla 3: estado inicial

        Reserva::create($datos);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva registrada correctamente.');
    }

    // No usamos vista de detalle
    public function show(Reserva $reserva)
    {
        return redirect()->route('reservas.index');
    }

    // Formulario de edición
    public function edit(Reserva $reserva)
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('reservas.edit', compact('reserva', 'canchas'));
    }

    // Guardar cambios
    public function update(Request $request, Reserva $reserva)
    {
        // Regla 4: al editar se puede cambiar el estado
        $reglas = $this->reglas + ['estado' => ['required', 'in:pendiente,confirmada,cancelada']];
        $datos = $request->validate($reglas, $this->mensajes);

        $cancha = Cancha::findOrFail($datos['cancha_id']);

        // Regla 9: no se puede CAMBIAR la reserva a una cancha inactiva
        if (! $cancha->estado && $cancha->id != $reserva->cancha_id) {
            return back()->withInput()
                ->withErrors(['cancha_id' => "No se puede cambiar la reserva a la cancha \"{$cancha->nombre}\" porque está inactiva."]);
        }

        // Reglas 10, 11, 12 y 14: si la reserva va a ocupar el horario,
        // se busca un conflicto SIN contar esta misma reserva
        if (in_array($datos['estado'], $this->estadosQueOcupan)
            && $this->horarioOcupado($datos['cancha_id'], $datos['fecha'], $datos['hora'], $reserva->id)) {
            return back()->withInput()
                ->withErrors(['hora' => 'Ya existe otra reserva pendiente o confirmada para esta cancha en esa fecha y hora.']);
        }

        $datos['valor'] = $cancha->precio_hora;    // se recalcula por si cambió la cancha

        $reserva->update($datos);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    // Eliminar
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }

    // ¿Existe una reserva vigente (pendiente o confirmada) en esa cancha, fecha y hora?
    // $ignorarId sirve para que, al editar, la reserva no choque consigo misma.
    private function horarioOcupado($canchaId, $fecha, $hora, $ignorarId = null): bool
    {
        return Reserva::where('cancha_id', $canchaId)
            ->where('fecha', $fecha)
            ->where('hora', $hora)
            ->whereIn('estado', $this->estadosQueOcupan)
            ->when($ignorarId, fn ($consulta) => $consulta->where('id', '!=', $ignorarId))
            ->exists();
    }
}
