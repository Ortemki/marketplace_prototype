<template>
  <ManagerShell active-nav="home">
    <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
      <h1 class="text-3xl font-bold text-navy">{{ t.manager.title }}</h1>
      <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.manager.subtitle }}</p>

      <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <a
          href="/manager/users"
          class="rounded-2xl border border-line bg-[#fafbfd] p-6 transition hover:border-brand hover:shadow-sm"
        >
          <h2 class="text-lg font-bold text-navy">{{ t.manager.nav.users }}</h2>
          <p class="mt-2 text-sm text-slate-600">{{ t.manager.users.subtitle }}</p>
        </a>
        <a
          href="/manager/assets"
          class="rounded-2xl border border-line bg-[#fafbfd] p-6 transition hover:border-brand hover:shadow-sm"
        >
          <h2 class="text-lg font-bold text-navy">{{ t.manager.nav.assets }}</h2>
          <p class="mt-2 text-sm text-slate-600">{{ t.manager.assets.subtitle }}</p>
        </a>
      </div>
    </section>
  </ManagerShell>
</template>

<script setup>
import ManagerShell from '../../components/layout/ManagerShell.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();
</script>
