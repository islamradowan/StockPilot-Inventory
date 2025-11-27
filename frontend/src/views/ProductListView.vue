<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Products</h1>
        <p class="text-gray-500">Manage your product inventory</p>
      </div>
      <div class="flex gap-3">
        <button 
          @click="exportProducts" 
          class="flex items-center space-x-2 bg-white border border-gray-300 text-gray-700 px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all shadow-sm"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span>Export CSV</span>
        </button>
        <button 
          @click="openAddModal" 
          class="flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2.5 rounded-xl hover:shadow-lg transition-all"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          <span>Add Product</span>
        </button>
      </div>
    </div>

    <!-- Filters -->
    <ProductFilters @filter-change="handleFilterChange" class="mb-6" />

    <!-- Products Table -->
    <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200/50 overflow-hidden">
      <DataTable :columns="columns" :data="products" :loading="loading" @page-change="fetchProducts">
        <template #cell-name="{ item }">
          <div class="font-medium text-gray-900">{{ item.name }}</div>
          <div class="text-xs text-gray-500">{{ item.sku }}</div>
        </template>
        <template #cell-category="{ item }">
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
            {{ item.category?.name || 'N/A' }}
          </span>
        </template>
        <template #cell-price="{ item }">
          <span class="font-semibold text-gray-900">${{ Number(item.price).toFixed(2) }}</span>
        </template>
        <template #cell-quantity="{ item }">
          <span 
            :class="[
              'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
              item.quantity <= item.min_stock_level 
                ? 'bg-red-100 text-red-800' 
                : 'bg-green-100 text-green-800'
            ]"
          >
            {{ item.quantity }}
          </span>
        </template>
        <template #actions="{ item }">
          <div class="flex items-center space-x-2">
            <button 
              @click="openAdjustmentModal(item)" 
              class="text-blue-600 hover:text-blue-700 font-medium text-sm"
            >
              Adjust
            </button>
            <button 
              @click="openEditModal(item)" 
              class="text-indigo-600 hover:text-indigo-700 font-medium text-sm"
            >
              Edit
            </button>
            <button 
              @click="deleteProduct(item)" 
              class="text-red-600 hover:text-red-700 font-medium text-sm"
            >
              Delete
            </button>
          </div>
        </template>
      </DataTable>
    </div>

    <!-- Modals -->
    <StockAdjustmentModal 
      :isOpen="isAdjustmentModalOpen" 
      :product="selectedProduct" 
      @close="isAdjustmentModalOpen = false" 
      @saved="fetchProducts(products.current_page_url)" 
    />

    <ProductFormModal
      :isOpen="isProductFormModalOpen"
      :product="editingProduct"
      @close="closeProductFormModal"
      @saved="handleProductSaved"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../axios'
import DataTable from '../components/DataTable.vue'
import StockAdjustmentModal from '../components/StockAdjustmentModal.vue'
import ProductFormModal from '../components/ProductFormModal.vue'
import ProductFilters from '../components/ProductFilters.vue'

const products = ref({ data: [] })
const loading = ref(false)
const isAdjustmentModalOpen = ref(false)
const isProductFormModalOpen = ref(false)
const selectedProduct = ref(null)
const editingProduct = ref(null)
const currentFilters = ref({})

const columns = [
  { key: 'name', label: 'Product' },
  { key: 'category', label: 'Category' },
  { key: 'price', label: 'Price' },
  { key: 'quantity', label: 'Stock' },
]

const fetchProducts = async (url = '/api/products') => {
  loading.value = true
  try {
    const cleanFilters = Object.fromEntries(
      Object.entries(currentFilters.value).filter(([_, value]) => value !== '' && value !== null && value !== undefined)
    )
    
    const params = new URLSearchParams(cleanFilters)
    const paramsString = params.toString()
    const fullUrl = paramsString ? (url.includes('?') ? `${url}&${paramsString}` : `${url}?${paramsString}`) : url
    
    const response = await axios.get(fullUrl)
    products.value = response.data
  } catch (error) {
    console.error('Error fetching products:', error)
  } finally {
    loading.value = false
  }
}

const handleFilterChange = (filters) => {
  currentFilters.value = filters
  fetchProducts()
}

const exportProducts = () => {
  const cleanFilters = Object.fromEntries(
    Object.entries(currentFilters.value).filter(([_, value]) => value !== '' && value !== null && value !== undefined)
  )
  const params = new URLSearchParams(cleanFilters)
  const paramsString = params.toString()
  window.location.href = paramsString 
    ? `http://localhost:8000/api/export/products?${paramsString}` 
    : 'http://localhost:8000/api/export/products'
}

const openAdjustmentModal = (product) => {
  selectedProduct.value = product
  isAdjustmentModalOpen.value = true
}

const openAddModal = () => {
  editingProduct.value = null
  isProductFormModalOpen.value = true
}

const openEditModal = (product) => {
  editingProduct.value = product
  isProductFormModalOpen.value = true
}

const closeProductFormModal = () => {
  isProductFormModalOpen.value = false
  editingProduct.value = null
}

const handleProductSaved = () => {
  fetchProducts(products.value.current_page_url || '/api/products')
}

const deleteProduct = async (product) => {
  if (!confirm(`Are you sure you want to delete "${product.name}"?`)) {
    return
  }

  try {
    await axios.delete(`/api/products/${product.id}`)
    fetchProducts(products.value.current_page_url || '/api/products')
  } catch (error) {
    alert('Failed to delete product: ' + (error.response?.data?.message || error.message))
  }
}

onMounted(() => {
  fetchProducts()
})
</script>
