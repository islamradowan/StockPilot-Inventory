<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
      <p class="text-gray-500">Welcome back! Here's what's happening with your inventory.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
      <!-- Total Value -->
      <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <p class="text-sm text-blue-100 uppercase font-semibold mb-1">Total Value</p>
        <p class="text-3xl font-bold">${{ formatCurrency(stats.total_inventory_value) }}</p>
      </div>

      <!-- Total Products -->
      <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
        </div>
        <p class="text-sm text-purple-100 uppercase font-semibold mb-1">Products</p>
        <p class="text-3xl font-bold">{{ stats.total_products }}</p>
      </div>

      <!-- Categories -->
      <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
          </div>
        </div>
        <p class="text-sm text-emerald-100 uppercase font-semibold mb-1">Categories</p>
        <p class="text-3xl font-bold">{{ stats.total_categories }}</p>
      </div>

      <!-- Low Stock -->
      <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
        <p class="text-sm text-orange-100 uppercase font-semibold mb-1">Low Stock</p>
        <p class="text-3xl font-bold">{{ stats.low_stock_count }}</p>
      </div>

      <!-- Out of Stock -->
      <div class="bg-gradient-to-br from-red-500 to-rose-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
        </div>
        <p class="text-sm text-red-100 uppercase font-semibold mb-1">Out of Stock</p>
        <p class="text-3xl font-bold">{{ stats.out_of_stock_count }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
      <!-- Chart Card -->
      <div class="lg:col-span-2 bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-lg border border-gray-200/50">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Transaction Activity</h2>
        <div class="h-80">
          <Bar v-if="chartData" :data="chartData" :options="chartOptions" />
          <div v-else class="flex items-center justify-center h-full">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
          </div>
        </div>
      </div>

      <!-- Top Products -->
      <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-lg border border-gray-200/50">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Top Products</h2>
        <div class="space-y-3">
          <div
            v-for="(product, index) in stats.top_products"
            :key="product.id"
            class="flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 transition-colors"
          >
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                {{ index + 1 }}
              </div>
              <div>
                <p class="font-medium text-gray-900 text-sm">{{ product.name }}</p>
                <p class="text-xs text-gray-500">{{ product.sku }}</p>
              </div>
            </div>
            <span class="font-semibold text-blue-600">{{ product.quantity }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Low Stock Alert -->
      <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-lg border border-gray-200/50">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-gray-900">⚠️ Low Stock Alerts</h2>
          <router-link to="/products" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All →</router-link>
        </div>
        <div class="space-y-2 max-h-80 overflow-y-auto">
          <div
            v-for="item in stats.low_stock_items"
            :key="item.id"
            class="flex items-center justify-between p-3 rounded-xl bg-red-50 hover:bg-red-100 transition-colors border border-red-100"
          >
            <div>
              <p class="font-medium text-gray-900 text-sm">{{ item.name }}</p>
              <p class="text-xs text-gray-500">{{ item.category?.name }} • {{ item.supplier?.name }}</p>
            </div>
            <div class="text-right">
              <p class="font-bold text-red-600">{{ item.quantity }}</p>
              <p class="text-xs text-gray-500">Min: {{ item.min_stock_level }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-lg border border-gray-200/50">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Transactions</h2>
        <div class="space-y-2 max-h-80 overflow-y-auto">
          <div
            v-for="tx in stats.recent_transactions"
            :key="tx.id"
            class="flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors"
          >
            <div class="flex items-center space-x-3">
              <div :class="tx.type === 'IN' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'" class="p-2 rounded-lg">
                <svg v-if="tx.type === 'IN'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                </svg>
              </div>
              <div>
                <p class="font-medium text-gray-900 text-sm">{{ tx.product?.name || 'Unknown' }}</p>
                <p class="text-xs text-gray-500">{{ new Date(tx.created_at).toLocaleDateString() }}</p>
              </div>
            </div>
            <span :class="tx.type === 'IN' ? 'text-green-600' : 'text-red-600'" class="font-semibold">{{ tx.type === 'IN' ? '+' : '-' }}{{ tx.quantity }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../axios'
import { Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
} from 'chart.js'

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
)

const stats = ref({
  total_inventory_value: 0,
  total_products: 0,
  total_categories: 0,
  low_stock_count: 0,
  out_of_stock_count: 0,
  recent_transactions: [],
  low_stock_items: [],
  top_products: [],
})

const chartData = ref(null)
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      grid: {
        color: 'rgba(0, 0, 0, 0.05)'
      }
    },
    x: {
      grid: {
        display: false
      }
    }
  }
}

const fetchStats = async () => {
  try {
    const response = await axios.get('/api/dashboard')
    stats.value = response.data

    chartData.value = {
      labels: stats.value.recent_transactions.map(
        (tx) => tx.product?.name || 'Unknown'
      ),
      datasets: [
        {
          label: 'Quantity',
          backgroundColor: 'rgba(59, 130, 246, 0.8)',
          data: stats.value.recent_transactions.map((tx) => tx.quantity),
          borderRadius: 8,
        },
      ],
    }
  } catch (error) {
    console.error('Error fetching dashboard stats:', error)
  }
}

const formatCurrency = (value) => {
  return Number(value).toFixed(2)
}

onMounted(() => {
  fetchStats()
})
</script>
