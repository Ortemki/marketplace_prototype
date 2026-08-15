<template>
  <div>
    <div class="mb-6 flex justify-center">
      <ol class="flex items-center gap-0">
        <li v-for="n in 3" :key="n" class="flex items-center">
          <span
            class="flex h-6 w-6 items-center justify-center rounded-full border-2 text-[11px] font-semibold"
            :class="stepClass(n)"
          >
            <span v-if="n < step" class="h-2 w-2 rounded-full bg-emerald-500" />
            <span v-else-if="n === step" class="h-2 w-2 rounded-full bg-emerald-500" />
          </span>
          <span v-if="n < 3" class="mx-2 h-px w-10 bg-line" />
        </li>
      </ol>
    </div>

    <h1 class="text-center text-[28px] font-extrabold tracking-tight text-navy">{{ t.auth.register.title }}</h1>
    <p class="mt-2 text-center text-sm text-muted">{{ t.auth.register.subtitle }}</p>

    <SocialAuthButtons class="mt-6" />

    <div class="my-5 flex items-center gap-3 text-xs text-muted">
      <span class="h-px flex-1 bg-line" />
      {{ t.common.or }}
      <span class="h-px flex-1 bg-line" />
    </div>

    <form class="space-y-4" @submit.prevent="onSubmit">
      <p v-if="formError" class="text-sm text-red-500">{{ formError }}</p>

      <template v-if="step === 1">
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
          <span v-if="fieldError('email')" class="mt-1 block text-xs text-red-500">{{ fieldError('email') }}</span>
        </label>

        <label class="flex items-start gap-2 text-sm text-muted">
          <input v-model="form.terms" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-line text-brand">
          <span>
            {{ t.auth.register.agree_before }}
            <a href="#" class="font-medium text-brand hover:underline">{{ t.auth.register.terms }}</a>
            {{ t.auth.register.agree_and }}
            <a href="#" class="font-medium text-brand hover:underline">{{ t.auth.register.privacy }}</a>{{ t.auth.register.agree_after }}
          </span>
        </label>
      </template>

      <template v-else-if="step === 2">
        <label class="block">
          <span class="mb-1.5 block text-sm font-medium text-navy/80">{{ t.common.full_name }}</span>
          <input
            v-model.trim="form.name"
            type="text"
            autocomplete="name"
            :placeholder="t.common.enter_name"
            class="auth-input"
            :class="{ 'border-red-400': fieldError('name') }"
          >
          <span v-if="fieldError('name')" class="mt-1 block text-xs text-red-500">{{ fieldError('name') }}</span>
        </label>

        <label class="block">
          <span class="mb-1.5 block text-sm font-medium text-navy/80">{{ t.common.password }}</span>
          <div class="relative">
            <input
              v-model="form.password"
              type="password"
              autocomplete="new-password"
              :placeholder="t.common.enter_password"
              class="auth-input pr-10"
              :class="{ 'border-red-400': fieldError('password') }"
            >
            <LockIcon />
          </div>
          <span v-if="fieldError('password')" class="mt-1 block text-xs text-red-500">{{ fieldError('password') }}</span>
        </label>

        <label class="block">
          <span class="mb-1.5 block text-sm font-medium text-navy/80">{{ t.common.confirm_password }}</span>
          <div class="relative">
            <input
              v-model="form.password_confirmation"
              type="password"
              autocomplete="new-password"
              :placeholder="t.common.repeat_password"
              class="auth-input pr-10"
              :class="{ 'border-red-400': confirmationError }"
            >
            <LockIcon />
          </div>
          <span v-if="confirmationError" class="mt-1 block text-xs text-red-500">{{ confirmationError }}</span>
        </label>
      </template>

      <template v-else>
        <p class="text-sm font-medium text-navy/80">{{ t.auth.register.join_as }}</p>
        <div class="grid grid-cols-2 gap-3">
          <button
            v-for="role in roles"
            :key="role.slug"
            type="button"
            class="rounded-2xl border px-4 py-4 text-left transition"
            :class="form.role_slug === role.slug
              ? 'border-brand bg-brand/5 ring-1 ring-brand'
              : 'border-line hover:border-brand/40'"
            @click="form.role_slug = role.slug"
          >
            <div class="text-sm font-semibold text-navy">{{ role.label }}</div>
            <div class="mt-1 text-xs leading-snug text-muted">{{ role.hint }}</div>
          </button>
        </div>
        <span v-if="fieldError('role_slug')" class="block text-xs text-red-500">{{ fieldError('role_slug') }}</span>
      </template>

      <div class="flex gap-3 pt-2">
        <button
          v-if="step > 1"
          type="button"
          class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-line text-navy"
          @click="$emit('back')"
        >
          ‹
        </button>
        <button
          type="submit"
          class="auth-primary-btn"
          :disabled="!canContinue || submitting"
        >
          {{ step === 3 ? (submitting ? t.auth.register.creating : t.auth.register.submit) : t.common.continue }}
          <span v-if="step < 3" class="ml-1">›</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useI18n } from '../../i18n/locale';
import SocialAuthButtons from './SocialAuthButtons.vue';
import LockIcon from './LockIcon.vue';

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  step: {
    type: Number,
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

const emit = defineEmits(['continue', 'back', 'submit']);

const { t } = useI18n();

const roles = computed(() => [
  { slug: 'buyer', label: t.value.roles.buyer.label, hint: t.value.roles.buyer.hint },
  { slug: 'seller', label: t.value.roles.seller.label, hint: t.value.roles.seller.hint },
]);

const emailValid = computed(() => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(props.form.email));
const passwordsMatch = computed(() => props.form.password === props.form.password_confirmation);
const confirmationError = computed(() => {
  if (!props.form.password_confirmation) {
    return '';
  }

  return passwordsMatch.value ? '' : t.value.auth.register.passwords_mismatch;
});

const canContinue = computed(() => {
  if (props.step === 1) {
    return emailValid.value && props.form.terms;
  }

  if (props.step === 2) {
    return props.form.name.length > 1
      && props.form.password.length >= 8
      && passwordsMatch.value;
  }

  return props.form.role_slug === 'buyer' || props.form.role_slug === 'seller';
});

const formError = computed(() => {
  const messages = props.errors.form;

  return Array.isArray(messages) ? messages[0] : '';
});

function fieldError(field) {
  const messages = props.errors[field];

  return Array.isArray(messages) ? messages[0] : '';
}

function stepClass(n) {
  if (n < props.step) {
    return 'border-emerald-500';
  }

  if (n === props.step) {
    return 'border-emerald-500';
  }

  return 'border-line';
}

function onSubmit() {
  if (!canContinue.value || props.submitting) {
    return;
  }

  if (props.step < 3) {
    emit('continue');
    return;
  }

  emit('submit');
}
</script>
