@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Editar Matéria</h1>
        <a href="{{ route('materias.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg shadow hover:bg-gray-300 transition flex items-center gap-2">
            <i class="ph ph-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6">
        <form method="POST" action="{{ route('materias.update', $materia) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-600">Número</label>
                    <input name="numero" value="{{ $materia->numero }}" type="text" class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-gray-600">Ano</label>
                    <input name="ano" value="{{ $materia->ano }}" type="number" class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-gray-600">Tipo</label>
                    <input name="tipo" value="{{ $materia->tipo }}" type="text" class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-gray-600">Autor</label>
                    <input name="autor" value="{{ $materia->autor }}" type="text" class="w-full border rounded-lg p-2">
                </div>
            </div>

            <div>
                <label class="block text-gray-600">Título</label>
                <input name="titulo" value="{{ $materia->titulo }}" type="text" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-gray-600">Ementa</label>
                <textarea name="ementa" rows="3" class="w-full border rounded-lg p-2">{{ $materia->ementa }}</textarea>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit"
                    class="px-6 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                    Atualizar Matéria
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
