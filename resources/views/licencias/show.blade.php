<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle de licencia</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg space-y-2">
            <p><strong>Software:</strong> {{ $licencia->nombre_software }}</p>
            <p><strong>Código:</strong> {{ $licencia->codigo_licencia }}</p>
            <p><strong>Referencia de compra:</strong> {{ $licencia->referencia_compra }}</p>
            <p><strong>Fabricante:</strong> {{ $licencia->fabricante }}</p>
            <p><strong>Tipo:</strong> {{ $licencia->tipo_licencia }}</p>
            <p><strong>Estado:</strong> {{ $licencia->estado }}</p>
            <p><strong>Vencimiento:</strong> {{ $licencia->fecha_vencimiento ?? 'Sin fecha' }}</p>
            <a href="{{ route('licencias.index') }}" class="inline-block mt-4 underline">Volver al listado</a>
        </div>
    </div>
</x-app-layout>