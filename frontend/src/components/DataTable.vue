<template>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th
            v-for="col in columns"
            :key="col.key"
            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
          >
            {{ col.label }}
          </th>
          <th
            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
          >
            Actions
          </th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <tr v-if="loading">
          <td :colspan="columns.length + 1" class="px-6 py-4 text-center">
            Loading...
          </td>
        </tr>
        <tr v-else-if="!data.data || data.data.length === 0">
          <td :colspan="columns.length + 1" class="px-6 py-4 text-center">
            No data found
          </td>
        </tr>
        <tr v-else v-for="item in data.data" :key="item.id">
          <td
            v-for="col in columns"
            :key="col.key"
            class="px-6 py-4 whitespace-nowrap"
          >
            <slot :name="`cell-${col.key}`" :item="item">
              {{ item[col.key] }}
            </slot>
          </td>
          <td
            class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
          >
            <slot name="actions" :item="item"></slot>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Pagination -->
    <div
      v-if="data.links"
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6"
    >
      <div class="flex flex-1 justify-between sm:hidden">
        <button
          @click="changePage(data.prev_page_url)"
          :disabled="!data.prev_page_url"
          class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
        >
          Previous
        </button>
        <button
          @click="changePage(data.next_page_url)"
          :disabled="!data.next_page_url"
          class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
        >
          Next
        </button>
      </div>
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Showing <span class="font-medium">{{ data.from }}</span> to
            <span class="font-medium">{{ data.to }}</span> of
            <span class="font-medium">{{ data.total }}</span> results
          </p>
        </div>
        <div>
          <nav
            class="isolate inline-flex -space-x-px rounded-md shadow-sm"
            aria-label="Pagination"
          >
            <button
              v-for="link in data.links"
              :key="link.label"
              @click="changePage(link.url)"
              :disabled="!link.url || link.active"
              v-html="link.label"
              :class="[
                'relative inline-flex items-center px-4 py-2 text-sm font-semibold focus:z-20',
                link.active
                  ? 'z-10 bg-indigo-600 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                  : 'text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-offset-0',
                !link.url ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer',
              ]"
            ></button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  columns: Array,
  data: Object,
  loading: Boolean,
});

const emit = defineEmits(["page-change"]);

const changePage = (url) => {
  if (url) {
    emit("page-change", url);
  }
};
</script>
