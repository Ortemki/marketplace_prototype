<template>
  <section class="space-y-4">
    <div class="relative">
      <input
        :value="model.search"
        type="search"
        class="listing-search w-full rounded-full border border-line bg-white py-3.5 pl-5 pr-12 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
        :placeholder="t.marketplace.filters.search_placeholder"
        @input="$emit('update-field', 'search', $event.target.value)"
        @keydown.enter.prevent="$emit('search-submit')"
      />
      <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">⌕</span>
    </div>

    <div class="flex flex-wrap gap-2">
      <button
        type="button"
        class="category-pill"
        :class="{ 'category-pill--active': !model.category_id }"
        @click="$emit('update-field', 'category_id', '')"
      >
        {{ t.marketplace.filters.all }} ({{ allAssetsCount }})
      </button>
      <button
        v-for="category in filterOptions.categories"
        :key="category.id"
        type="button"
        class="category-pill"
        :class="{ 'category-pill--active': String(model.category_id) === String(category.id) }"
        @click="$emit('update-field', 'category_id', String(category.id))"
      >
        {{ category.name }} ({{ category.count ?? 0 }})
      </button>
    </div>

    <div class="advanced-filters rounded-2xl border border-line bg-white px-4 py-3" :class="{ 'advanced-filters--open': advancedOpen }">
      <button
        type="button"
        class="flex w-full items-center gap-2 text-left text-sm font-medium text-slate-700"
        :aria-expanded="advancedOpen"
        @click="advancedOpen = !advancedOpen"
      >
        <span class="advanced-filters__caret" aria-hidden="true">▶</span>
        {{ t.marketplace.filters.advanced }}
      </button>

      <div class="advanced-filters__panel">
        <div class="advanced-filters__content">
          <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div>
              <label class="text-xs font-medium text-slate-500">{{ t.marketplace.filters.country }}</label>
              <select
                :value="model.country_code"
                class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none focus:border-brand"
                @change="$emit('update-field', 'country_code', $event.target.value)"
              >
                <option value="">{{ t.marketplace.filters.all }}</option>
                <option v-for="country in filterOptions.countries" :key="country.code" :value="country.code">
                  {{ country.label }}
                </option>
              </select>
            </div>
            <div>
              <label class="text-xs font-medium text-slate-500">{{ t.marketplace.filters.status }}</label>
              <select
                :value="model.asset_status_id"
                class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none focus:border-brand"
                @change="$emit('update-field', 'asset_status_id', $event.target.value)"
              >
                <option value="">{{ t.marketplace.filters.all }}</option>
                <option v-for="status in filterOptions.statuses" :key="status.id" :value="status.id">
                  {{ status.name }}
                </option>
              </select>
            </div>
            <div>
              <label class="text-xs font-medium text-slate-500">{{ t.marketplace.filters.currency }}</label>
              <select
                :value="model.currency_id"
                class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none focus:border-brand"
                @change="$emit('update-field', 'currency_id', $event.target.value)"
              >
                <option value="">{{ t.marketplace.filters.all }}</option>
                <option v-for="currency in filterOptions.currencies" :key="currency.id" :value="currency.id">
                  {{ currency.code }} ({{ currency.symbol }})
                </option>
              </select>
            </div>
            <div class="flex items-end">
              <button
                type="button"
                class="w-full rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
                @click="$emit('reset')"
              >
                {{ t.marketplace.filters.reset }}
              </button>
            </div>
            <div>
              <label class="text-xs font-medium text-slate-500">{{ t.marketplace.filters.min_price }}</label>
              <input
                :value="model.min_price_display"
                type="text"
                inputmode="numeric"
                class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none focus:border-brand"
                :placeholder="t.buyer.fields.amount_placeholder"
                @input="onPriceInput('min_price_display', $event)"
              />
            </div>
            <div>
              <label class="text-xs font-medium text-slate-500">{{ t.marketplace.filters.max_price }}</label>
              <input
                :value="model.max_price_display"
                type="text"
                inputmode="numeric"
                class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none focus:border-brand"
                :placeholder="t.buyer.fields.amount_placeholder"
                @input="onPriceInput('max_price_display', $event)"
              />
            </div>
          </div>
          <p v-if="errors.currency_id" class="mt-3 text-xs text-red-600">{{ errors.currency_id }}</p>
          <p v-if="errors.max_price_cents" class="mt-1 text-xs text-red-600">{{ errors.max_price_cents }}</p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useI18n } from '../../i18n/locale';
import { formatBudgetInput } from '../../utils/money';

const props = defineProps({
  model: {
    type: Object,
    required: true,
  },
  filterOptions: {
    type: Object,
    required: true,
  },
  errors: {
    type: Object,
    default: () => ({}),
  },
  totalAssets: {
    type: Number,
    default: 0,
  },
});

const emit = defineEmits(['update-field', 'reset', 'search-submit']);

const { t } = useI18n();
const advancedOpen = ref(false);

const allAssetsCount = computed(() => props.filterOptions.total_assets ?? props.totalAssets ?? 0);

function onPriceInput(field, event) {
  formatBudgetInput(event);
  emit('update-field', field, event.target.value);
}
</script>
