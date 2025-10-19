@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Matérias Legislativas</h1>
        <a href="{{ route('materias.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition flex items-center gap-2">
            <i class="ph ph-plus-circle text-lg"></i> Nova Matéria
        </a>
    </div>

    <!-- Lista de Matérias -->
    <div class="bg-white rounded-2xl shadow-md p-6">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="border-b text-gray-500 uppercase text-xs">
                <tr>
                    <th class="py-3">Número</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoria</th>
                    <th>Status</th>
                    <th class="text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materias as $materia)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 font-semibold">{{ $materia->numero }}</td>
                        <td>{{ $materia->titulo }}</td>
                        <td>{{ $materia->autor }}</td>
                        <td>{{ $materia->categoria }}</td>
                        <td>
                            <span class="
                                px-2 py-1 rounded-full text-xs font-medium
                                @if($materia->status === 'Aprovado') bg-green-100 text-green-700
                                @elseif($materia->status === 'Em Tramitação') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ $materia->status }}
                            </span>
                        </td>
                        <td class="text-right flex justify-end gap-2">
                            <a href="{{ route('materias.show', $materia) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="ph ph-eye"></i>
                            </a>
                            <a href="{{ route('materias.edit', $materia) }}" class="text-yellow-500 hover:text-yellow-600">
                                <i class="ph ph-pencil-simple"></i>
                            </a>
                            <form method="POST" action="{{ route('materias.destroy', $materia) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600"
                                    onclick="return confirm('Deseja realmente excluir esta matéria?')">
                                    <i class="ph ph-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">Nenhuma matéria cadastrada ainda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
