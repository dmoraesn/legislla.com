<?php

namespace App\Http\Controllers\Legislla;

use App\Http\Controllers\Controller;
use App\Models\Legislla\Materia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Contadores gerais
        $stats = [
            'apresentadas' => Materia::count(),
            'aprovadas' => Materia::where('status', 'Aprovado')->count(),
            'tramitando' => Materia::where('status', 'Em Tramitação')->count(),
            'arquivadas' => Materia::where('status', 'Arquivado')->count(),
        ];

        // Top categorias
        $categorias = Materia::selectRaw('categoria, COUNT(*) as total')
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Proposições recentes
        $recentes = Materia::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact('stats', 'categorias', 'recentes'));
    }
}
