<?php

namespace App\Http\Controllers\Legislla;

use App\Http\Controllers\Controller;
use App\Models\Legislla\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index()
    {
        $materias = Materia::latest()->get();
        return view('legislla.materias.index', compact('materias'));
    }

    public function create()
    {
        return view('legislla.materias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numero' => 'required|string|max:255',
            'ano' => 'required|integer',
            'tipo' => 'nullable|string|max:255',
            'autor' => 'nullable|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'ementa' => 'nullable|string',
        ]);

        Materia::create($data);
        return redirect()->route('materias.index')->with('success', 'Matéria cadastrada com sucesso!');
    }

    public function edit(Materia $materia)
    {
        return view('legislla.materias.edit', compact('materia'));
    }

    public function update(Request $request, Materia $materia)
    {
        $data = $request->validate([
            'numero' => 'required|string|max:255',
            'ano' => 'required|integer',
            'tipo' => 'nullable|string|max:255',
            'autor' => 'nullable|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'ementa' => 'nullable|string',
        ]);

        $materia->update($data);
        return redirect()->route('materias.index')->with('success', 'Matéria atualizada com sucesso!');
    }

    public function destroy(Materia $materia)
    {
        $materia->delete();
        return redirect()->route('materias.index')->with('success', 'Matéria excluída!');
    }
}
