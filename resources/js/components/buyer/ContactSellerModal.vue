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
            <h2 class="text-lg font-bold text-navy">{{ t.marketplace.contact.title }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ assetTitle }}</p>
          </div>
          <button
            type="button"
            class="rounded-full px-2 py-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
            :aria-label="t.marketplace.contact.cancel"
            @click="close"
          >
            ✕
          </button>
        </div>

        <div class="mb-4 rounded-2xl border border-line bg-[#fafbfd] p-4 text-sm">
          <div class="flex items-center justify-between gap-3">
            <span class="text-slate-500">{{ t.marketplace.contact.seller }}</span>
            <span class="font-semibold text-navy">{{ sellerLabel }}</span>
          </div>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
          <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="contact-message">
              {{ t.marketplace.contact.message }}
            </label>
            <textarea
              id="contact-message"
              v-model.trim="content"
              rows="5"
              class="w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
              :placeholder="t.marketplace.contact.placeholder"
              :disabled="sending || !!successMessage"
            />
            <p class="mt-2 text-xs text-slate-500">{{ t.marketplace.contact.hint }}</p>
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
              {{ t.marketplace.contact.cancel }}
            </button>
            <button
              type="submit"
              class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="sending || !!successMessage || content.length < 10"
            >
              {{ sending ? t.marketplace.contact.sending : t.marketplace.contact.send }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import axios from 'axios';
import { computed, ref, watch } from 'vue';
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  assetSlug: {
    type: String,
    required: true,
  },
  assetTitle: {
    type: String,
    required: true,
  },
  sellerCompanyName: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['close', 'sent']);

const { t } = useI18n();

const content = ref('');
const sending = ref(false);
const fieldError = ref('');
const generalError = ref('');
const successMessage = ref('');

const sellerLabel = computed(() => props.sellerCompanyName || '—');

function close() {
  emit('close');
}

function resetForm() {
  content.value = '';
  sending.value = false;
  fieldError.value = '';
  generalError.value = '';
  successMessage.value = '';
}

async function submit() {
  if (content.value.length < 10) {
    return;
  }

  sending.value = true;
  fieldError.value = '';
  generalError.value = '';

  try {
    await axios.post('/buyer/messages', {
      asset_slug: props.assetSlug,
      content: content.value,
    });

    successMessage.value = t.value.marketplace.contact.success;
    emit('sent');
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
