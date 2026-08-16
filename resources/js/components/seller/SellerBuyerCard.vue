<template>
  <article class="rounded-[22px] border border-line bg-white p-5 shadow-[0_8px_30px_rgba(15,40,90,0.06)] transition hover:shadow-[0_14px_40px_rgba(15,40,90,0.1)]">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div class="min-w-0 flex-1">
        <h3 class="text-lg font-bold text-navy">{{ buyer.name }}</h3>

        <div class="mt-3">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            {{ t.seller.buyers.interests }}
          </p>
          <div v-if="buyer.categories?.length" class="mt-2 flex flex-wrap gap-2">
            <span
              v-for="category in buyer.categories"
              :key="category.id"
              class="rounded-full border border-line bg-[#f8faff] px-3 py-1.5 text-xs font-medium text-slate-600"
            >
              {{ category.name }}
            </span>
          </div>
          <p v-else class="mt-2 text-sm text-slate-500">{{ t.seller.buyers.no_categories }}</p>
        </div>
      </div>

      <button
        type="button"
        class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
        @click="$emit('contact', buyer)"
      >
        {{ t.seller.buyers.message }}
      </button>
    </div>
  </article>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

defineProps({
  buyer: {
    type: Object,
    required: true,
  },
});

defineEmits(['contact']);

const { t } = useI18n();
</script>
