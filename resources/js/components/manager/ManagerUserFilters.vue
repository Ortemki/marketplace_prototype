<template>
  <div class="rounded-3xl border border-line bg-white p-5 shadow-sm">
    <div class="grid gap-4 md:grid-cols-[1fr_180px_180px_auto] md:items-end">
      <div>
        <label class="text-sm font-medium text-slate-700" for="user-search">
          {{ t.manager.filters.search }}
        </label>
        <input
          id="user-search"
          :value="model.search"
          type="search"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
          :placeholder="t.manager.filters.search_placeholder"
          @input="$emit('update-field', 'search', $event.target.value)"
          @keydown.enter.prevent="$emit('search-submit')"
        />
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="user-role">
          {{ t.manager.filters.role }}
        </label>
        <select
          id="user-role"
          :value="model.role ?? ''"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
          @change="$emit('update-field', 'role', $event.target.value || null)"
        >
          <option value="">{{ t.manager.filters.all_roles }}</option>
          <option v-for="role in filterOptions.roles" :key="role.slug" :value="role.slug">
            {{ role.label }}
          </option>
        </select>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="user-status">
          {{ t.manager.filters.status }}
        </label>
        <select
          id="user-status"
          :value="model.status ?? ''"
          class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
          @change="$emit('update-field', 'status', $event.target.value || null)"
        >
          <option value="">{{ t.manager.filters.all_statuses }}</option>
          <option v-for="status in filterOptions.statuses" :key="status.value" :value="status.value">
            {{ status.label }}
          </option>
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
</script>
