<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar licencia</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <form method="POST" action="{{ route('licencias.update', $licencia) }}">
                @csrf
                @method('PUT')
                @include('licencias._form')
                <div class="mt-6 flex gap-3">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Actualizar</button>
                    <a href="{{ route('licencias.index') }}" class="px-4 py-2 border rounded-md">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>