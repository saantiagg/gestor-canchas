<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar reserva</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white shadow rounded p-6">
                <form action="{{ route('reservas.update', $reserva) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="cancha_id" class="block font-medium">Cancha</label>
                        <select id="cancha_id" name="cancha_id" class="mt-1 block w-full border-gray-300 rounded">
                            @foreach ($canchas as $cancha)
                                <option value="{{ $cancha->id }}" data-precio="{{ $cancha->precio_hora }}" @selected(old('cancha_id', $reserva->cancha_id) == $cancha->id)>
                                    {{ $cancha->nombre }} ({{ ucfirst($cancha->tipo) }})
                                    - $ {{ number_format($cancha->precio_hora, 0, ',', '.') }}
                                    {{ $cancha->estado ? '' : '[INACTIVA]' }}
                                </option>
                            @endforeach
                        </select>
                        @error('cancha_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Regla 6: el valor NO se escribe; se muestra en solo lectura y sin "name", así no se envía --}}
                    <div>
                        <label for="valor" class="block font-medium">Valor</label>
                        <input type="text" id="valor" readonly
                               class="mt-1 block w-full border-gray-300 rounded bg-gray-100">
                        <p class="text-xs text-gray-500 mt-1">Se calcula automáticamente con el precio por hora de la cancha.</p>
                    </div>

                    <div>
                        <label for="cliente" class="block font-medium">Cliente</label>
                        <input type="text" id="cliente" name="cliente" value="{{ old('cliente', $reserva->cliente) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('cliente') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="telefono" class="block font-medium">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $reserva->telefono) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('telefono') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fecha" class="block font-medium">Fecha</label>
                        <input type="date" id="fecha" name="fecha"
                               value="{{ old('fecha', $reserva->fecha->format('Y-m-d')) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('fecha') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="hora" class="block font-medium">Hora (hora exacta, ej. 14:00)</label>
                        <input type="time" step="3600" id="hora" name="hora"
                               value="{{ old('hora', substr($reserva->hora, 0, 5)) }}"
                               class="mt-1 block w-full border-gray-300 rounded">
                        @error('hora') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- El estado solo se puede cambiar al editar --}}
                    <div>
                        <label for="estado" class="block font-medium">Estado</label>
                        <select id="estado" name="estado" class="mt-1 block w-full border-gray-300 rounded">
                            <option value="pendiente" @selected(old('estado', $reserva->estado) == 'pendiente')>Pendiente</option>
                            <option value="confirmada" @selected(old('estado', $reserva->estado) == 'confirmada')>Confirmada</option>
                            <option value="cancelada" @selected(old('estado', $reserva->estado) == 'cancelada')>Cancelada</option>
                        </select>
                        @error('estado') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>


                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
                        <a href="{{ route('reservas.index') }}" class="px-4 py-2 bg-gray-300 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Regla 7: al cambiar la cancha, el valor se actualiza en pantalla (solo visual; el servidor lo vuelve a calcular) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectCancha = document.getElementById('cancha_id');
            const campoValor = document.getElementById('valor');

            function actualizarValor() {
                const opcion = selectCancha.options[selectCancha.selectedIndex];
                const precio = opcion.dataset.precio;
                campoValor.value = precio ? '$ ' + Number(precio).toLocaleString('es-CO') : '';
            }

            selectCancha.addEventListener('change', actualizarValor);
            actualizarValor(); // al cargar la página
        });
    </script>
</x-app-layout>
