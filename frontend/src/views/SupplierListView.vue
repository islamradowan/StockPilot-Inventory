<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Suppliers</h1>
        <p class="text-gray-500">Manage your supplier relationships</p>
      </div>
      <button 
        @click="openAddModal" 
        class="flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2.5 rounded-xl hover:shadow-lg transition-all"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        <span>Add Supplier</span>
      </button>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200/50 overflow-hidden">
      <DataTable :columns="columns" :data="suppliers" :loading="loading" @page-change="fetchSuppliers">
        <template #cell-name="{ item }">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-white font-bold">
              {{ item.name.charAt(0) }}
            </div>
            <div class="font-medium text-gray-900">{{ item.name }}</div>
          </div>
        </template>
        <template #cell-contact="{ item }">
          <div>
            <div class="text-sm font-medium text-gray-900">{{ item.contact_person }}</div>
            <div class="text-xs text-gray-500">{{ item.email }}</div>
          </div>
        </template>
        <template #cell-phone="{ item }">
          <span class="text-gray-600">{{ item.phone }}</span>
        </template>
        <template #actions="{ item }">
          <div class="flex items-center space-x-3">
            <button 
              @click="openEditModal(item)" 
              class="text-indigo-600 hover:text-indigo-700 font-medium text-sm"
            >
              Edit
            </button>
            <button 
              @click="deleteSupplier(item)" 
              class="text-red-600 hover:text-red-700 font-medium text-sm"
            >
              Delete
            </button>
          </div>
        </template>
      </DataTable>
    </div>

    <SupplierFormModal
      :isOpen="isSupplierFormModalOpen"
      :supplier="editingSupplier"
      @close="closeSupplierFormModal"
      @saved="handleSupplierSaved"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../axios'
import DataTable from '../components/DataTable.vue'
import SupplierFormModal from '../components/SupplierFormModal.vue'

const suppliers = ref({ data: [] })
const loading = ref(false)
const isSupplierFormModalOpen = ref(false)
const editingSupplier = ref(null)

const columns = [
  { key: 'name', label: 'Company' },
  { key: 'contact', label: 'Contact' },
  { key: 'phone', label: 'Phone' },
]

const fetchSuppliers = async (url = '/api/suppliers') => {
  loading.value = true
  try {
    const response = await axios.get(url)
    suppliers.value = response.data
  } catch (error) {
    console.error('Error fetching suppliers:', error)
  } finally {
    loading.value = false
  }
}

const openAddModal = () => {
  editingSupplier.value = null
  isSupplierFormModalOpen.value = true
}

const openEditModal = (supplier) => {
  editingSupplier.value = supplier
  isSupplierFormModalOpen.value = true
}

const closeSupplierFormModal = () => {
  isSupplierFormModalOpen.value = false
  editingSupplier.value = null
}

const handleSupplierSaved = () => {
  fetchSuppliers(suppliers.value.current_page_url || '/api/suppliers')
}

const deleteSupplier = async (supplier) => {
  if (!confirm(`Are you sure you want to delete "${supplier.name}"?`)) {
    return
  }

  try {
    await axios.delete(`/api/suppliers/${supplier.id}`)
    fetchSuppliers(suppliers.value.current_page_url || '/api/suppliers')
  } catch (error) {
    alert('Failed to delete supplier: ' + (error.response?.data?.message || error.message))
  }
}

onMounted(() => {
  fetchSuppliers()
})
</script>
