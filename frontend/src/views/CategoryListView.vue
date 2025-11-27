<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Categories</h1>
        <p class="text-gray-500">Organize your products into categories</p>
      </div>
      <button 
        @click="openAddModal" 
        class="flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2.5 rounded-xl hover:shadow-lg transition-all"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        <span>Add Category</span>
      </button>
    </div>

    <!-- Categories Table -->
    <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200/50 overflow-hidden">
      <DataTable :columns="columns" :data="categories" :loading="loading" @page-change="fetchCategories">
        <template #cell-name="{ item }">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold">
              {{ item.name.charAt(0) }}
            </div>
            <div>
              <div class="font-medium text-gray-900">{{ item.name }}</div>
              <div class="text-xs text-gray-500">{{ item.slug }}</div>
            </div>
          </div>
        </template>
        <template #cell-description="{ item }">
          <span class="text-gray-600">{{ item.description || 'No description' }}</span>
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
              @click="deleteCategory(item)" 
              class="text-red-600 hover:text-red-700 font-medium text-sm"
            >
              Delete
            </button>
          </div>
        </template>
      </DataTable>
    </div>

    <CategoryFormModal
      :isOpen="isCategoryFormModalOpen"
      :category="editingCategory"
      @close="closeCategoryFormModal"
      @saved="handleCategorySaved"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../axios'
import DataTable from '../components/DataTable.vue'
import CategoryFormModal from '../components/CategoryFormModal.vue'

const categories = ref({ data: [] })
const loading = ref(false)
const isCategoryFormModalOpen = ref(false)
const editingCategory = ref(null)

const columns = [
  { key: 'name', label: 'Category' },
  { key: 'description', label: 'Description' },
]

const fetchCategories = async (url = '/api/categories') => {
  loading.value = true
  try {
    const response = await axios.get(url)
    categories.value = response.data
  } catch (error) {
    console.error('Error fetching categories:', error)
  } finally {
    loading.value = false
  }
}

const openAddModal = () => {
  editingCategory.value = null
  isCategoryFormModalOpen.value = true
}

const openEditModal = (category) => {
  editingCategory.value = category
  isCategoryFormModalOpen.value = true
}

const closeCategoryFormModal = () => {
  isCategoryFormModalOpen.value = false
  editingCategory.value = null
}

const handleCategorySaved = () => {
  fetchCategories(categories.value.current_page_url || '/api/categories')
}

const deleteCategory = async (category) => {
  if (!confirm(`Are you sure you want to delete "${category.name}"?`)) {
    return
  }

  try {
    await axios.delete(`/api/categories/${category.id}`)
    fetchCategories(categories.value.current_page_url || '/api/categories')
  } catch (error) {
    alert('Failed to delete category: ' + (error.response?.data?.message || error.message))
  }
}

onMounted(() => {
  fetchCategories()
})
</script>
