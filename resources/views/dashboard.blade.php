<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestor de Canchas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white shadow-sm rounded p-6 text-gray-900">
                <p class="mb-4">Bienvenido, {{ Auth::user()->name }}. Selecciona un módulo:</p>

                <div class="flex gap-4">
                    <a href="{{ route('canchas.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Canchas</a>
                    <a href="{{ route('reservas.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Reservas</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
