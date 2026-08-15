<template>
  <div class="space-y-3">
    <!--
      Google OAuth can be wired later (e.g. Laravel Socialite).
      The button is shown to match the design and kept disabled on purpose.
    -->
    <button type="button" class="auth-social-btn" disabled :title="t.auth.social.google">
      <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" />
        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
      </svg>
      {{ t.auth.social.google }}
    </button>

    <button type="button" class="auth-social-btn" disabled :title="t.auth.social.linkedin">
      <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
        <rect width="24" height="24" rx="4" fill="#0A66C2" />
        <path fill="#fff" d="M7.3 9.2H4.9V19h2.4V9.2zM6.1 5C5.3 5 4.6 5.7 4.6 6.5S5.3 8 6.1 8s1.5-.7 1.5-1.5S6.9 5 6.1 5zM19.1 13.4c0-2.6-1.4-3.8-3.3-3.8-1.5 0-2.2.8-2.6 1.4V9.2H10.8c0 1.1 0 9.8 0 9.8h2.4v-5.5c0-.3 0-.6.1-.8.3-.6.9-1.2 1.9-1.2 1.3 0 1.9.9 1.9 2.3V19h2.4v-5.6z" />
      </svg>
      {{ t.auth.social.linkedin }}
    </button>
  </div>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();
</script>

