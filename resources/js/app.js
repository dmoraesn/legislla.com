import './bootstrap';
import { createApp } from 'vue';
import Chart from 'chart.js/auto';
import Dashboard from './Components/Dashboard.vue';

const el = document.getElementById('dashboard-app');
window.Chart = Chart;

if (el) {
    createApp(Dashboard).mount(el);
}
