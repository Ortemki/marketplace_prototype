<template>
  <div class="rounded-3xl border border-line bg-white p-5 shadow-sm">
    <div class="grid gap-4 md:grid-cols-[1fr_220px_auto] md:items-end">
      <div>
        <label class="text-sm font-medium text-slate-700" for="buyer-search">
          {{ t.seller.filters.search }}
        </label>
        <input
          id="buyer-search"
          :value="model.search"
          type="search"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
          :placeholder="t.seller.filters.search_placeholder"
          @input="$emit('update-field', 'search', $event.target.value)"
          @keydown.enter.prevent="$emit('search-submit')"
        />
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="buyer-category">
          {{ t.seller.filters.category }}
        </label>
        <select
          id="buyer-category"
          :value="model.category_id ?? ''"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
          @change="$emit('update-field', 'category_id', $event.target.value ? Number($event.target.value) : null)"
        >
          <option value="">{{ t.seller.filters.all_categories }}</option>
          <option v-for="category in filterOptions.categories" :key="category.id" :value="category.id">
            {{ category.name }} ({{ category.count }})
          </option>
        </select>
      </div>

      <button
        type="button"
        class="rounded-full border border-line px-5 py-3 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
        @click="$emit('reset')"
      >
        {{ t.seller.filters.reset }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

defineProps({
  model: {
    type: Object,
    required: true,
  },
  filterOptions: {
    type: Object,
    required: true,
  },
});

defineEmits(['update-field', 'reset', 'search-submit']);

const { t } = useI18n();
</script>
