<template>
  <div class="relative min-h-screen overflow-hidden bg-white font-sans">
    <aside
      class="auth-brand absolute inset-y-0 hidden w-1/2 md:block"
      :class="isLogin ? 'left-1/2' : 'left-0'"
    >
      <div class="auth-blob auth-blob-a" />
      <div class="auth-blob auth-blob-b" />
      <div class="auth-blob auth-blob-c" />

      <div class="relative z-10 flex h-full flex-col px-10 py-8 lg:px-14">
        <div class="flex items-start justify-between">
          <div class="flex items-center gap-3">
            <BrandMark />
            <div class="leading-tight text-white">
              <div class="text-2xl font-extrabold tracking-tight">deal</div>
              <div class="text-[11px] font-medium tracking-wide text-white/80">M&amp;A Deals Platform</div>
            </div>
          </div>
          <LanguageSwitcher variant="brand" class="mr-2 mt-1 hidden md:grid" />
        </div>

        <div class="flex flex-1 flex-col items-center justify-center text-center">
          <Transition name="copy" mode="out-in">
            <div v-if="!isLogin" :key="`register-copy-${locale}`" class="max-w-sm">
              <h2 class="text-4xl font-extrabold tracking-tight text-white lg:text-5xl">{{ t.auth.panel.welcome_back }}</h2>
              <p class="mt-4 text-sm leading-relaxed text-white/85">
                {{ t.auth.panel.welcome_back_sub }}
              </p>
              <button type="button" class="auth-ghost-btn mt-8" @click="setMode('login')">
                {{ t.common.log_in }}
              </button>
            </div>
            <div v-else :key="`login-copy-${locale}`" class="max-w-sm">
              <h2 class="text-4xl font-extrabold tracking-tight text-white lg:text-5xl">{{ t.auth.panel.begin_together }}</h2>
              <p class="mt-4 text-sm leading-relaxed text-white/85">
                {{ t.auth.panel.begin_together_sub }}
              </p>
              <button type="button" class="auth-ghost-btn mt-8" @click="setMode('register')">
                {{ t.common.sign_up }}
              </button>
            </div>
          </Transition>
        </div>
      </div>
    </aside>

    <section
      class="auth-form-pane relative z-20 flex min-h-screen w-full items-center justify-center px-4 py-10 md:absolute md:inset-y-0 md:w-1/2 md:px-8"
      :class="isLogin ? 'md:left-0' : 'md:left-1/2'"
    >
      <div
        ref="formCard"
        class="auth-form-card w-full max-w-[460px] rounded-[32px] bg-white p-8 shadow-[0_24px_80px_rgba(15,40,90,0.12)] md:p-10"
        :class="isLogin ? 'md:translate-x-6' : 'md:-translate-x-6'"
      >
        <div class="mb-4 flex justify-end md:hidden">
          <LanguageSwitcher variant="light" class="mr-1 mt-1" />
        </div>
        <Transition
          name="copy"
          mode="out-in"
          @before-leave="beforeFormContentLeave"
          @enter="enterFormContent"
          @after-enter="afterFormContentEnter"
        >
          <RegisterPanel
            v-if="!isLogin"
            :key="`register-${locale}`"
            :form="registerForm"
            :step="step"
            :errors="errors"
            :submitting="submitting"
            @continue="nextRegisterStep"
            @back="goBack"
            @submit="submitRegister"
          />
          <LoginPanel
            v-else
            :key="`login-${locale}`"
            :form="loginForm"
            :errors="errors"
            :submitting="submitting"
            @submit="submitLogin"
          />
        </Transition>

        <p class="mt-6 text-center text-sm text-muted md:hidden">
          <button v-if="!isLogin" type="button" class="font-semibold text-navy" @click="setMode('login')">
            {{ t.auth.register.already_account }}
          </button>
          <button v-else type="button" class="font-semibold text-navy" @click="setMode('register')">
            {{ t.auth.register.new_here }}
          </button>
        </p>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import axios from 'axios';
import { useI18n } from '../i18n/locale';
import BrandMark from '../components/auth/BrandMark.vue';
import LanguageSwitcher from '../components/auth/LanguageSwitcher.vue';
import RegisterPanel from '../components/auth/RegisterPanel.vue';
import LoginPanel from '../components/auth/LoginPanel.vue';

const { locale, t } = useI18n();

const props = defineProps({
  initialMode: {
    type: String,
    default: 'register',
  },
});

const mode = ref(props.initialMode === 'login' ? 'login' : 'register');
const isLogin = computed(() => mode.value === 'login');

const step = ref(1);
const submitting = ref(false);
const errors = ref({});
const formCard = ref(null);

