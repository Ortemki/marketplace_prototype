<template>
  <div>
    <h1 class="text-center text-[28px] font-extrabold tracking-tight text-navy">{{ t.auth.login.title }}</h1>
    <p class="mt-2 text-center text-sm text-muted">{{ t.auth.login.subtitle }}</p>

    <form class="mt-6 space-y-4" @submit.prevent="onSubmit">
      <ValidationMessage :message="formError" variant="form" />

      <label class="block">
        <span class="mb-1.5 block text-sm font-medium text-navy/80">{{ t.common.email_address }}</span>
        <input
          v-model.trim="form.email"
          type="email"
          autocomplete="email"
          :placeholder="t.common.enter_email"
          class="auth-input"
          :class="{ 'border-red-400': fieldError('email') }"
        >
        <ValidationMessage :message="fieldError('email')" />
      </label>

      <label class="block">
        <span class="mb-1.5 block text-sm font-medium text-navy/80">{{ t.common.password }}</span>
        <div class="relative">
          <input
            v-model="form.password"
            type="password"
            autocomplete="current-password"
            :placeholder="t.common.enter_password"
            class="auth-input pr-10"
            :class="{ 'border-red-400': fieldError('password') }"
          >
          <LockIcon />
        </div>
        <ValidationMessage :message="fieldError('password')" />
      </label>

      <div class="flex items-center text-sm">
        <label class="flex items-center gap-2 text-muted">
          <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border-line text-brand">
          {{ t.auth.login.remember_me }}
        </label>
      </div>

      <button type="submit" class="auth-primary-btn" :disabled="!canSubmit || submitting">
        {{ submitting ? t.auth.login.signing_in : t.common.log_in }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from '../../i18n/locale';
import LockIcon from './LockIcon.vue';
import ValidationMessage from './ValidationMessage.vue';

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  errors: {
    type: Object,
    default: () => ({}),
  },
  submitting: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['submit']);

const { t } = useI18n();

const canSubmit = computed(() => {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(props.form.email) && props.form.password.length > 0;
});

const formError = computed(() => {
  const messages = props.errors.form;

  return Array.isArray(messages) ? messages[0] : '';
});

function fieldError(field) {
  const messages = props.errors[field];

  return Array.isArray(messages) ? messages[0] : '';
}

function onSubmit() {
  if (!canSubmit.value || props.submitting) {
    return;
  }

  emit('submit');
}
</script>
