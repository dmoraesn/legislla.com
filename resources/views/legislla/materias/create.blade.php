@extends('layouts.app')

@section('title', 'Cadastrar Nova Matéria')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md p-8">
        <h1 class="text-2xl font-semibold text-gray-800 mb-6">Cadastrar Nova Matéria</h1>

        {{-- ETAPA 1: Upload e Análise IA --}}
        <div id="etapa1" class="space-y-6">
            <p class="text-gray-600">Envie um arquivo PDF da matéria para que a IA identifique automaticamente as informações.</p>

            <!-- Drag & Drop -->
            <div id="dropzone" 
                 class="border-2 border-dashed border-blue-300 bg-blue-50 rounded-xl p-10 text-center transition hover:bg-blue-100 cursor-pointer">
                <i class="ph ph-file-pdf text-4xl text-blue-500 mb-2"></i>
                <p id="dropzone-text" class="text-gray-600">Arraste o arquivo aqui ou clique para selecionar</p>
                <input id="fileInput" type="file" name="arquivo" accept="application/pdf" class="hidden">
            </div>

            <div class="flex justify-between items-center">
                <button id="analisarBtn" 
                        class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-6 py-3 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Analisar com IA
                </button>

                <button id="avancarBtn" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    Avançar →
                </button>
            </div>

            <div id="resultadoIA" class="hidden mt-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">
                <i class="ph ph-check-circle text-green-500"></i>
                <span class="ml-2">A IA analisou o arquivo com sucesso! Os campos serão preenchidos automaticamente.</span>
            </div>

            <div id="erroIA" class="hidden mt-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                <i class="ph ph-warning-circle text-red-500"></i>
                <span class="ml-2">Não foi possível analisar o arquivo. Preencha manualmente, o upload foi salvo.</span>
            </div>
        </div>

        {{-- ETAPA 2: Dados da Matéria --}}
        <div id="etapa2" class="hidden space-y-6 mt-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Número</label>
                    <input type="text" id="numero" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Ex: 102/2025">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Ano</label>
                    <input type="text" id="ano" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" value="2025">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Tipo</label>
                    <input type="text" id="tipo" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Indicação, Requerimento...">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Autor</label>
                    <input type="text" id="autor" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Vereador(a) Nome">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-1">Título</label>
                    <input type="text" id="titulo" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Título da matéria">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-1">Descrição</label>
                    <textarea id="descricao" rows="4" class="w-full border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Resumo ou justificativa"></textarea>
                </div>
            </div>

            <div class="flex justify-between mt-6">
                <button id="voltarBtn" 
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-6 py-3 rounded-lg transition">
                    ← Voltar
                </button>

                <button id="salvarBtn" 
                        class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg transition">
                    Salvar Matéria
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const dropzoneText = document.getElementById('dropzone-text');
    const analisarBtn = document.getElementById('analisarBtn');
    const avancarBtn = document.getElementById('avancarBtn');
    const resultadoIA = document.getElementById('resultadoIA');
    const erroIA = document.getElementById('erroIA');
    const etapa1 = document.getElementById('etapa1');
    const etapa2 = document.getElementById('etapa2');
    const voltarBtn = document.getElementById('voltarBtn');

    // Drag & Drop
    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', e => {
        e.preventDefault();
        dropzone.classList.add('bg-blue-100');
    });
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('bg-blue-100');
    });
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        fileInput.files = e.dataTransfer.files;
        dropzoneText.textContent = fileInput.files[0].name;
    });
    fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            dropzoneText.textContent = fileInput.files[0].name;
        }
    });

    // Analisar IA
    analisarBtn.addEventListener('click', () => {
        analisarBtn.disabled = true;
        analisarBtn.textContent = 'Analisando...';
        setTimeout(() => {
            // Simulação: 70% de chance de sucesso
            const sucesso = Math.random() > 0.3;
            analisarBtn.disabled = false;
            analisarBtn.textContent = 'Analisar com IA';
            if (sucesso) {
                resultadoIA.classList.remove('hidden');
                erroIA.classList.add('hidden');
                avancarBtn.disabled = false;
            } else {
                erroIA.classList.remove('hidden');
                resultadoIA.classList.add('hidden');
                avancarBtn.disabled = false;
            }
        }, 1800);
    });

    // Avançar / Voltar
    avancarBtn.addEventListener('click', () => {
        etapa1.classList.add('hidden');
        etapa2.classList.remove('hidden');
    });
    voltarBtn.addEventListener('click', () => {
        etapa2.classList.add('hidden');
        etapa1.classList.remove('hidden');
    });
</script>
@endpush
@endsection
