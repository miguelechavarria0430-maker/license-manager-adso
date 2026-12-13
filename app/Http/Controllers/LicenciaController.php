<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateLicenciaRequest;
use App\Models\Licencia;
use Illuminate\Http\Request;

class LicenciaController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('q');

        $licencias = Licencia::query()
            ->when($busqueda, function ($query, $busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('nombre_software', 'like', "%{$busqueda}%")
                      ->orWhere('codigo_licencia', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('licencias.index', compact('licencias', 'busqueda'));
    }

    public function create()
    {
        return view('licencias.create');
    }

    public function store(StoreUpdateLicenciaRequest $request)
    {
        Licencia::create($request->validated());

        return redirect()->route('licencias.index')
            ->with('success', 'Licencia creada correctamente.');
    }

    public function show(Licencia $licencia)
    {
        return view('licencias.show', compact('licencia'));
    }

    public function edit(Licencia $licencia)
    {
        return view('licencias.edit', compact('licencia'));
    }

    public function update(StoreUpdateLicenciaRequest $request, Licencia $licencia)
    {
        $licencia->update($request->validated());

        return redirect()->route('licencias.index')
            ->with('success', 'Licencia actualizada correctamente.');
    }

    public function destroy(Licencia $licencia)
    {
        $licencia->delete();

        return redirect()->route('licencias.index')
            ->with('success', 'Licencia eliminada correctamente.');
    }
}