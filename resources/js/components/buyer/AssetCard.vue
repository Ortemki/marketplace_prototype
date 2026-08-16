<template>
  <article class="listing-card overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_8px_30px_rgba(15,40,90,0.06)] transition hover:shadow-[0_14px_40px_rgba(15,40,90,0.1)]">
    <div class="flex flex-col xl:flex-row">
      <div class="listing-card__flag flex shrink-0 flex-col items-center justify-center border-b border-line bg-[#fafbfd] px-6 py-8 xl:w-[150px] xl:border-b-0 xl:border-r">
        <div class="text-5xl leading-none">{{ countryFlag(asset.country_code) }}</div>
        <p class="mt-4 text-xs font-medium text-slate-500">
          {{ t.marketplace.date_label }}: {{ listingDate }}
        </p>
      </div>

      <div class="min-w-0 flex-1 p-5 xl:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div class="min-w-0 flex-1">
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
            <h3 class="mt-2 line-clamp-2 text-base font-bold leading-snug text-navy" :title="asset.title">
              {{ asset.title }}
            </h3>
          </div>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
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
            <div class="listing-meta-box__value" :class="{ 'text-emerald-600': asset.status.name === 'Active' }">
              {{ asset.status.name }}
            </div>
          </div>
        </div>

        <div class="mt-4 grid gap-3 lg:grid-cols-[1.2fr_1fr_1fr_1fr]">
          <div class="listing-price-box">
            <div class="listing-meta-box__label">{{ t.marketplace.asking_price }}</div>
            <div class="listing-price-box__value">{{ compactPrice }}</div>
          </div>
          <div class="listing-meta-box listing-meta-box--soft">
            <div class="listing-meta-box__label">{{ t.marketplace.asset_type }}</div>
            <div class="listing-meta-box__value">{{ asset.status.name }}</div>
          </div>
          <div class="listing-meta-box listing-meta-box--soft">
            <div class="listing-meta-box__label">{{ t.marketplace.employees }}</div>
            <div class="listing-meta-box__value">{{ employeesLabel }}</div>
          </div>
          <div class="listing-meta-box listing-meta-box--soft">
            <div class="listing-meta-box__label">{{ t.marketplace.year_of_issue }}</div>
            <div class="listing-meta-box__value">{{ asset.year_of_issue ?? 'N/A' }}</div>
          </div>
        </div>

        <div class="mt-3">
          <div class="listing-meta-box listing-meta-box--soft inline-block min-w-[180px]">
            <div class="listing-meta-box__label">{{ t.marketplace.regulatory }}</div>
            <div class="listing-meta-box__value">{{ asset.regulatory_body ?? 'N/A' }}</div>
          </div>
        </div>

        <div v-if="(asset.features ?? []).length" class="mt-4 flex flex-wrap gap-2">
          <span
            v-for="feature in visibleFeatures"
            :key="feature"
            class="rounded-full border border-line bg-[#f8faff] px-3 py-1 text-[11px] font-medium text-slate-600"
          >
            {{ feature }}
          </span>
          <span
            v-if="(asset.features ?? []).length > visibleFeatures.length"
            class="rounded-full border border-line px-3 py-1 text-[11px] font-medium text-slate-500"
          >
            +{{ (asset.features ?? []).length - visibleFeatures.length }}
          </span>
        </div>

        <p class="mt-4 line-clamp-2 text-sm leading-relaxed text-slate-600">
          {{ asset.description }}
        </p>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
          <div class="flex flex-wrap gap-4 text-xs text-slate-500">
            <span>{{ employeesFooterLabel }}</span>
            <span>{{ t.marketplace.views.replace(':count', asset.views) }}</span>
          </div>
          <div class="flex flex-wrap gap-2">
            <a :href="assetUrl" class="listing-btn listing-btn--ghost">
              {{ t.marketplace.view_asset }}
            </a>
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

  <ContactSellerModal
    :open="openContact"
    :asset-slug="asset.slug"
    :asset-title="asset.title"
    :seller-company-name="asset.seller?.company_name ?? ''"
    @close="openContact = false"
  />

  <AssetPurchaseModal
    :open="openPurchase"
    :asset-slug="asset.slug"
    @close="openPurchase = false"
    @purchased="onPurchased"
  />
</template>

<script setup>
import { computed, ref } from 'vue';
import AssetPurchaseModal from './AssetPurchaseModal.vue';
import ContactSellerModal from './ContactSellerModal.vue';
import { useI18n } from '../../i18n/locale';
import { countryFlag, formatListingDate, licenseAbbreviation } from '../../utils/assetDisplay';
import { buyerAssetUrl } from '../../utils/buyerNavigation';
import { formatCompactPriceFromCents } from '../../utils/money';

const props = defineProps({
  asset: {
    type: Object,
    required: true,
  },
  fromSource: {
    type: String,
    default: 'marketplace',
  },
});

const emit = defineEmits(['purchased']);

const { t } = useI18n();

const openPurchase = ref(false);
const openContact = ref(false);

const assetUrl = computed(() => buyerAssetUrl(props.asset.slug, props.fromSource));

function onPurchased() {
  emit('purchased', props.asset.slug);
}

const compactPrice = computed(() =>
  formatCompactPriceFromCents(props.asset.asking_price_cents, props.asset.currency.symbol),
);

const visibleFeatures = computed(() => (props.asset.features ?? []).slice(0, 3));

const listingDate = computed(() => formatListingDate(props.asset.created_at));

const employeesLabel = computed(() => {
  const { employees_min: min, employees_max: max } = props.asset;

  if (min != null && max != null) {
    return `${min}-${max}`;
  }

  if (min != null) {
    return `${min}+`;
  }

  return 'N/A';
});

const employeesFooterLabel = computed(() => {
  const { employees_min: min, employees_max: max } = props.asset;
  const rangeLabel = t.value.marketplace?.employees_range;
  const minLabel = t.value.marketplace?.employees_min;
  const unknownLabel = t.value.marketplace?.employees_unknown ?? 'N/A';

  if (min != null && max != null && rangeLabel) {
    return rangeLabel.replace(':min', min).replace(':max', max);
  }

  if (min != null && minLabel) {
    return minLabel.replace(':min', min);
  }

  return unknownLabel;
});
</script>
