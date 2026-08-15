<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 px-4 py-8"
      @click.self="close"
    >
      <div class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-start justify-between gap-4">
          <div>
            <h2 class="text-lg font-bold text-navy">{{ t.marketplace.purchase.title }}</h2>
            <p v-if="quote" class="mt-1 text-sm text-slate-600">{{ quote.asset_title }}</p>
          </div>
          <button
            type="button"
            class="rounded-full px-2 py-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
            :aria-label="t.marketplace.purchase.cancel"
            @click="close"
          >
            ✕
          </button>
        </div>

        <div v-if="loading" class="py-8 text-center text-sm text-muted">
          {{ t.marketplace.purchase.loading }}
        </div>

        <div v-else-if="loadFailed" class="rounded-2xl border border-red-100 bg-red-50 px-4 py-5 text-center">
          <p class="text-sm text-red-700">{{ t.marketplace.purchase.error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700"
            @click="loadQuote"
          >
            {{ t.buyer.actions.retry }}
          </button>
        </div>

        <div v-else-if="quote" class="space-y-4">
          <div class="rounded-2xl border border-line bg-[#fafbfd] p-4 text-sm">
            <div class="flex items-center justify-between gap-3">
              <span class="text-slate-500">{{ t.marketplace.purchase.price }}</span>
              <span class="font-semibold text-navy">{{ formatPrice(quote.price_cents, quote.currency.symbol) }}</span>
            </div>
            <div class="mt-3 flex items-center justify-between gap-3">
              <span class="text-slate-500">{{ t.marketplace.purchase.balance }}</span>
              <span class="font-semibold text-navy">{{ formatPrice(quote.balance_cents, quote.currency.symbol) }}</span>
            </div>
          </div>

          <p v-if="quote.already_purchased" class="text-sm text-emerald-700">
            {{ t.marketplace.purchase.already_purchased }}
          </p>
          <p v-else-if="quote.sufficient" class="text-sm text-emerald-700">
            {{ t.marketplace.purchase.sufficient }}
          </p>
          <div v-else class="space-y-2">
            <p class="text-sm text-red-700">
              {{ t.marketplace.purchase.insufficient.replace(':currency', quote.currency.code) }}
            </p>
            <p class="text-sm text-slate-600">
              {{ t.marketplace.purchase.deficit.replace(':amount', formatPrice(quote.deficit_cents, quote.currency.symbol)) }}
            </p>
            <a href="/buyer/profile" class="inline-block text-sm font-medium text-brand hover:underline">
              {{ t.marketplace.purchase.add_budget }}
            </a>
          </div>

          <p v-if="actionError" class="text-sm text-red-600">{{ actionError }}</p>
          <p v-if="successMessage" class="text-sm text-emerald-600">{{ successMessage }}</p>

          <div class="flex flex-wrap justify-end gap-3 pt-2">
            <button
              type="button"
              class="rounded-full border border-line px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
              @click="close"
            >
              {{ t.marketplace.purchase.cancel }}
            </button>
            <button
              v-if="!quote.already_purchased"
              type="button"
              class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="!quote.sufficient || purchasing || !!successMessage"
              @click="confirmPurchase"
            >
              {{ purchasing ? t.marketplace.purchase.loading : t.marketplace.purchase.confirm }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import axios from 'axios';
import { ref, watch } from 'vue';
import { useI18n } from '../../i18n/locale';
import { formatPriceFromCents } from '../../utils/money';

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  assetSlug: {
    type: String,
    required: true,
  },
});

const emit = defineEmits(['close', 'purchased']);

const { t } = useI18n();

const loading = ref(false);
const loadFailed = ref(false);
const purchasing = ref(false);
const quote = ref(null);
const actionError = ref('');
const successMessage = ref('');

function formatPrice(cents, symbol) {
  return formatPriceFromCents(cents, symbol);
}

function close() {
  emit('close');
}

async function loadQuote() {
  if (!props.assetSlug) {
    return;
  }

  loading.value = true;
  loadFailed.value = false;
  actionError.value = '';
  successMessage.value = '';
  quote.value = null;

  try {
    const { data } = await axios.get(`/buyer/assets/${props.assetSlug}/purchase-quote`);
    quote.value = data;
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

async function confirmPurchase() {
  if (!quote.value?.sufficient || quote.value?.already_purchased) {
    return;
  }

  purchasing.value = true;
  actionError.value = '';

  try {
    await axios.post(`/buyer/assets/${props.assetSlug}/purchase`);
    successMessage.value = t.value.marketplace.purchase.success;
    emit('purchased');
  } catch (error) {
    actionError.value = error.response?.data?.message ?? t.value.common.generic_error;
  } finally {
    purchasing.value = false;
  }
}

watch(
  () => [props.open, props.assetSlug],
  ([isOpen]) => {
    if (isOpen) {
      loadQuote();
    } else {
      quote.value = null;
      loadFailed.value = false;
      actionError.value = '';
      successMessage.value = '';
    }
  },
);
</script>
