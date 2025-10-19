<x-app-layout>
    <div class="p-8">
        <h1 class="text-2xl font-semibold text-gray-700 mb-6 flex items-center">
            <x-heroicon-o-chart-bar class="w-6 h-6 text-blue-600 mr-2" /> Relatórios
        </h1>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <p class="text-gray-600 mb-4">Gere relatórios personalizados com base em tipo de matéria, período ou categoria.</p>

            <form class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="text-sm text-gray-600">Tipo de Matéria</label>
                    <select class="w-full border-gray-300 rounded-lg mt-1">
                        <option>Todos</option>
                        <option>Indicação</option>
                        <option>Requerimento</option>
                        <option>Ofício</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Período</label>
                    <input type="month" class="w-full border-gray-300 rounded-lg mt-1" />
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <x-heroicon-o-document-chart-bar class="w-5 h-5 inline mr-1" /> Gerar Relatório
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Resumo Geral</h2>
            <canvas id="chartRelatorios"></canvas>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('chartRelatorios');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Indicações', 'Ofícios', 'Requerimentos'],
                    datasets: [{
                        data: [58, 34, 22],
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b']
                    }]
                },
                options: { plugins: { legend: { display: false } } }
            });
        </script>
    @endpush
</x-app-layout>
