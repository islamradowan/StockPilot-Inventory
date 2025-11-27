<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">My Profile</h1>
      <p class="text-gray-500">Manage your account settings and preferences</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Profile Information -->
      <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-lg border border-gray-200/50">
        <div class="flex items-center space-x-4 mb-6">
          <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
            {{ form.name.charAt(0) }}
          </div>
          <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ form.name }}</h2>
            <p class="text-gray-500">{{ form.email }}</p>
          </div>
        </div>

        <form @submit.prevent="updateProfile" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
            <input 
              v-model="form.name" 
              type="text" 
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
              required 
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <input 
              v-model="form.email" 
              type="email" 
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
              required 
            />
          </div>
          <button 
            type="submit" 
            class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold py-3 rounded-xl hover:shadow-lg transition-all"
            :disabled="saving"
          >
            {{ saving ? 'Saving...' : 'Update Profile' }}
          </button>
        </form>
      </div>

      <!-- Change Password -->
      <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-lg border border-gray-200/50">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Change Password</h2>
        <form @submit.prevent="updatePassword" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
            <input 
              v-model="passwordForm.current_password" 
              type="password" 
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
              required 
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
            <input 
              v-model="passwordForm.password" 
              type="password" 
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
              required 
              minlength="8"
            />
            <p class="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
            <input 
              v-model="passwordForm.password_confirmation" 
              type="password" 
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
              required 
              minlength="8"
            />
          </div>
          <button 
            type="submit" 
            class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold py-3 rounded-xl hover:shadow-lg transition-all"
            :disabled="savingPassword"
          >
            {{ savingPassword ? 'Updating...' : 'Change Password' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../axios'
import { useAuthStore } from '../stores/auth'

const authStore = useAuthStore()

const form = ref({
  name: '',
  email: ''
})

const passwordForm = ref({
  current_password: '',
  password: '',
  password_confirmation: ''
})

const saving = ref(false)
const savingPassword = ref(false)

const loadUserData = () => {
  if (authStore.user) {
    form.value.name = authStore.user.name
    form.value.email = authStore.user.email
  }
}

const updateProfile = async () => {
  saving.value = true
  try {
    const response = await axios.put('/api/profile', form.value)
    authStore.user = response.data.user
    alert('Profile updated successfully!')
  } catch (error) {
    alert('Failed to update profile: ' + (error.response?.data?.message || error.message))
  } finally {
    saving.value = false
  }
}

const updatePassword = async () => {
  if (passwordForm.value.password !== passwordForm.value.password_confirmation) {
    alert('Passwords do not match!')
    return
  }

  savingPassword.value = true
  try {
    await axios.put('/api/profile', {
      current_password: passwordForm.value.current_password,
      password: passwordForm.value.password,
      password_confirmation: passwordForm.value.password_confirmation
    })
    
    passwordForm.value = {
      current_password: '',
      password: '',
      password_confirmation: ''
    }
    
    alert('Password changed successfully!')
  } catch (error) {
    alert('Failed to change password: ' + (error.response?.data?.message || error.message))
  } finally {
    savingPassword.value = false
  }
}

onMounted(() => {
  loadUserData()
})
</script>
