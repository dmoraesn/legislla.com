<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legislla</title>

    <!-- TailwindCSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Vue 3 via CDN -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <!-- Estilo opcional -->
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <div id="app" class="p-6">
        <h1 class="text-3xl font-bold text-blue-700 mb-4">🏛️ Legislla</h1>
        <router-view></router-view>
        @yield('content')
    </div>

    <!-- Vue inicial -->
    <script>
      const { createApp } = Vue;
      createApp({}).mount('#app');
    </script>
</body>
</html>