const registerForm = reactive({
  email: '',
  name: '',
  password: '',
  password_confirmation: '',
  role_slug: '',
});

const loginForm = reactive({
  email: '',
  password: '',
  remember: false,
});

function setMode(next) {
  mode.value = next;
  errors.value = {};
  window.history.replaceState({}, '', next === 'login' ? '/login' : '/register');
}

watch([t, isLogin], () => {
  document.title = `${isLogin.value ? t.value.auth.login.title : t.value.auth.register.title} — n5deal`;
}, { immediate: true });

function beforeFormContentLeave() {
  if (!formCard.value) {
    return;
  }

  formCard.value.style.height = `${formCard.value.offsetHeight}px`;
  formCard.value.style.overflow = 'hidden';
}

function enterFormContent() {
  if (!formCard.value) {
    return;
  }

  requestAnimationFrame(() => {
    formCard.value.style.height = `${formCard.value.scrollHeight}px`;
  });
}

function afterFormContentEnter() {
  if (!formCard.value) {
    return;
  }

  formCard.value.style.height = 'auto';
  formCard.value.style.overflow = '';
}

function firstError(field) {
  const messages = errors.value[field];

  return Array.isArray(messages) ? messages[0] : '';
}

function applyApiErrors(error) {
  if (error.response?.status === 422 && error.response.data?.errors) {
    errors.value = error.response.data.errors;

    if (firstError('email')) {
      step.value = 1;
    } else if (firstError('name') || firstError('password') || firstError('password_confirmation')) {
      step.value = 2;
    } else if (firstError('role_slug')) {
      step.value = 3;
    }

    return;
  }

  errors.value = {
    form: [error.response?.data?.message || t.value.common.generic_error],
  };
}

function goBack() {
  if (step.value > 1) {
    step.value -= 1;
  }
}

function nextRegisterStep() {
  errors.value = {};
  step.value += 1;
}

async function submitRegister() {
  submitting.value = true;
  errors.value = {};

  try {
    await axios.post('/api/auth/register', {
      name: registerForm.name,
      email: registerForm.email,
      password: registerForm.password,
      password_confirmation: registerForm.password_confirmation,
      role_slug: registerForm.role_slug,
    });

    window.location.assign('/');
  } catch (error) {
    applyApiErrors(error);
  } finally {
    submitting.value = false;
  }
}

async function submitLogin() {
  submitting.value = true;
  errors.value = {};

  try {
    await axios.post('/api/auth/login', {
      email: loginForm.email,
      password: loginForm.password,
      remember: loginForm.remember,
    });

    window.location.assign('/');
  } catch (error) {
    applyApiErrors(error);
  } finally {
    submitting.value = false;
  }
}
</script>

<style scoped>
.auth-brand {
  background: linear-gradient(165deg, #4b8dff 0%, #2f6bff 42%, #1d4ed8 100%);
  transition: left 0.7s cubic-bezier(0.65, 0, 0.35, 1);
}

.auth-form-pane {
  transition: left 0.7s cubic-bezier(0.65, 0, 0.35, 1);
}

.auth-form-card {
  transition: height 0.45s cubic-bezier(0.65, 0, 0.35, 1);
}

.auth-blob {
  pointer-events: none;
  position: absolute;
  border-radius: 9999px;
  filter: blur(8px);
}

.auth-blob-a {
  top: -80px;
  right: -40px;
  height: 280px;
  width: 280px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.28), transparent 70%);
}

.auth-blob-b {
  bottom: -60px;
  left: -80px;
  height: 320px;
  width: 360px;
  background: radial-gradient(circle, rgba(14, 70, 210, 0.55), transparent 70%);
}

.auth-blob-c {
  top: 38%;
  left: 18%;
  height: 180px;
  width: 220px;
  transform: rotate(-18deg);
  background: radial-gradient(circle, rgba(147, 197, 253, 0.35), transparent 70%);
}

.auth-ghost-btn {
  display: inline-flex;
  min-width: 168px;
  align-items: center;
  justify-content: center;
  border-radius: 9999px;
  border: 1px solid rgba(255, 255, 255, 0.85);
  padding: 0.7rem 1.75rem;
  font-size: 0.95rem;
  font-weight: 600;
  color: #fff;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.auth-ghost-btn:hover {
  background: #fff;
  color: #1d4ed8;
}

.copy-enter-active,
.copy-leave-active {
  transition: opacity 0.45s ease, transform 0.45s ease;
}

.copy-enter-from,
.copy-leave-to {
  opacity: 0;
  transform: translateY(8px);
}
</style>
