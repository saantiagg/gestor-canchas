<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar cancha</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white shadow rounded p-6">
                <form action="{{ route('canchas.update', $cancha) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nombre" class="block font-medium">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cancha->nombre) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('nombre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tipo" class="block font-medium">Tipo</label>
                        <select id="tipo" name="tipo" class="mt-1 block w-full border-gray-300 rounded">
                            <option value="futbol" @selected(old('tipo', $cancha->tipo) == 'futbol')>Fútbol</option>
                            <option value="baloncesto" @selected(old('tipo', $cancha->tipo) == 'baloncesto')>Baloncesto</option>
                            <option value="voleibol" @selected(old('tipo', $cancha->tipo) == 'voleibol')>Voleibol</option>
                        </select>
                        @error('tipo') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="precio_hora" class="block font-medium">Precio por hora</label>
                        <input type="number" step="0.01" id="precio_hora" name="precio_hora"
                               value="{{ old('precio_hora', $cancha->precio_hora) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('precio_hora') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="estado" class="block font-medium">Estado</label>
                        <select id="estado" name="estado" class="mt-1 block w-full border-gray-300 rounded">
                            <option value="1" @selected(old('estado', (int) $cancha->estado) == 1)>Activa</option>
                            <option value="0" @selected(old('estado', (int) $cancha->estado) == 0)>Inactiva</option>
                        </select>
                        @error('estado') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
                        <a href="{{ route('canchas.index') }}" class="px-4 py-2 bg-gray-300 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
