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
            <h2 class="text-lg font-bold text-navy">{{ t.seller.contact.title }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ buyerName }}</p>
          </div>
          <button
            type="button"
            class="rounded-full px-2 py-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
            :aria-label="t.seller.contact.cancel"
            @click="close"
          >
            ✕
          </button>
        </div>

        <div class="mb-4 rounded-2xl border border-line bg-[#fafbfd] p-4 text-sm">
          <div class="flex items-center justify-between gap-3">
            <span class="text-slate-500">{{ t.seller.contact.buyer }}</span>
            <span class="font-semibold text-navy">{{ buyerName }}</span>
          </div>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div v-if="sellerAssets.length">
            <label class="mb-2 block text-sm font-medium text-slate-700" for="contact-asset">
              {{ t.seller.contact.asset }}
            </label>
            <select
              id="contact-asset"
              v-model="assetId"
              class="w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand"
              :disabled="sending || !!successMessage"
            >
              <option :value="null">{{ t.seller.contact.asset_none }}</option>
              <option v-for="asset in sellerAssets" :key="asset.id" :value="asset.id">
                {{ asset.title }}
              </option>
            </select>
            <p class="mt-2 text-xs text-slate-500">{{ t.seller.contact.asset_hint }}</p>
          </div>

          <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="contact-message">
              {{ t.seller.contact.message }}
            </label>
            <textarea
              id="contact-message"
              v-model.trim="content"
              rows="5"
              class="w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
              :placeholder="t.seller.contact.placeholder"
              :disabled="sending || !!successMessage"
            />
            <p class="mt-2 text-xs text-slate-500">{{ t.seller.contact.hint }}</p>
            <p v-if="fieldError" class="mt-2 text-xs text-red-600">{{ fieldError }}</p>
          </div>

          <p v-if="generalError" class="text-sm text-red-600">{{ generalError }}</p>
          <p v-if="successMessage" class="text-sm text-emerald-600">{{ successMessage }}</p>

          <div class="flex flex-wrap justify-end gap-3 pt-2">
            <button
              type="button"
              class="rounded-full border border-line px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
              @click="close"
            >
              {{ t.seller.contact.cancel }}
            </button>
            <button
              type="submit"
              class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="sending || !!successMessage || content.length < 10"
            >
              {{ sending ? t.seller.contact.sending : t.seller.contact.send }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import axios from 'axios';
import { ref, watch } from 'vue';
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  buyerId: {
    type: Number,
    default: null,
  },
  buyerName: {
    type: String,
    default: '',
  },
  sellerAssets: {
    type: Array,
    default: () => [],
  },
});

const emit = defineEmits(['close', 'sent']);

const { t } = useI18n();

const content = ref('');
const assetId = ref(null);
const sending = ref(false);
const fieldError = ref('');
const generalError = ref('');
const successMessage = ref('');

function close() {
  emit('close');
}

function resetForm() {
  content.value = '';
  assetId.value = null;
  sending.value = false;
  fieldError.value = '';
  generalError.value = '';
  successMessage.value = '';
}

async function submit() {
  if (content.value.length < 10 || props.buyerId === null) {
    return;
  }

  sending.value = true;
  fieldError.value = '';
  generalError.value = '';

  try {
    await axios.post('/seller/messages', {
      buyer_id: props.buyerId,
      content: content.value,
      asset_id: assetId.value,
    });

    successMessage.value = t.value.seller.contact.success;
    emit('sent');

    window.setTimeout(() => {
      close();
    }, 700);
  } catch (error) {
    if (error.response?.status === 422) {
      const errors = error.response.data.errors ?? {};
      fieldError.value = errors.content?.[0] ?? error.response.data.message ?? t.value.common.generic_error;
    } else {
      generalError.value = error.response?.data?.message ?? t.value.common.generic_error;
    }
  } finally {
    sending.value = false;
  }
}

watch(
  () => props.open,
  (isOpen) => {
    if (!isOpen) {
      resetForm();
    }
  },
);
</script>
