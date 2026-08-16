<template>
  <button
    type="button"
    class="relative grid w-[104px] grid-cols-2 rounded-full p-1 text-[11px] font-bold tracking-wide transition-opacity duration-200"
    :class="[
      variant === 'brand' ? 'border border-white/40' : 'border border-line bg-white',
      localeChanging ? 'pointer-events-none opacity-60' : '',
    ]"
    :disabled="localeChanging"
    :aria-label="locale === 'en' ? 'Switch language to German' : 'Sprache auf Englisch wechseln'"
    @click="toggleLocale"
  >
    <span
      aria-hidden="true"
      class="absolute inset-y-1 left-1 w-[calc(50%_-_4px)] rounded-full transition-transform duration-500 ease-in-out"
      :class="[
        locale === 'de' ? 'translate-x-full' : 'translate-x-0',
        variant === 'brand' ? 'bg-white' : 'bg-navy',
      ]"
    />
    <span
      v-for="code in locales"
      :key="code"
      class="relative z-10 rounded-full px-2.5 py-1 transition-colors duration-500"
      :class="buttonClass(code)"
    >
      {{ code.toUpperCase() }}
    </span>
  </button>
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
const { locale, localeChanging, setLocale } = useI18n();

async function toggleLocale() {
  await setLocale(locale.value === 'en' ? 'de' : 'en');
}

function buttonClass(code) {
  const isActive = locale.value === code;

  if (props.variant === 'brand') {
    return isActive
      ? 'text-brand'
      : 'text-white/80 hover:text-white';
  }

  return isActive
    ? 'text-white'
    : 'text-muted hover:text-navy';
}
</script>
