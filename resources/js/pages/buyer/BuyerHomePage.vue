<template>
  <MarketplaceShell active-nav="home">
    <div class="space-y-5">
      <AssetFilters
        :model="filters"
        :filter-options="filterOptions"
        :errors="filterErrors"
        :total-assets="pagination.total"
        @update-field="updateFilter"
        @reset="resetFilters"
        @search-submit="submitSearch"
      />

      <Transition name="fade-up" mode="out-in">
        <BuyerRecommendationsPreview
          v-if="!hasActiveFilters"
          key="recommendations"
          @purchased="onRecommendationPurchased"
        />
      </Transition>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.marketplace.loading_assets }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.marketplace.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="fetchAssets"
          >
            {{ t.buyer.actions.retry }}
          </button>
        </div>

        <div v-else key="results" class="space-y-5">
          <TransitionGroup v-if="assets.length" name="asset-list" tag="div" class="asset-list space-y-5">
            <AssetCard
              v-for="asset in assets"
              :key="asset.slug"
              :asset="asset"
              from-source="marketplace"
              @purchased="onAssetPurchased"
            />
          </TransitionGroup>

          <div
            v-else
            class="rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center text-sm text-slate-500"
          >
            {{ t.marketplace.no_results }}
          </div>

          <div v-if="pagination.last_page > 1" class="flex flex-wrap items-center justify-center gap-3 pb-8">
            <button
              type="button"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50"
              :disabled="pagination.current_page <= 1 || loading"
              @click="goToPage(pagination.current_page - 1)"
            >
              {{ t.marketplace.pagination.previous }}
            </button>
            <span class="text-sm text-slate-600">
              {{ t.marketplace.pagination.page
                .replace(':current', pagination.current_page)
                .replace(':last', pagination.last_page) }}
            </span>
            <button
              type="button"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50"
              :disabled="pagination.current_page >= pagination.last_page || loading"
              @click="goToPage(pagination.current_page + 1)"
            >
              {{ t.marketplace.pagination.next }}
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </MarketplaceShell>
</template>

<script setup>
import axios from 'axios';
import { computed, onMounted, reactive, ref } from 'vue';
import AssetCard from '../../components/buyer/AssetCard.vue';
import AssetFilters from '../../components/buyer/AssetFilters.vue';
import BuyerRecommendationsPreview from '../../components/buyer/BuyerRecommendationsPreview.vue';
import MarketplaceShell from '../../components/layout/MarketplaceShell.vue';
import { useI18n } from '../../i18n/locale';
import { displayAmountToCents } from '../../utils/money';
import { withMinimumDelay } from '../../utils/withMinimumDelay';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const assets = ref([]);
const filterErrors = reactive({});
const filterOptions = ref({
  total_assets: 0,
  categories: [],
  countries: [],
  statuses: [],
  currencies: [],
});
const pagination = reactive({
  current_page: 1,
  last_page: 1,
  per_page: 12,
  total: 0,
});

const filters = reactive({
  search: '',
  country_code: '',
  category_id: '',
  asset_status_id: '',
  currency_id: '',
  min_price_display: '',
  max_price_display: '',
});

let searchTimer = null;

const hasActiveFilters = computed(() => {
  if (filters.search.trim()) {
    return true;
  }

  if (filters.country_code || filters.category_id || filters.asset_status_id || filters.currency_id) {
    return true;
  }

  return displayAmountToCents(filters.min_price_display) !== null
    || displayAmountToCents(filters.max_price_display) !== null;
});

function normalizeAssets(payload) {
  if (Array.isArray(payload)) {
    return payload;
  }

  if (Array.isArray(payload?.data)) {
    return payload.data;
  }

  return [];
}

function buildQueryParams(page = pagination.current_page) {
  const params = { page, per_page: pagination.per_page };

  if (filters.search.trim()) {
    params.search = filters.search.trim();
  }

  if (filters.country_code) {
    params.country_code = filters.country_code;
  }

  if (filters.category_id) {
    params.category_id = Number(filters.category_id);
  }

  if (filters.asset_status_id) {
    params.asset_status_id = Number(filters.asset_status_id);
  }

  if (filters.currency_id) {
    params.currency_id = Number(filters.currency_id);
  }

  const minPriceCents = displayAmountToCents(filters.min_price_display);
  const maxPriceCents = displayAmountToCents(filters.max_price_display);

  if (minPriceCents !== null) {
    params.min_price_cents = minPriceCents;
  }

  if (maxPriceCents !== null) {
    params.max_price_cents = maxPriceCents;
  }

  return params;
}

function clearFilterErrors() {
  Object.keys(filterErrors).forEach((key) => delete filterErrors[key]);
}

async function fetchAssets(page = 1) {
  loading.value = true;
  loadFailed.value = false;
  clearFilterErrors();

  try {
    await withMinimumDelay(async () => {
      const { data } = await axios.get('/buyer/assets', {
        params: buildQueryParams(page),
      });

      assets.value = normalizeAssets(data.assets);
      pagination.current_page = data.pagination?.current_page ?? 1;
      pagination.last_page = data.pagination?.last_page ?? 1;
      pagination.per_page = data.pagination?.per_page ?? 12;
      pagination.total = data.pagination?.total ?? 0;
      filterOptions.value = data.filter_options ?? filterOptions.value;
    });
  } catch (error) {
    if (error.response?.status === 422) {
      Object.entries(error.response.data.errors ?? {}).forEach(([key, messages]) => {
        filterErrors[key] = Array.isArray(messages) ? messages[0] : messages;
      });
    } else {
      loadFailed.value = true;
    }
  } finally {
    loading.value = false;
  }
}

function updateFilter(field, value) {
  filters[field] = value;

  if (field === 'search') {
    if (searchTimer) {
      clearTimeout(searchTimer);
    }

    searchTimer = setTimeout(() => {
      pagination.current_page = 1;
      fetchAssets(1);
    }, 350);

    return;
  }

  pagination.current_page = 1;
  fetchAssets(1);
}

function resetFilters() {
  filters.search = '';
  filters.country_code = '';
  filters.category_id = '';
  filters.asset_status_id = '';
  filters.currency_id = '';
  filters.min_price_display = '';
  filters.max_price_display = '';
  pagination.current_page = 1;
  fetchAssets(1);
}

function submitSearch() {
  if (searchTimer) {
    clearTimeout(searchTimer);
    searchTimer = null;
  }

  pagination.current_page = 1;
  fetchAssets(1);
}

function goToPage(page) {
  window.scrollTo({ top: 0, behavior: 'smooth' });
  pagination.current_page = page;
  fetchAssets(page);
}

function onAssetPurchased(slug) {
  assets.value = assets.value.filter((asset) => asset.slug !== slug);
  pagination.total = Math.max(0, pagination.total - 1);
}

function onRecommendationPurchased(slug) {
  assets.value = assets.value.filter((asset) => asset.slug !== slug);
  pagination.total = Math.max(0, pagination.total - 1);
}

onMounted(() => {
  const initialSearch = new URLSearchParams(window.location.search).get('search');

  if (initialSearch) {
    filters.search = initialSearch;
  }

  fetchAssets(1);
});
</script>
