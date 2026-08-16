<template>
  <MarketplaceShell active-nav="home">
    <section class="rounded-3xl border border-line bg-white p-6 shadow-sm">
      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-12 text-center text-sm text-muted profile-loading-pulse">
          {{ t.buyer.recommendations.loading }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.buyer.recommendations.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="fetchRecommendations"
          >
            {{ t.buyer.actions.retry }}
          </button>
        </div>

        <div v-else-if="!configured" key="not-configured" class="rounded-2xl border border-dashed border-line bg-[#fafbfd] px-6 py-14 text-center">
          <p class="text-base font-semibold text-navy">{{ t.buyer.recommendations.not_configured_title }}</p>
          <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-600">
            {{ t.buyer.recommendations.not_configured_body }}
          </p>
          <a
            href="/buyer/profile"
            class="mt-6 inline-flex rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
          >
            {{ t.buyer.recommendations.complete_profile }}
          </a>
        </div>

        <div v-else key="results">
          <div class="mb-6">
            <h1 class="text-2xl font-bold text-navy">{{ t.buyer.recommendations.title }}</h1>
            <p class="mt-2 text-sm text-slate-600">{{ t.buyer.recommendations.subtitle }}</p>
            <div class="mt-3 flex flex-wrap gap-2">
              <span
                v-for="category in categories"
                :key="category.id"
                class="rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold text-brand"
              >
                {{ category.name }}
              </span>
            </div>
          </div>

          <TransitionGroup v-if="assets.length" name="asset-list" tag="div" class="asset-list space-y-5">
            <AssetCard
              v-for="asset in assets"
              :key="asset.slug"
              :asset="asset"
              from-source="recommendations"
              @purchased="onAssetPurchased"
            />
          </TransitionGroup>

          <div
            v-else
            class="rounded-[22px] border border-dashed border-line bg-[#fafbfd] px-6 py-16 text-center text-sm text-slate-500"
          >
            {{ t.buyer.recommendations.no_results }}
          </div>

          <div v-if="pagination.last_page > 1" class="mt-5 flex flex-wrap items-center justify-center gap-3 pb-2">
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
    </section>
  </MarketplaceShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import AssetCard from '../../components/buyer/AssetCard.vue';
import MarketplaceShell from '../../components/layout/MarketplaceShell.vue';
import { useI18n } from '../../i18n/locale';
import { withMinimumDelay } from '../../utils/withMinimumDelay';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const configured = ref(false);
const categories = ref([]);
const assets = ref([]);
const pagination = reactive({
  current_page: 1,
  last_page: 1,
  per_page: 12,
  total: 0,
});

async function fetchRecommendations(page = 1) {
  loading.value = true;
  loadFailed.value = false;

  try {
    await withMinimumDelay(async () => {
      const { data } = await axios.get('/buyer/recommendations', {
        params: { page, per_page: pagination.per_page },
      });

      configured.value = data.configured === true;
      categories.value = data.categories ?? [];
      assets.value = data.assets ?? [];
      pagination.current_page = data.pagination?.current_page ?? 1;
      pagination.last_page = data.pagination?.last_page ?? 1;
      pagination.per_page = data.pagination?.per_page ?? 12;
      pagination.total = data.pagination?.total ?? 0;
    });
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

function goToPage(page) {
  pagination.current_page = page;
  fetchRecommendations(page);
}

function onAssetPurchased(slug) {
  assets.value = assets.value.filter((asset) => asset.slug !== slug);
  pagination.total = Math.max(0, pagination.total - 1);
}

onMounted(() => {
  fetchRecommendations(1);
});
</script>
