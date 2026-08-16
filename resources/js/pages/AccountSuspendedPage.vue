<template>
  <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#f4f6fb] px-4 py-10">
    <div class="auth-blob auth-blob-a !opacity-20" />
    <div class="auth-blob auth-blob-b !opacity-20" />

    <div class="relative z-10 w-full max-w-[520px] rounded-[32px] border border-line bg-white p-8 text-center shadow-[0_24px_80px_rgba(15,40,90,0.12)] md:p-10">
      <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-2xl">
        ⛔
      </div>

      <h1 class="mt-6 text-2xl font-bold text-navy">{{ t.auth.suspended.title }}</h1>
      <p class="mt-4 text-sm leading-relaxed text-slate-600">
        {{ t.auth.suspended.message }}
      </p>
      <p class="mt-3 text-sm text-slate-500">
        {{ t.auth.suspended.hint }}
      </p>

      <div class="mt-8 flex flex-col items-center gap-4">
        <a
          href="/login"
          class="inline-flex rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90"
        >
          {{ t.auth.suspended.back_to_login }}
        </a>

        <LanguageSwitcher variant="light" />
      </div>
    </div>
  </div>
</template>

<script setup>
import LanguageSwitcher from '../components/common/LanguageSwitcher.vue';
import { useI18n } from '../i18n/locale';

const { t } = useI18n();
</script>
