<template>
  <div class="min-h-screen bg-gray-50 flex flex-col">
    <!-- Navbar Superior -->
    <header class="flex justify-between items-center bg-white shadow-sm px-8 py-4">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

      <div class="flex items-center space-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 7l9-4 9 4-9 4-9-4zm0 8l9 4 9-4m-9-4v8"/>
        </svg>
        <h1 class="font-bold text-xl text-blue-700">Legislla</h1>
      </div>

      <nav class="hidden md:flex space-x-6 text-gray-600 font-medium">
        <a href="#" class="hover:text-blue-600">Dashboard</a>
        <a href="#" class="hover:text-blue-600">Matérias</a>
        <a href="#" class="hover:text-blue-600">IA Legislativa</a>
        <a href="#" class="hover:text-blue-600">Relatórios</a>
        <a href="#" class="hover:text-blue-600">Documentos</a>
        <a href="#" class="hover:text-blue-600">Configurações</a>
      </nav>

      <div class="flex items-center space-x-3">
        <span class="text-gray-500 text-sm">{{ today }}</span>
        <div class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-full font-semibold">
          {{ userInitial }}
        </div>
      </div>
    </header>

    <!-- Conteúdo principal -->
    <main class="flex-1 px-8 py-6">
      <h2 class="text-xl font-semibold text-gray-700 mb-6">Painel de Controle</h2>

      <!-- Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard color="blue" icon="document-text" label="Apresentadas" :value="128" />
        <StatCard color="green" icon="check-circle" label="Aprovadas" :value="96" />
        <StatCard color="yellow" icon="arrows-right-left" label="Tramitando" :value="22" />
        <StatCard color="gray" icon="archive-box" label="Arquivadas" :value="10" />
      </div>

      <!-- Gráfico e categorias -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow">
          <h3 class="text-sm font-semibold text-gray-600 mb-3">
            Total de Proposições - Últimos 6 meses
          </h3>
          <canvas id="chartProposicoes"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow">
          <h3 class="text-sm font-semibold text-gray-600 mb-3">Top Categorias</h3>
          <ul class="space-y-2 text-gray-600">
            <li class="flex justify-between"><span>Meio Ambiente</span><span class="font-bold text-blue-600">58</span></li>
            <li class="flex justify-between"><span>Segurança Pública</span><span class="font-bold text-blue-600">34</span></li>
            <li class="flex justify-between"><span>Direitos Humanos</span><span class="font-bold text-blue-600">18</span></li>
            <li class="flex justify-between"><span>Saúde</span><span class="font-bold text-blue-600">12</span></li>
          </ul>
        </div>
      </div>

      <!-- Proposições Recentes -->
      <div class="bg-white rounded-2xl p-6 shadow">
        <h3 class="text-sm font-semibold text-gray-600 mb-3">Proposições Recentes</h3>
        <table class="min-w-full text-sm text-left text-gray-600">
          <thead class="text-gray-500 border-b border-gray-200">
            <tr>
              <th class="py-2">Título</th>
              <th>Status</th>
              <th>Autor</th>
              <th>Data</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b border-gray-100">
              <td>Projeto de Lei 123/2024</td>
              <td class="text-green-600 font-semibold">Aprovado</td>
              <td>Vereador Silva</td>
              <td>10/10/2024</td>
            </tr>
            <tr>
              <td>Requerimento 87/2024</td>
              <td class="text-yellow-600 font-semibold">Em Tramitação</td>
              <td>Vereadora Souza</td>
              <td>09/10/2024</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Chart from 'chart.js/auto'

const today = new Date().toLocaleDateString('pt-BR', {
  day: '2-digit',
  month: 'long',
  year: 'numeric'
})

const userInitial = 'B'

onMounted(() => {
  const ctx = document.getElementById('chartProposicoes')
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
        y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
        x: { grid: { color: '#f0f0f0' } }
      }
    }
  })
})
</script>

<script>
export default {
  components: {
    StatCard: {
      props: ['label', 'value', 'icon', 'color'],
      template: `
        <div class="bg-white rounded-2xl shadow p-5 flex items-center justify-between hover:shadow-lg transition">
          <div>
            <p class="text-sm text-gray-500">{{ label }}</p>
            <p :class="'text-3xl font-bold text-' + color + '-600'">{{ value }}</p>
          </div>
          <span class="material-symbols-outlined text-gray-300 text-4xl">{{ icon }}</span>
        </div>
      `
    }
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined');
</style>
