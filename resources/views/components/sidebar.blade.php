<aside class="w-64 bg-white border-r flex flex-col justify-between">
    <div>
        <div class="flex items-center justify-center h-16 border-b">
            <h2 class="text-2xl font-bold text-blue-600">Legislla</h2>
        </div>
        <nav class="mt-6">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-home class="w-5 h-5 mr-3"/> Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-document-text class="w-5 h-5 mr-3"/> Matérias
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-cpu-chip class="w-5 h-5 mr-3"/> IA Legislativa
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-chart-bar class="w-5 h-5 mr-3"/> Relatórios
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-folder class="w-5 h-5 mr-3"/> Documentos
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-5 py-2 hover:bg-blue-50 text-gray-700">
                        <x-heroicon-o-cog class="w-5 h-5 mr-3"/> Configurações
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
