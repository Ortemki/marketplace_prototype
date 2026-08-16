<template>
  <MarketplaceShell active-nav="home">
    <div class="space-y-5">
      <a :href="backHref" class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
        ← {{ t.marketplace.back_to_listings }}
      </a>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.marketplace.loading_asset }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.marketplace.asset_not_found }}</p>
          <a
            :href="backHref"
            class="mt-4 inline-block rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
          >
            {{ t.marketplace.back_to_listings }}
          </a>
        </div>

        <article
          v-else-if="asset"
          key="asset"
          class="listing-card overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_8px_30px_rgba(15,40,90,0.06)]"
        >
        <div class="flex flex-col xl:flex-row">
          <div class="listing-card__flag flex shrink-0 flex-col items-center justify-center border-b border-line bg-[#fafbfd] px-6 py-8 xl:w-[150px] xl:border-b-0 xl:border-r">
            <div class="text-5xl leading-none">{{ countryFlag(asset.country_code) }}</div>
            <p class="mt-4 text-xs font-medium text-slate-500">
              {{ t.marketplace.date_label }}: {{ listingDate }}
            </p>
          </div>

          <div class="min-w-0 flex-1 p-5 xl:p-8">
            <div class="flex flex-wrap items-center gap-2">
              <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                {{ asset.category.name }}
              </span>
              <span
                v-if="asset.is_validated"
                class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"
              >
                ✓ {{ t.marketplace.validated }}
              </span>
            </div>

            <h1 class="mt-3 text-2xl font-bold text-navy">{{ asset.title }}</h1>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
              <div class="listing-meta-box">
                <div class="listing-meta-box__label">{{ t.marketplace.country }}</div>
                <div class="listing-meta-box__value">{{ asset.country_label ?? asset.country_code }}</div>
              </div>
              <div class="listing-meta-box">
                <div class="listing-meta-box__label">{{ t.marketplace.license_type }}</div>
                <div class="listing-meta-box__value">{{ licenseAbbreviation(asset.license_type.name) }}</div>
              </div>
              <div class="listing-meta-box">
                <div class="listing-meta-box__label">{{ t.marketplace.business_type }}</div>
                <div class="listing-meta-box__value">{{ asset.category.name }}</div>
              </div>
              <div class="listing-meta-box">
                <div class="listing-meta-box__label">{{ t.marketplace.status }}</div>
                <div class="listing-meta-box__value">{{ asset.status.name }}</div>
              </div>
            </div>

            <div class="mt-4 grid gap-3 lg:grid-cols-[1.2fr_1fr_1fr_1fr]">
              <div class="listing-price-box">
                <div class="listing-meta-box__label">{{ t.marketplace.asking_price }}</div>
                <div class="listing-price-box__value">{{ compactPrice }}</div>
              </div>
              <div class="listing-meta-box listing-meta-box--soft">
                <div class="listing-meta-box__label">{{ t.marketplace.employees }}</div>
                <div class="listing-meta-box__value">{{ employeesLabel }}</div>
              </div>
              <div class="listing-meta-box listing-meta-box--soft">
                <div class="listing-meta-box__label">{{ t.marketplace.year_of_issue }}</div>
                <div class="listing-meta-box__value">{{ asset.year_of_issue ?? 'N/A' }}</div>
              </div>
              <div class="listing-meta-box listing-meta-box--soft">
                <div class="listing-meta-box__label">{{ t.marketplace.regulatory }}</div>
                <div class="listing-meta-box__value">{{ asset.regulatory_body ?? 'N/A' }}</div>
              </div>
            </div>

            <div v-if="(asset.features ?? []).length" class="mt-5 flex flex-wrap gap-2">
              <span
                v-for="feature in asset.features"
                :key="feature"
                class="rounded-full border border-line bg-[#f8faff] px-3 py-1 text-[11px] font-medium text-slate-600"
              >
                {{ feature }}
              </span>
            </div>

            <p class="mt-5 text-sm leading-relaxed text-slate-600">{{ asset.description }}</p>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
              <div class="text-xs text-slate-500">
                {{ t.marketplace.views.replace(':count', asset.views) }}
                <span v-if="asset.seller?.company_name"> · {{ asset.seller.company_name }}</span>
              </div>
              <div class="flex flex-wrap gap-2">
                <button type="button" class="listing-btn listing-btn--ghost" @click="openContact = true">
                  {{ t.marketplace.contact_seller }}
                </button>
                <button type="button" class="listing-btn listing-btn--primary" @click="openPurchase = true">
                  {{ t.marketplace.buy_asset }}
                </button>
              </div>
            </div>
          </div>
        </div>
        </article>
      </Transition>
    </div>

    <ContactSellerModal
      v-if="asset"
      :open="openContact"
      :asset-slug="asset.slug"
      :asset-title="asset.title"
      :seller-company-name="asset.seller?.company_name ?? ''"
      @close="openContact = false"
    />

    <AssetPurchaseModal
      v-if="asset"
      :open="openPurchase"
      :asset-slug="asset.slug"
      @close="openPurchase = false"
      @purchased="onPurchased"
    />
  </MarketplaceShell>
</template>

<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import AssetPurchaseModal from '../../components/buyer/AssetPurchaseModal.vue';
import ContactSellerModal from '../../components/buyer/ContactSellerModal.vue';
import MarketplaceShell from '../../components/layout/MarketplaceShell.vue';
import { useI18n } from '../../i18n/locale';
import { countryFlag, formatListingDate, licenseAbbreviation } from '../../utils/assetDisplay';
import { resolveBuyerBackNavigation, readListingSourceFromSearch } from '../../utils/buyerNavigation';
import { formatCompactPriceFromCents } from '../../utils/money';
import { withMinimumDelay } from '../../utils/withMinimumDelay';

const props = defineProps({
  assetSlug: {
    type: String,
    required: true,
  },
});

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const asset = ref(null);
const openPurchase = ref(false);
const openContact = ref(false);
const backHref = resolveBuyerBackNavigation(readListingSourceFromSearch());

const compactPrice = computed(() =>
  asset.value
    ? formatCompactPriceFromCents(asset.value.asking_price_cents, asset.value.currency.symbol)
    : '',
);

const listingDate = computed(() => formatListingDate(asset.value?.created_at));

const employeesLabel = computed(() => {
  if (!asset.value) {
    return 'N/A';
  }

  const { employees_min: min, employees_max: max } = asset.value;

  if (min != null && max != null) {
    return `${min}-${max}`;
  }

  if (min != null) {
    return `${min}+`;
  }

  return 'N/A';
});

async function loadAsset() {
  loading.value = true;
  loadFailed.value = false;

  try {
    await withMinimumDelay(async () => {
      const { data } = await axios.get(`/buyer/assets/${props.assetSlug}`);
      asset.value = data;
    });
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

function onPurchased() {
  window.setTimeout(() => {
    window.location.assign('/buyer/profile');
  }, 900);
}

onMounted(loadAsset);
</script>
