<template>
  <svg :width="size" :height="size" viewBox="0 0 48 48" fill="none" aria-hidden="true">
    <path d="M14 10h12c6.627 0 12 5.373 12 12v0c0 6.627-5.373 12-12 12H18" stroke="#7dd3fc" stroke-width="3.2" stroke-linecap="round" />
    <path d="M34 38H22c-6.627 0-12-5.373-12-12v0c0-6.627 5.373-12 12-12h8" stroke="#fff" stroke-width="3.2" stroke-linecap="round" />
    <path d="M18 24h12" stroke="#93c5fd" stroke-width="3.2" stroke-linecap="round" />
  </svg>
</template>

<script setup>
defineProps({
  size: {
    type: Number,
    default: 40,
  },
});
</script>
