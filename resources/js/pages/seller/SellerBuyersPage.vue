<template>
  <SellerShell active-nav="buyers">
    <div class="space-y-5">
      <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-6">
          <h1 class="text-3xl font-bold text-navy">{{ t.seller.buyers.title }}</h1>
          <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.seller.buyers.subtitle }}</p>
        </div>

        <SellerBuyerFilters
          :model="filters"
          :filter-options="filterOptions"
          @update-field="updateFilter"
          @reset="resetFilters"
          @search-submit="fetchBuyers"
        />
      </section>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.seller.buyers.loading }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.seller.buyers.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="fetchBuyers"
          >
            {{ t.seller.actions.retry }}
          </button>
        </div>

        <div v-else key="results" class="space-y-5">
          <p class="text-sm text-slate-600">
            {{ t.seller.buyers.results_count.replace(':count', pagination.total) }}
          </p>

          <TransitionGroup v-if="buyers.length" name="asset-list" tag="div" class="space-y-4">
            <SellerBuyerCard
              v-for="buyer in buyers"
              :key="buyer.id"
              :buyer="buyer"
              @contact="openContact"
            />
          </TransitionGroup>

          <div
            v-else
            class="rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center text-sm text-slate-500"
          >
            {{ t.seller.buyers.no_results }}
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

    <ContactBuyerModal
      :open="contactOpen"
      :buyer-id="selectedBuyer?.id ?? null"
      :buyer-name="selectedBuyer?.name ?? ''"
      :seller-assets="sellerAssets"
      @close="closeContact"
      @sent="onMessageSent"
    />
  </SellerShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import SellerShell from '../../components/layout/SellerShell.vue';
import ContactBuyerModal from '../../components/seller/ContactBuyerModal.vue';
import SellerBuyerCard from '../../components/seller/SellerBuyerCard.vue';
import SellerBuyerFilters from '../../components/seller/SellerBuyerFilters.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const buyers = ref([]);
const sellerAssets = ref([]);
const contactOpen = ref(false);
const selectedBuyer = ref(null);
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
});

function updateFilter(field, value) {
  filters[field] = value;
  fetchBuyers(1);
}

function resetFilters() {
  filters.search = '';
  filters.category_id = null;
  fetchBuyers(1);
}

function openContact(buyer) {
  selectedBuyer.value = buyer;
  contactOpen.value = true;
}

function closeContact() {
  contactOpen.value = false;
  selectedBuyer.value = null;
}

function onMessageSent() {
  closeContact();
}

function goToPage(page) {
  fetchBuyers(page);
}

async function loadSellerAssets() {
  try {
    const { data } = await axios.get('/seller/assets', { params: { per_page: 50 } });
    sellerAssets.value = data.assets ?? [];
  } catch {
    sellerAssets.value = [];
  }
}

async function fetchBuyers(page = pagination.value.current_page) {
  loading.value = true;
  loadFailed.value = false;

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

    const { data } = await axios.get('/seller/buyers', { params });

    buyers.value = data.buyers ?? [];
    pagination.value = data.pagination ?? pagination.value;
    filterOptions.value = data.filter_options ?? filterOptions.value;
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

onMounted(async () => {
  await Promise.all([fetchBuyers(), loadSellerAssets()]);
});
</script>
