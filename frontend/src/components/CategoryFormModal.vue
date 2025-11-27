<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
      <h2 class="text-2xl font-bold mb-4">{{ isEditMode ? 'Edit Category' : 'Add Category' }}</h2>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Category Name *</label>
          <input v-model="form.name" type="text" class="w-full border p-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Slug *</label>
          <input v-model="form.slug" type="text" class="w-full border p-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Description</label>
          <textarea v-model="form.description" class="w-full border p-2 rounded" rows="3"></textarea>
        </div>
        <div class="flex justify-end space-x-2">
          <button type="button" @click="$emit('close')" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import axios from '../axios'

const props = defineProps({
  isOpen: Boolean,
  category: Object
})

const emit = defineEmits(['close', 'saved'])

const form = ref({
  name: '',
  slug: '',
  description: ''
})

const isEditMode = ref(false)

watch(() => props.category, (newCategory) => {
  if (newCategory) {
    isEditMode.value = true
    form.value = { ...newCategory }
  } else {
    isEditMode.value = false
    form.value = {
      name: '',
      slug: '',
      description: ''
    }
  }
})

const submit = async () => {
  try {
    if (isEditMode.value) {
      await axios.put(`/api/categories/${props.category.id}`, form.value)
    } else {
      await axios.post('/api/categories', form.value)
    }
    emit('saved')
    emit('close')
  } catch (error) {
    alert('Failed to save category: ' + (error.response?.data?.message || error.message))
  }
}
</script>
