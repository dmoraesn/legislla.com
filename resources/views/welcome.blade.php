<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legislla - Bem-vindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <div class="flex justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 7l9-4 9 4-9 4-9-4zm0 8l9 4 9-4m-9-4v8"/>
            </svg>
        </div>

        <h1 class="text-4xl font-bold text-blue-600 mb-2">Legislla</h1>
        <p class="text-gray-600 mb-6">Sistema de Acompanhamento de Atividade Parlamentar</p>

        <a href="{{ route('login') }}"
           class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
            Entrar no Sistema
        </a>
    </div>
</body>
</html>
