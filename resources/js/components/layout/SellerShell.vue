<template>
  <div class="min-h-screen bg-[#f4f6fb] pb-6">
    <header class="border-b border-line bg-white">
      <div class="mx-auto flex max-w-[1180px] flex-wrap items-center justify-between gap-4 px-4 py-4">
        <div class="flex min-w-0 flex-wrap items-center gap-4">
          <a href="/seller" class="shrink-0">
            <div class="text-xl font-extrabold tracking-tight text-navy">n5deal</div>
            <div class="text-[11px] font-medium text-muted">M&amp;A Deals Platform</div>
          </a>

          <div
            v-if="userLabel"
            class="rounded-full bg-brand/10 px-3 py-1.5 text-xs font-semibold text-brand"
          >
            {{ userLabel }}
          </div>

          <LanguageSwitcher variant="light" />
        </div>

        <div class="flex flex-wrap items-center gap-4">
          <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">
            <a
              href="/seller"
              class="transition-colors"
              :class="activeNav === 'home' ? 'text-brand' : 'text-slate-600 hover:text-brand'"
            >
              {{ t.seller.nav.home }}
            </a>
            <a
              href="/seller/buyers"
              class="transition-colors"
              :class="activeNav === 'buyers' ? 'text-brand' : 'text-slate-600 hover:text-brand'"
            >
              {{ t.seller.nav.buyers }}
            </a>
            <a
              href="/seller/messages"
              class="transition-colors"
              :class="activeNav === 'messages' ? 'text-brand' : 'text-slate-600 hover:text-brand'"
            >
              {{ t.seller.nav.messages }}
            </a>
          </nav>

          <button
            type="button"
            class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-navy transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="loggingOut"
            @click="logout"
          >
            {{ loggingOut ? t.marketplace.logging_out : t.marketplace.log_out }}
          </button>
        </div>
      </div>

      <p v-if="logoutError" class="mx-auto max-w-[1180px] px-4 pb-3 text-sm text-red-500">
        {{ logoutError }}
      </p>
    </header>

    <main class="mx-auto max-w-[1180px] px-4 py-6">
      <slot />
    </main>
  </div>
</template>

<script setup>
import axios from 'axios';
import { computed, ref } from 'vue';
import LanguageSwitcher from '../common/LanguageSwitcher.vue';
import { useI18n } from '../../i18n/locale';

defineProps({
  activeNav: {
    type: String,
    default: 'home',
  },
});

const { t } = useI18n();
const marketplaceUser = window.__MARKETPLACE__?.user ?? null;
const loggingOut = ref(false);
const logoutError = ref('');

const userLabel = computed(() => {
  if (!marketplaceUser) {
    return '';
  }

  const roleLabel = t.value.roles[marketplaceUser.role_slug]?.label ?? marketplaceUser.role_slug;

  return t.value.marketplace.signed_in_as
    .replace(':name', marketplaceUser.name)
    .replace(':role', roleLabel);
});

async function logout() {
  loggingOut.value = true;
  logoutError.value = '';

  try {
    await axios.post('/auth/logout');
    window.location.assign('/login');
  } catch (error) {
    logoutError.value = error.response?.data?.message || t.value.common.generic_error;
    loggingOut.value = false;
  }
}
</script>
