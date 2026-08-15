<template>
  <Transition name="validation-message" mode="out-in">
    <p
      v-if="message"
      :key="message"
      class="overflow-hidden text-red-500"
      :class="variant === 'form' ? 'text-sm' : 'text-xs'"
      role="alert"
      aria-live="polite"
    >
      {{ message }}
    </p>
  </Transition>
</template>

<script setup>
defineProps({
  message: {
    type: String,
    default: '',
  },
  variant: {
    type: String,
    default: 'field',
  },
});
</script>
