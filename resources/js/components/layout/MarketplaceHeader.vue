<template>
  <header class="border-b border-line bg-white">
    <div class="mx-auto flex max-w-7xl items-center gap-4 px-5 py-4 lg:px-8">
      <a href="/" class="flex items-center gap-2 text-navy">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-sm font-extrabold text-white">D</span>
        <span>
          <span class="block text-lg font-extrabold leading-none">deal</span>
          <span class="text-[10px] font-medium text-muted">M&amp;A Deals Platform</span>
        </span>
      </a>

      <span class="rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold text-brand">
        {{ roleLabel }}
      </span>

      <div class="ml-auto flex items-center gap-3">
        <LanguageSwitcher variant="light" />
        <button
          type="button"
          class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand disabled:cursor-wait disabled:opacity-60"
          :disabled="loggingOut"
          @click="logout"
        >
          {{ loggingOut ? t.marketplace.logging_out : t.marketplace.log_out }}
        </button>
      </div>
    </div>

    <p v-if="logoutError" class="mx-auto max-w-7xl px-5 pb-3 text-sm text-red-500 lg:px-8">
      {{ logoutError }}
    </p>
  </header>
</template>

<script setup>
import axios from 'axios';
import { computed, ref } from 'vue';
import { useI18n } from '../../i18n/locale';
import LanguageSwitcher from '../common/LanguageSwitcher.vue';

const props = defineProps({
  role: {
    type: String,
    required: true,
  },
});

const { t } = useI18n();
const loggingOut = ref(false);
const logoutError = ref('');
const roleLabel = computed(() => t.value.roles[props.role]?.label ?? props.role);

async function logout() {
  loggingOut.value = true;
  logoutError.value = '';

  try {
    await axios.post('/api/auth/logout');
    window.location.assign('/login');
  } catch (error) {
    logoutError.value = error.response?.data?.message || t.value.common.generic_error;
    loggingOut.value = false;
  }
}
</script>
