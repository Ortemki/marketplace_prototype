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

<style scoped>
.validation-message-enter-active,
.validation-message-leave-active {
  transition:
    max-height 0.3s ease,
    margin-top 0.3s ease,
    opacity 0.25s ease,
    transform 0.3s ease;
}

.validation-message-enter-from,
.validation-message-leave-to {
  max-height: 0;
  margin-top: 0;
  opacity: 0;
  transform: translateY(-4px);
}

.validation-message-enter-to,
.validation-message-leave-from {
  max-height: 3rem;
  margin-top: 0.25rem;
  opacity: 1;
  transform: translateY(0);
}
</style>
