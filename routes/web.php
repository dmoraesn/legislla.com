<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Legislla\MateriaController;
use App\Http\Controllers\Legislla\DashboardController;
use App\Http\Controllers\Legislla\RelatorioController;
use App\Http\Controllers\Legislla\OficioController;

// Página inicial
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Módulo de matérias legislativas
Route::resource('materias', MateriaController::class);

// IA Assistente
Route::post('materias/ia/analisar', [MateriaController::class, 'analisarIA'])->name('materias.ia.analisar');

// Relatórios
Route::get('relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');

// Ofícios
Route::resource('oficios', OficioController::class);

// Perfil de usuário
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
