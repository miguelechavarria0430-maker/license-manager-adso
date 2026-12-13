<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Licencias de software</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4">
            <form method="GET" action="{{ route('licencias.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $busqueda }}" placeholder="Nombre o código"
                       class="rounded-md border-gray-300">
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Buscar</button>
                <a href="{{ route('licencias.index') }}" class="px-4 py-2 border rounded-md">Limpiar</a>
            </form>
            <a href="{{ route('licencias.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Nueva licencia</a>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Software</th><th class="p-3">Código</th><th class="p-3">Tipo</th>
                        <th class="p-3">Estado</th><th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($licencias as $licencia)
                    <tr class="border-t">
                        <td class="p-3">{{ $licencia->nombre_software }}</td>
                        <td class="p-3">{{ $licencia->codigo_licencia }}</td>
                        <td class="p-3">{{ $licencia->tipo_licencia }}</td>
                        <td class="p-3">{{ $licencia->estado }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('licencias.show', $licencia) }}" class="underline">Ver</a>
                            <a href="{{ route('licencias.edit', $licencia) }}" class="underline">Editar</a>
                            <form method="POST" action="{{ route('licencias.destroy', $licencia) }}"
                                  onsubmit="return confirm('¿Eliminar esta licencia?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">No se encontraron licencias.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $licencias->links() }}</div>
    </div>
</x-app-layout>