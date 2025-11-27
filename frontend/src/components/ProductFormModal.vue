<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
      <h2 class="text-2xl font-bold mb-4">{{ isEditMode ? 'Edit Product' : 'Add Product' }}</h2>
      <form @submit.prevent="submit">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-gray-700 mb-1">Product Name *</label>
            <input v-model="form.name" type="text" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">SKU *</label>
            <input v-model="form.sku" type="text" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Category *</label>
            <select v-model="form.category_id" class="w-full border p-2 rounded" required>
              <option value="">Select Category</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Supplier *</label>
            <select v-model="form.supplier_id" class="w-full border p-2 rounded" required>
              <option value="">Select Supplier</option>
              <option v-for="sup in suppliers" :key="sup.id" :value="sup.id">{{ sup.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Price *</label>
            <input v-model.number="form.price" type="number" step="0.01" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Quantity *</label>
            <input v-model.number="form.quantity" type="number" class="w-full border p-2 rounded" required />
          </div>
          <div class="col-span-2">
            <label class="block text-gray-700 mb-1">Minimum Stock Level *</label>
            <input v-model.number="form.min_stock_level" type="number" class="w-full border p-2 rounded" required />
          </div>
        </div>
        <div class="flex justify-end space-x-2 mt-6">
          <button type="button" @click="$emit('close')" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue'
import axios from '../axios'

const props = defineProps({
  isOpen: Boolean,
  product: Object
})

const emit = defineEmits(['close', 'saved'])

const form = ref({
  name: '',
  sku: '',
  category_id: '',
  supplier_id: '',
  price: 0,
  quantity: 0,
  min_stock_level: 10
})

const categories = ref([])
const suppliers = ref([])
const isEditMode = ref(false)

watch(() => props.product, (newProduct) => {
  if (newProduct) {
    isEditMode.value = true
    form.value = { ...newProduct }
  } else {
    isEditMode.value = false
    form.value = {
      name: '',
      sku: '',
      category_id: '',
      supplier_id: '',
      price: 0,
      quantity: 0,
      min_stock_level: 10
    }
  }
})

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data.data || response.data
  } catch (error) {
    console.error('Error fetching categories:', error)
  }
}

const fetchSuppliers = async () => {
  try {
    const response = await axios.get('/api/suppliers')
    suppliers.value = response.data.data || response.data
  } catch (error) {
    console.error('Error fetching suppliers:', error)
  }
}

const submit = async () => {
  try {
    if (isEditMode.value) {
      await axios.put(`/api/products/${props.product.id}`, form.value)
    } else {
      await axios.post('/api/products', form.value)
    }
    emit('saved')
    emit('close')
  } catch (error) {
    alert('Failed to save product: ' + (error.response?.data?.message || error.message))
  }
}

onMounted(() => {
  fetchCategories()
  fetchSuppliers()
})
</script>
