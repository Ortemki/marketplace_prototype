<template>
  <article class="overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_8px_30px_rgba(15,40,90,0.06)]">
    <div class="flex flex-col xl:flex-row">
      <div class="flex shrink-0 flex-col items-center justify-center border-b border-line bg-[#fafbfd] px-6 py-8 xl:w-[150px] xl:border-b-0 xl:border-r">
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
              <span
                class="rounded-full px-2.5 py-1 text-[11px] font-semibold"
                :class="asset.is_visible ? 'bg-sky-50 text-sky-700' : 'bg-red-50 text-red-700'"
              >
                {{ asset.is_visible ? t.manager.assets.visible : t.manager.assets.hidden }}
              </span>
            </div>
            <h3 class="mt-2 line-clamp-2 text-base font-bold leading-snug text-navy" :title="asset.title">
              {{ asset.title }}
            </h3>
            <p class="mt-1 text-sm text-slate-500">
              {{ t.manager.assets.seller }}: {{ asset.seller.company_name || asset.seller.name }}
            </p>
          </div>

          <div class="text-right">
            <div class="text-[11px] font-medium uppercase tracking-wide text-slate-500">
              {{ t.marketplace.asking_price }}
            </div>
            <div class="mt-1 text-lg font-bold text-navy">{{ compactPrice }}</div>
          </div>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
          <div class="listing-meta-box">
            <div class="listing-meta-box__label">{{ t.marketplace.country }}</div>
            <div class="listing-meta-box__value">{{ asset.country_label ?? asset.country_code }}</div>
          </div>
          <div class="listing-meta-box">
            <div class="listing-meta-box__label">{{ t.marketplace.license_type }}</div>
            <div class="listing-meta-box__value">{{ asset.license_type.name }}</div>
          </div>
          <div class="listing-meta-box">
            <div class="listing-meta-box__label">{{ t.marketplace.status }}</div>
            <div class="listing-meta-box__value">{{ asset.status.name }}</div>
          </div>
          <div class="listing-meta-box">
            <div class="listing-meta-box__label">{{ t.marketplace.views }}</div>
            <div class="listing-meta-box__value">{{ asset.views }}</div>
          </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
          <button
            type="button"
            class="rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
            :class="asset.is_visible ? 'bg-red-600' : 'bg-emerald-600'"
            :disabled="updating"
            @click="$emit('toggle-visibility', asset)"
          >
            {{ updating ? t.manager.assets.blocking : (asset.is_visible ? t.manager.assets.block : t.manager.assets.unblock) }}
          </button>
          <p v-if="message" class="text-sm text-emerald-600">{{ message }}</p>
        </div>
      </div>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from '../../i18n/locale';
import { countryFlag, formatListingDate } from '../../utils/assetDisplay';
import { formatCompactPriceFromCents } from '../../utils/money';

const props = defineProps({
  asset: {
    type: Object,
    required: true,
  },
  updating: {
    type: Boolean,
    default: false,
  },
  message: {
    type: String,
    default: '',
  },
});

defineEmits(['toggle-visibility']);

const { t } = useI18n();

const compactPrice = computed(() =>
  formatCompactPriceFromCents(
    props.asset.asking_price_cents,
    props.asset.currency.symbol,
  ),
);

const listingDate = computed(() => formatListingDate(props.asset.created_at));
</script>
