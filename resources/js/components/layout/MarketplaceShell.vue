<template>
  <div class="min-h-screen bg-[#f4f6fb] pb-28">
    <header class="border-b border-line bg-white">
      <div class="mx-auto flex max-w-[1180px] flex-wrap items-center justify-between gap-4 px-4 py-4">
        <a href="/buyer" class="shrink-0">
          <div class="text-xl font-extrabold tracking-tight text-navy">n5deal</div>
          <div class="text-[11px] font-medium text-muted">M&amp;A Deals Platform</div>
        </a>

        <div class="flex flex-wrap items-center gap-3">
          <div
            v-if="userLabel"
            class="rounded-full bg-brand/10 px-3 py-1.5 text-xs font-semibold text-brand"
          >
            {{ userLabel }}
          </div>

          <nav class="flex items-center gap-4 text-sm font-medium">
            <a
              href="/buyer"
              class="transition-colors"
              :class="activeNav === 'home' ? 'text-brand' : 'text-slate-600 hover:text-brand'"
            >
              {{ t.buyer.nav.home }}
            </a>
            <a
              href="/buyer/profile"
              class="transition-colors"
              :class="activeNav === 'profile' ? 'text-brand' : 'text-slate-600 hover:text-brand'"
            >
              {{ t.buyer.nav.profile }}
            </a>
          </nav>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-[1180px] px-4 py-6">
      <slot />
    </main>

    <div v-if="variant === 'listings'" class="floating-toolbar pointer-events-none fixed inset-x-0 bottom-5 z-30 flex justify-center px-4">
      <form
        class="pointer-events-auto flex w-full max-w-[720px] items-center gap-3 rounded-full border border-line bg-white/95 px-4 py-2.5 shadow-[0_16px_40px_rgba(15,40,90,0.12)] backdrop-blur"
        @submit.prevent="submitSearch"
      >
        <a href="/buyer" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600">⌂</a>
        <input
          :value="search"
          type="search"
          class="min-w-0 flex-1 bg-transparent px-1 text-sm text-slate-700 outline-none placeholder:text-slate-400"
          :placeholder="t.marketplace.filters.search_placeholder"
          @input="$emit('update:search', $event.target.value)"
        />
        <button
          type="submit"
          class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand text-white transition hover:opacity-90"
          :aria-label="t.marketplace.filters.search"
        >
          ⌕
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from '../../i18n/locale';

defineProps({
  activeNav: {
    type: String,
    default: 'home',
  },
  variant: {
    type: String,
    default: 'app',
  },
  search: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['update:search', 'search-submit']);

const { t } = useI18n();
const marketplaceUser = window.__MARKETPLACE__?.user ?? null;

const userLabel = computed(() => {
  if (!marketplaceUser) {
    return '';
  }

  const roleLabel = t.value.roles[marketplaceUser.role_slug]?.label ?? marketplaceUser.role_slug;

  return t.value.marketplace.signed_in_as
    .replace(':name', marketplaceUser.name)
    .replace(':role', roleLabel);
});

function submitSearch() {
  emit('search-submit');
}
</script>
