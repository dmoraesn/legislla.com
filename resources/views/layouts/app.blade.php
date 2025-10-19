<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Legislla') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Ícones -->
    <link rel="stylesheet" href="https://unpkg.com/phosphor-icons@latest/src/css/phosphor.css">
</head>
<body class="bg-gray-100 text-gray-800 font-sans antialiased">
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md border-r border-gray-200 flex flex-col fixed left-0 top-0 bottom-0">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-blue-600">Legislla</h1>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-gray-600 overflow-y-auto">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600 font-semibold' : '' }}">
                <i class="ph ph-gauge"></i> Painel
            </a>

            <a href="{{ route('materias.index') }}" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('materias.*') ? 'bg-blue-100 text-blue-600 font-semibold' : '' }}">
                <i class="ph ph-files"></i> Matérias
            </a>

            <a href="{{ route('oficios.index') }}" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('oficios.*') ? 'bg-blue-100 text-blue-600 font-semibold' : '' }}">
                <i class="ph ph-envelope-simple"></i> Ofícios
            </a>

            <a href="#" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                <i class="ph ph-brain"></i> IA Legislativa
            </a>

            <a href="{{ route('relatorios.index') }}" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('relatorios.*') ? 'bg-blue-100 text-blue-600 font-semibold' : '' }}">
                <i class="ph ph-chart-bar"></i> Relatórios
            </a>

            <a href="#" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                <i class="ph ph-book"></i> Documentos
            </a>

            <a href="#" 
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                <i class="ph ph-gear-six"></i> Configurações
            </a>
        </nav>

        <!-- Usuário -->
        <div class="p-4 border-t border-gray-200 flex items-center gap-3">
            <div class="bg-blue-600 w-9 h-9 flex items-center justify-center rounded-full text-white font-bold">
                {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
            </div>
            <div class="flex flex-col">
                <p class="text-sm font-medium">{{ auth()->user()->name ?? 'Bruno' }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-500 hover:text-blue-600">Sair</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Conteúdo principal -->
    <div class="flex-1 flex flex-col ml-64">
        <!-- Header -->
        <header class="flex justify-between items-center px-8 py-4 bg-white border-b border-gray-200 shadow-sm sticky top-0 z-10">
            <h2 class="text-lg font-semibold text-gray-800">@yield('title')</h2>
            <div class="flex items-center gap-4">
                <p class="text-sm text-gray-500">{{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>
                <div class="bg-blue-600 w-8 h-8 flex items-center justify-center rounded-full text-white font-semibold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Conteúdo -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
