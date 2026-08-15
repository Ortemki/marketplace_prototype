<template>
  <div class="min-h-screen bg-slate-50 font-sans text-navy">
    <MarketplaceHeader :role="role" />

    <main class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
      <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-brand">
          {{ roleLabel }}
        </p>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight">
          {{ t.marketplace.workspace }}
        </h1>
        <p class="mt-4 text-base leading-7 text-muted">
          {{ nextStepCopy }}
        </p>
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import MarketplaceHeader from '../../components/layout/MarketplaceHeader.vue';
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  role: {
    type: String,
    required: true,
  },
});

const { t } = useI18n();
const roleLabel = computed(() => t.value.roles[props.role]?.label ?? props.role);
const nextStepCopy = computed(() => t.value.marketplace[`${props.role}_next`] ?? '');
</script>
