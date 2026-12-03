<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">

            {{-- Mensajes de éxito y error --}}
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif

            <a href="{{ route('reservas.create') }}"
               class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Nueva reserva
            </a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="px-4 py-2">Cancha</th>
                            <th class="px-4 py-2">Cliente</th>
                            <th class="px-4 py-2">Teléfono</th>
                            <th class="px-4 py-2">Fecha</th>
                            <th class="px-4 py-2">Hora</th>
                            <th class="px-4 py-2">Valor</th>
                            <th class="px-4 py-2">Estado</th>
                            <th class="px-4 py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservas as $reserva)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $reserva->cancha->nombre }}</td>
                                <td class="px-4 py-2">{{ $reserva->cliente }}</td>
                                <td class="px-4 py-2">{{ $reserva->telefono }}</td>
                                <td class="px-4 py-2">{{ $reserva->fecha->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">{{ substr($reserva->hora, 0, 5) }}</td>
                                <td class="px-4 py-2">$ {{ number_format($reserva->valor, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">
                                    @if ($reserva->estado == 'pendiente')
                                        <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800">Pendiente</span>
                                    @elseif ($reserva->estado == 'confirmada')
                                        <span class="px-2 py-1 rounded bg-green-100 text-green-800">Confirmada</span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-gray-200 text-gray-700">Cancelada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('reservas.edit', $reserva) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded">Editar</a>

                                        <form action="{{ route('reservas.destroy', $reserva) }}" method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta reserva?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500">No hay reservas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
