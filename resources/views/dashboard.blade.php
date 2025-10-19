<x-app-layout>
    <main class="w-full min-h-screen bg-gray-100 p-10">

        <!-- Cards principais -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
            @php
                $cards = [
                    ['label' => 'Apresentadas', 'value' => 128, 'color' => 'text-blue-600', 'icon' => 'document-text'],
                    ['label' => 'Aprovadas', 'value' => 96, 'color' => 'text-green-600', 'icon' => 'check-circle'],
                    ['label' => 'Tramitando', 'value' => 22, 'color' => 'text-yellow-500', 'icon' => 'clock'],
                    ['label' => 'Arquivadas', 'value' => 10, 'color' => 'text-red-500', 'icon' => 'archive-box'],
                ];
            @endphp

            @foreach ($cards as $card)
                <div
                    class="bg-white rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 p-8 flex items-center justify-between transform hover:-translate-y-1 hover:scale-[1.02] animate-fadeIn"
                    style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">{{ $card['label'] }}</p>
                        <p class="text-3xl font-semibold {{ $card['color'] }}">{{ $card['value'] }}</p>
                    </div>
                    @switch($card['icon'])
                        @case('document-text')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600 opacity-80" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 8h10M7 12h8m-8 4h6m4-12H7a2 2 0 00-2 2v14l4-4h9a2 2 0 002-2V4z" />
                            </svg>
                            @break

                        @case('check-circle')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-600 opacity-80" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            @break

                        @case('clock')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-yellow-500 opacity-80" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            @break

                        @case('archive-box')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-red-500 opacity-80" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-8 8-8-8" />
                            </svg>
                            @break
                    @endswitch
                </div>
            @endforeach
        </div>

        <!-- Gráfico + Categorias -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-all duration-300 animate-fadeIn">
                <h3 class="text-sm font-medium text-gray-600 mb-4">Total de Proposições - Últimos 6 meses</h3>
                <canvas id="chartProposicoes"></canvas>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-all duration-300 animate-fadeIn"
                 style="animation-delay: 0.2s;">
                <h3 class="text-sm font-medium text-gray-600 mb-4">Top Categorias</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex justify-between"><span>Meio Ambiente</span><span class="font-medium text-blue-600">58</span></li>
                    <li class="flex justify-between"><span>Segurança Pública</span><span class="font-medium text-blue-600">34</span></li>
                    <li class="flex justify-between"><span>Direitos Humanos</span><span class="font-medium text-blue-600">18</span></li>
                    <li class="flex justify-between"><span>Saúde</span><span class="font-medium text-blue-600">12</span></li>
                </ul>
            </div>
        </div>

        <!-- Proposições Recentes -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-all duration-300 animate-fadeIn" style="animation-delay: 0.3s;">
            <h3 class="text-sm font-medium text-gray-600 mb-4">Proposições Recentes</h3>
            <table class="min-w-full text-sm text-left text-gray-600">
                <thead class="text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="py-3">Título</th>
                        <th>Status</th>
                        <th>Autor</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td>Projeto de Lei 123/2024</td>
                        <td class="text-green-600 font-medium">Aprovado</td>
                        <td>Vereador Silva</td>
                        <td>10/10/2024</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition">
                        <td>Requerimento 87/2024</td>
                        <td class="text-yellow-600 font-medium">Em Tramitação</td>
                        <td>Vereadora Souza</td>
                        <td>09/10/2024</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Script do gráfico -->
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('chartProposicoes');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                    datasets: [{
                        data: [5, 12, 8, 15, 20, 10],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                        x: { grid: { color: '#f9fafb' } }
                    }
                }
            });
        </script>

        <!-- Animações -->
        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeIn {
                animation: fadeIn 0.8s ease forwards;
            }
        </style>
    @endpush
</x-app-layout>
