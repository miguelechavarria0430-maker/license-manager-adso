@php
    $tipos = ['Perpetua', 'Suscripción', 'Educativa', 'Comercial'];
    $estados = ['Activa', 'Vencida', 'Suspendida', 'En renovación'];
@endphp

<div class="space-y-4">
    @foreach ([
        'nombre_software' => 'Nombre del software',
        'codigo_licencia' => 'Código de licencia',
        'referencia_compra' => 'Referencia de compra',
        'fabricante' => 'Fabricante',
    ] as $campo => $etiqueta)
        <div>
            <label for="{{ $campo }}" class="block text-sm font-medium text-gray-700">{{ $etiqueta }}</label>
            <input type="text" id="{{ $campo }}" name="{{ $campo }}"
                   value="{{ old($campo, $licencia->$campo ?? '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error($campo) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <div>
        <label for="tipo_licencia" class="block text-sm font-medium text-gray-700">Tipo de licencia</label>
        <select id="tipo_licencia" name="tipo_licencia" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">-- Seleccione --</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_licencia', $licencia->tipo_licencia ?? '') === $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
        @error('tipo_licencia') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
        <select id="estado" name="estado" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">-- Seleccione --</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $licencia->estado ?? '') === $estado)>{{ $estado }}</option>
            @endforeach
        </select>
        @error('estado') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="fecha_vencimiento" class="block text-sm font-medium text-gray-700">Fecha de vencimiento (opcional)</label>
        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento"
               value="{{ old('fecha_vencimiento', isset($licencia) && $licencia->fecha_vencimiento ? \Illuminate\Support\Carbon::parse($licencia->fecha_vencimiento)->format('Y-m-d') : '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('fecha_vencimiento') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>