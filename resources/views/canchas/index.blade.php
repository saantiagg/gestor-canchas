<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Canchas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4">

            {{-- Mensajes de éxito y error --}}
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif

            <a href="{{ route('canchas.create') }}"
               class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Nueva cancha
            </a>

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="px-4 py-2">Nombre</th>
                            <th class="px-4 py-2">Tipo</th>
                            <th class="px-4 py-2">Precio por hora</th>
                            <th class="px-4 py-2">Estado</th>
                            <th class="px-4 py-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($canchas as $cancha)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $cancha->nombre }}</td>
                                <td class="px-4 py-2">{{ ucfirst($cancha->tipo) }}</td>
                                <td class="px-4 py-2">$ {{ number_format($cancha->precio_hora, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">
                                    @if ($cancha->estado)
                                        <span class="px-2 py-1 rounded bg-green-100 text-green-800">Activa</span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-gray-200 text-gray-700">Inactiva</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('canchas.edit', $cancha) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded">Editar</a>

                                        <form action="{{ route('canchas.destroy', $cancha) }}" method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta cancha?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">No hay canchas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
