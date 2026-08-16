<template>
  <section v-if="visible" class="rounded-3xl border border-line bg-white p-6 shadow-sm">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
      <div>
        <h2 class="text-xl font-bold text-navy">{{ t.buyer.recommendations.preview_title }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ t.buyer.recommendations.preview_subtitle }}</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <span
          v-for="category in categories"
          :key="category.id"
          class="rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold text-brand"
        >
          {{ category.name }}
        </span>
      </div>
    </div>

    <Transition name="content-panel" mode="out-in">
      <div v-if="loading" key="loading" class="py-8 text-center text-sm text-muted profile-loading-pulse">
        {{ t.buyer.recommendations.loading }}
      </div>

      <div v-else key="content" class="space-y-4">
        <TransitionGroup v-if="assets.length" name="asset-list" tag="div" class="asset-list space-y-5">
          <AssetCard
            v-for="asset in assets"
            :key="asset.slug"
            :asset="asset"
            from-source="recommendations"
            @purchased="onAssetPurchased"
          />
        </TransitionGroup>

        <a
          v-if="showMoreLink"
          href="/buyer/recommendations"
          class="inline-flex text-sm font-semibold text-brand transition hover:underline"
        >
          {{ t.buyer.recommendations.show_more }}
        </a>
      </div>
    </Transition>
  </section>
</template>

<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import AssetCard from './AssetCard.vue';
import { useI18n } from '../../i18n/locale';
import { withMinimumDelay } from '../../utils/withMinimumDelay';

const emit = defineEmits(['purchased', 'visibility-change']);

const { t } = useI18n();

const loading = ref(true);
const configured = ref(false);
const categories = ref([]);
const assets = ref([]);
const totalMatches = ref(0);

const visible = computed(() => configured.value);
const showMoreLink = computed(() => totalMatches.value > 2);

async function loadPreview() {
  loading.value = true;

  try {
    await withMinimumDelay(async () => {
      const { data } = await axios.get('/buyer/recommendations', {
        params: { limit: 2 },
      });

      configured.value = data.configured === true;
      categories.value = data.categories ?? [];
      assets.value = data.assets ?? [];
      totalMatches.value = data.pagination?.total ?? assets.value.length;
      emit('visibility-change', configured.value);
    });
  } catch {
    configured.value = false;
    emit('visibility-change', false);
  } finally {
    loading.value = false;
  }
}

function onAssetPurchased(slug) {
  assets.value = assets.value.filter((asset) => asset.slug !== slug);
  totalMatches.value = Math.max(0, totalMatches.value - 1);
  emit('purchased', slug);
}

onMounted(() => {
  loadPreview();
});
</script>
