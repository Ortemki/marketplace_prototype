<template>
  <div
    class="inline-flex rounded-full p-0.5 text-[11px] font-bold tracking-wide"
    :class="variant === 'brand' ? 'border border-white/40' : 'border border-line bg-white'"
    role="group"
    aria-label="Language"
  >
    <button
      v-for="code in locales"
      :key="code"
      type="button"
      class="rounded-full px-2.5 py-1 transition"
      :class="buttonClass(code)"
      :aria-pressed="locale === code"
      @click="setLocale(code)"
    >
      {{ code.toUpperCase() }}
    </button>
  </div>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  variant: {
    type: String,
    default: 'brand',
  },
});

const locales = ['en', 'de'];
const { locale, setLocale } = useI18n();

function buttonClass(code) {
  const isActive = locale.value === code;

  if (props.variant === 'brand') {
    return isActive
      ? 'bg-white text-brand shadow-sm'
      : 'text-white/80 hover:text-white';
  }

  return isActive
    ? 'bg-navy text-white shadow-sm'
    : 'text-muted hover:text-navy';
}
</script>
