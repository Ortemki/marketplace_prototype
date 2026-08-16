<template>
  <article class="rounded-[22px] border border-line bg-white p-5 shadow-[0_8px_30px_rgba(15,40,90,0.06)] transition hover:shadow-[0_14px_40px_rgba(15,40,90,0.1)]">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
          <h3 class="text-lg font-bold text-navy">{{ user.name }}</h3>
          <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600">
            {{ user.role.label }}
          </span>
          <span
            class="rounded-full px-2.5 py-1 text-[11px] font-semibold"
            :class="user.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'"
          >
            {{ user.status_label }}
          </span>
        </div>
        <p class="mt-2 text-sm text-slate-500">{{ user.email }}</p>
      </div>

      <a
        :href="`/manager/users/${user.id}`"
        class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
      >
        {{ t.manager.users.view_profile }}
      </a>
    </div>
  </article>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

defineProps({
  user: {
    type: Object,
    required: true,
  },
});

const { t } = useI18n();
</script>
