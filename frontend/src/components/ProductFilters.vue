<template>
  <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-lg border border-gray-200/50 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
      <!-- Search Input -->
      <div class="lg:col-span-2">
        <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Search Products</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <input 
            v-model="filters.search" 
            @input="debouncedSearch"
            type="text" 
            placeholder="Search by name or SKU..." 
            class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder-gray-400"
          />
          <div v-if="filters.search" class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <button @click="clearSearch" class="text-gray-400 hover:text-gray-600">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Category Filter -->
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Category</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
          </div>
          <select 
            v-model="filters.category_id" 
            @change="$emit('filter-change', filters)" 
            class="w-full pl-12 pr-10 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white"
          >
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
          <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Supplier Filter -->
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Supplier</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
          <select 
            v-model="filters.supplier_id" 
            @change="$emit('filter-change', filters)" 
            class="w-full pl-12 pr-10 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white"
          >
            <option value="">All Suppliers</option>
            <option v-for="sup in suppliers" :key="sup.id" :value="sup.id">{{ sup.name }}</option>
          </select>
          <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Stock Status Filter -->
      <div>
        <label class="block text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Stock Status</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <select 
            v-model="filters.stock_status" 
            @change="$emit('filter-change', filters)" 
            class="w-full pl-12 pr-10 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none bg-white"
          >
            <option value="">All Stock</option>
            <option value="low">Low Stock</option>
            <option value="out">Out of Stock</option>
          </select>
          <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Filters & Clear Button -->
    <div v-if="hasActiveFilters" class="mt-4 flex items-center justify-between">
      <div class="flex items-center space-x-2 flex-wrap gap-2">
        <span class="text-sm text-gray-600 font-medium">Active Filters:</span>
        <span v-if="filters.search" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
          Search: "{{ filters.search }}"
          <button @click="clearSearchFilter" class="ml-1.5 hover:text-blue-900">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
        <span v-if="filters.category_id" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
          Category: {{ getCategoryName(filters.category_id) }}
          <button @click="clearCategoryFilter" class="ml-1.5 hover:text-purple-900">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
        <span v-if="filters.supplier_id" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
          Supplier: {{ getSupplierName(filters.supplier_id) }}
          <button @click="clearSupplierFilter" class="ml-1.5 hover:text-green-900">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
        <span v-if="filters.stock_status" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
          {{ filters.stock_status === 'low' ? 'Low Stock' : 'Out of Stock' }}
          <button @click="clearStockFilter" class="ml-1.5 hover:text-orange-900">
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
      </div>
      <button 
        @click="clearFilters" 
        class="flex items-center space-x-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all text-sm font-medium"
      >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
        <span>Clear All</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from '../axios'

const emit = defineEmits(['filter-change'])

const filters = ref({
  search: '',
  category_id: '',
  supplier_id: '',
  stock_status: ''
})

const categories = ref([])
const suppliers = ref([])
let searchTimeout = null

const hasActiveFilters = computed(() => {
  return filters.value.search || filters.value.category_id || filters.value.supplier_id || filters.value.stock_status
})

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    emit('filter-change', filters.value)
  }, 500)
}

const clearSearch = () => {
  filters.value.search = ''
  emit('filter-change', filters.value)
}

const clearSearchFilter = () => {
  filters.value.search = ''
  emit('filter-change', filters.value)
}

const clearCategoryFilter = () => {
  filters.value.category_id = ''
  emit('filter-change', filters.value)
}

const clearSupplierFilter = () => {
  filters.value.supplier_id = ''
  emit('filter-change', filters.value)
}

const clearStockFilter = () => {
  filters.value.stock_status = ''
  emit('filter-change', filters.value)
}

const clearFilters = () => {
  filters.value = {
    search: '',
    category_id: '',
    supplier_id: '',
    stock_status: ''
  }
  emit('filter-change', filters.value)
}

const getCategoryName = (id) => {
  const category = categories.value.find(c => c.id == id)
  return category ? category.name : ''
}

const getSupplierName = (id) => {
  const supplier = suppliers.value.find(s => s.id == id)
  return supplier ? supplier.name : ''
}

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories?per_page=100')
    categories.value = response.data.data || []
  } catch (error) {
    console.error('Error fetching categories:', error)
  }
}

const fetchSuppliers = async () => {
  try {
    const response = await axios.get('/api/suppliers?per_page=100')
    suppliers.value = response.data.data || []
  } catch (error) {
    console.error('Error fetching suppliers:', error)
  }
}

onMounted(() => {
  fetchCategories()
  fetchSuppliers()
})
</script>
