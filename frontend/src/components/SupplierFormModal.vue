<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
      <h2 class="text-2xl font-bold mb-4">{{ isEditMode ? 'Edit Supplier' : 'Add Supplier' }}</h2>
      <form @submit.prevent="submit">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="block text-gray-700 mb-1">Company Name *</label>
            <input v-model="form.name" type="text" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Contact Person *</label>
            <input v-model="form.contact_person" type="text" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Email *</label>
            <input v-model="form.email" type="email" class="w-full border p-2 rounded" required />
          </div>
          <div>
            <label class="block text-gray-700 mb-1">Phone *</label>
            <input v-model="form.phone" type="tel" class="w-full border p-2 rounded" required />
          </div>
          <div class="col-span-2">
            <label class="block text-gray-700 mb-1">Address *</label>
            <textarea v-model="form.address" class="w-full border p-2 rounded" rows="3" required></textarea>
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
import { ref, watch } from 'vue'
import axios from '../axios'

const props = defineProps({
  isOpen: Boolean,
  supplier: Object
})

const emit = defineEmits(['close', 'saved'])

const form = ref({
  name: '',
  contact_person: '',
  email: '',
  phone: '',
  address: ''
})

const isEditMode = ref(false)

watch(() => props.supplier, (newSupplier) => {
  if (newSupplier) {
    isEditMode.value = true
    form.value = { ...newSupplier }
  } else {
    isEditMode.value = false
    form.value = {
      name: '',
      contact_person: '',
      email: '',
      phone: '',
      address: ''
    }
  }
})

const submit = async () => {
  try {
    if (isEditMode.value) {
      await axios.put(`/api/suppliers/${props.supplier.id}`, form.value)
    } else {
      await axios.post('/api/suppliers', form.value)
    }
    emit('saved')
    emit('close')
  } catch (error) {
    alert('Failed to save supplier: ' + (error.response?.data?.message || error.message))
  }
}
</script>
