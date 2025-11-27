<template>
  <div
    v-if="isOpen"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
  >
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
      <h2 class="text-xl font-bold mb-4">Adjust Stock: {{ product?.name }}</h2>
      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block text-gray-700">Type</label>
          <select v-model="form.type" class="w-full border p-2 rounded">
            <option value="IN">Add Stock (IN)</option>
            <option value="OUT">Remove Stock (OUT)</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block text-gray-700">Quantity</label>
          <input
            v-model.number="form.quantity"
            type="number"
            min="1"
            class="w-full border p-2 rounded"
            required
          />
        </div>
        <div class="mb-4">
          <label class="block text-gray-700">Notes</label>
          <textarea
            v-model="form.notes"
            class="w-full border p-2 rounded"
          ></textarea>
        </div>
        <div class="flex justify-end space-x-2">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
          >
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";
import axios from "../axios";

const props = defineProps({
  isOpen: Boolean,
  product: Object,
});

const emit = defineEmits(["close", "saved"]);

const form = ref({
  type: "IN",
  quantity: 1,
  notes: "",
});

watch(
  () => props.product,
  () => {
    form.value = { type: "IN", quantity: 1, notes: "" };
  }
);

const submit = async () => {
  try {
    await axios.post("/api/stock/adjust", {
      product_id: props.product.id,
      ...form.value,
    });
    emit("saved");
    emit("close");
  } catch (error) {
    alert(
      "Failed to adjust stock: " +
        (error.response?.data?.message || error.message)
    );
  }
};
</script>
