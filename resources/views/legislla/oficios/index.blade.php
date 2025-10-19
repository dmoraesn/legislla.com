<x-app-layout>
    <div class="p-8">
        <h1 class="text-2xl font-semibold text-gray-700 mb-6 flex items-center">
            <x-heroicon-o-envelope class="w-6 h-6 text-blue-600 mr-2" /> Ofícios
        </h1>

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <p class="text-gray-600 mb-4">Gerencie aqui os ofícios enviados e recebidos pelo gabinete.</p>
            <a href="#" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <x-heroicon-o-plus class="w-5 h-5 mr-1" /> Novo Ofício
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Ofícios Recentes</h2>
            <table class="min-w-full text-sm text-gray-700">
                <thead class="border-b text-gray-500">
                    <tr>
                        <th class="py-2 text-left">Assunto</th>
                        <th class="text-left">Destino</th>
                        <th class="text-left">Data</th>
                        <th class="text-left">Status</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td>Solicitação de Limpeza Urbana</td>
                        <td>Secretaria de Obras</td>
                        <td>10/10/2025</td>
                        <td><span class="text-green-600 font-medium">Respondido</span></td>
                        <td class="text-right">
                            <a href="#" class="text-blue-600 hover:underline text-sm">Ver</a>
                        </td>
                    </tr>
                    <tr>
                        <td>Pedido de Informação - Iluminação</td>
                        <td>Secretaria de Serviços Públicos</td>
                        <td>05/10/2025</td>
                        <td><span class="text-yellow-600 font-medium">Pendente</span></td>
                        <td class="text-right">
                            <a href="#" class="text-blue-600 hover:underline text-sm">Ver</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
