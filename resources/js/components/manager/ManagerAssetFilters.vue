<template>
  <div class="rounded-3xl border border-line bg-white p-5 shadow-sm">
    <div class="grid gap-4 md:grid-cols-[1fr_200px_200px_auto] md:items-end">
      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-search">
          {{ t.manager.filters.search }}
        </label>
        <input
          id="asset-search"
          :value="model.search"
          type="search"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
          :placeholder="t.manager.filters.search_placeholder"
          @input="$emit('update-field', 'search', $event.target.value)"
          @keydown.enter.prevent="$emit('search-submit')"
        />
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-category">
          {{ t.manager.filters.category }}
        </label>
        <select
          id="asset-category"
          :value="model.category_id ?? ''"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
          @change="$emit('update-field', 'category_id', $event.target.value ? Number($event.target.value) : null)"
        >
          <option value="">{{ t.manager.filters.all_categories }}</option>
          <option v-for="category in filterOptions.categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-visibility">
          {{ t.manager.filters.visibility }}
        </label>
        <select
          id="asset-visibility"
          :value="model.is_visible ?? ''"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
          @change="$emit('update-field', 'is_visible', parseVisibility($event.target.value))"
        >
          <option value="">{{ t.manager.filters.all_visibility }}</option>
          <option value="1">{{ t.manager.filters.visible_only }}</option>
          <option value="0">{{ t.manager.filters.hidden_only }}</option>
        </select>
      </div>

      <button
        type="button"
        class="rounded-full border border-line px-5 py-3 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
        @click="$emit('reset')"
      >
        {{ t.manager.filters.reset }}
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

function parseVisibility(value) {
  if (value === '') {
    return null;
  }

  return value === '1';
}
</script>
