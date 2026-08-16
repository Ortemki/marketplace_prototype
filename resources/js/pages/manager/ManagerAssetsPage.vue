<template>
  <ManagerShell active-nav="assets">
    <div class="space-y-5">
      <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-6">
          <h1 class="text-3xl font-bold text-navy">{{ t.manager.assets.title }}</h1>
          <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.manager.assets.subtitle }}</p>
        </div>

        <ManagerAssetFilters
          :model="filters"
          :filter-options="filterOptions"
          @update-field="updateFilter"
          @reset="resetFilters"
          @search-submit="fetchAssets"
        />
      </section>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.manager.assets.loading }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.manager.assets.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="fetchAssets"
          >
            {{ t.manager.actions.retry }}
          </button>
        </div>

        <div v-else key="results" class="space-y-5">
          <p class="text-sm text-slate-600">
            {{ t.manager.assets.results_count.replace(':count', pagination.total) }}
          </p>

          <TransitionGroup v-if="assets.length" name="asset-list" tag="div" class="space-y-5">
            <ManagerAssetCard
              v-for="asset in assets"
              :key="asset.id"
              :asset="asset"
              :updating="updatingId === asset.id"
              :message="successId === asset.id ? successMessage : ''"
              @toggle-visibility="toggleVisibility"
            />
          </TransitionGroup>

          <div
            v-else
            class="rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center text-sm text-slate-500"
          >
            {{ t.manager.assets.no_results }}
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
  </ManagerShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import ManagerShell from '../../components/layout/ManagerShell.vue';
import ManagerAssetCard from '../../components/manager/ManagerAssetCard.vue';
import ManagerAssetFilters from '../../components/manager/ManagerAssetFilters.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const assets = ref([]);
const updatingId = ref(null);
const successId = ref(null);
const successMessage = ref('');
const filterOptions = ref({ categories: [] });
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 12,
  total: 0,
});

const filters = reactive({
  search: '',
  category_id: null,
  is_visible: null,
});

function updateFilter(field, value) {
  filters[field] = value;
  fetchAssets(1);
}

function resetFilters() {
  filters.search = '';
  filters.category_id = null;
  filters.is_visible = null;
  fetchAssets(1);
}

function goToPage(page) {
  fetchAssets(page);
}

async function fetchAssets(page = pagination.value.current_page) {
  loading.value = true;
  loadFailed.value = false;
  successId.value = null;

  try {
    const params = {
      page,
      per_page: pagination.value.per_page,
    };

    if (filters.search.trim()) {
      params.search = filters.search.trim();
    }

    if (filters.category_id) {
      params.category_id = filters.category_id;
    }

    if (filters.is_visible !== null) {
      params.is_visible = filters.is_visible ? 1 : 0;
    }

    const { data } = await axios.get('/manager/assets', { params });

    assets.value = data.assets ?? [];
    pagination.value = data.pagination ?? pagination.value;
    filterOptions.value = data.filter_options ?? filterOptions.value;
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

async function toggleVisibility(asset) {
  updatingId.value = asset.id;
  successId.value = null;
  successMessage.value = '';

  const nextVisible = !asset.is_visible;

  try {
    const { data } = await axios.patch(`/manager/assets/${asset.id}/visibility`, {
      is_visible: nextVisible,
    });

    const index = assets.value.findIndex((item) => item.id === asset.id);

    if (index !== -1) {
      assets.value[index] = data;
    }

    successId.value = asset.id;
    successMessage.value = nextVisible
      ? t.value.manager.assets.unblocked_success
      : t.value.manager.assets.blocked_success;
  } catch {
    successMessage.value = t.value.common.generic_error;
    successId.value = asset.id;
  } finally {
    updatingId.value = null;
  }
}

onMounted(() => {
  fetchAssets();
});
</script>
