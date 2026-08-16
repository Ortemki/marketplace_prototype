<template>
  <Transition name="locale-fade" mode="out-in" @after-enter="finishLocaleTransition">
    <component :is="pageComponent" v-bind="pageProps" :key="locale" />
  </Transition>
</template>

<script setup>
import { finishLocaleTransition, useI18n } from '../../i18n/locale';

defineProps({
  pageComponent: {
    type: [Object, Function],
    required: true,
  },
  pageProps: {
    type: Object,
    default: () => ({}),
  },
});

const { locale } = useI18n();
</script>
