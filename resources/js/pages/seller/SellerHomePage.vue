<template>
  <SellerShell active-nav="home">
    <div class="space-y-6">
      <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-6">
          <h1 class="text-3xl font-bold text-navy">{{ t.seller.title }}</h1>
          <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.seller.subtitle }}</p>
        </div>

        <Transition name="fade-up" mode="out-in">
          <div v-if="profileLoading" key="profile-loading" class="py-8 text-center text-sm text-muted profile-loading-pulse">
            {{ t.seller.messages.loading_profile }}
          </div>

          <div v-else-if="profileLoadFailed" key="profile-error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
            <p class="text-sm text-red-700">{{ t.seller.messages.profile_load_error }}</p>
            <button
              type="button"
              class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
              @click="loadProfile"
            >
              {{ t.seller.actions.retry }}
            </button>
          </div>

          <form v-else key="profile-form" class="space-y-4" @submit.prevent="saveProfile">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
              {{ t.seller.sections.profile }}
            </h2>

            <div>
              <label class="text-sm font-medium text-slate-700" for="company-name">
                {{ t.seller.fields.company_name }}
              </label>
              <input
                id="company-name"
                v-model="profileForm.company_name"
                type="text"
                class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
                :placeholder="t.seller.fields.company_name_placeholder"
              />
              <p v-if="profileErrors.company_name" class="mt-1 text-xs text-red-600">{{ profileErrors.company_name }}</p>
            </div>

            <div>
              <label class="text-sm font-medium text-slate-700" for="company-description">
                {{ t.seller.fields.description }}
              </label>
              <textarea
                id="company-description"
                v-model="profileForm.description"
                rows="4"
                class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
                :placeholder="t.seller.fields.description_placeholder"
              />
              <p v-if="profileErrors.description" class="mt-1 text-xs text-red-600">{{ profileErrors.description }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-4">
              <button
                type="submit"
                class="rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
                :disabled="profileSaving"
              >
                {{ t.seller.actions.save_profile }}
              </button>
              <Transition name="profile-message">
                <p v-if="profileSavedMessage" key="saved" class="text-sm text-emerald-600">{{ profileSavedMessage }}</p>
                <p v-else-if="profileGeneralError" key="error" class="text-sm text-red-600">{{ profileGeneralError }}</p>
              </Transition>
            </div>
          </form>
        </Transition>
      </section>

      <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
          <div>
            <h2 class="text-xl font-bold text-navy">{{ t.seller.sections.assets }}</h2>
            <p v-if="!assetsLoading && !assetsLoadFailed" class="mt-1 text-sm text-slate-500">
              {{ t.marketplace.results_count.replace(':count', pagination.total) }}
            </p>
            <p v-if="assetCreatedMessage" class="mt-2 text-sm text-emerald-600">{{ assetCreatedMessage }}</p>
          </div>

          <button
            v-if="!showAssetForm"
            type="button"
            class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
            @click="openAssetForm"
          >
            {{ t.seller.assets.add }}
          </button>
        </div>

        <Transition name="fade-up">
          <SellerAssetForm
            v-if="showAssetForm && formOptions"
            :form-options="formOptions"
            @created="onAssetCreated"
            @cancel="closeAssetForm"
          />
        </Transition>

        <Transition name="content-panel" mode="out-in">
          <div v-if="assetsLoading" key="assets-loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
            {{ t.seller.assets.loading }}
          </div>

          <div v-else-if="assetsLoadFailed" key="assets-error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
            <p class="text-sm text-red-700">{{ t.seller.assets.load_error }}</p>
            <button
              type="button"
              class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
              @click="fetchAssets"
            >
              {{ t.seller.actions.retry }}
            </button>
          </div>

          <div v-else key="assets-results" class="space-y-5">
            <div
              v-if="assets.length === 0 && !showAssetForm"
              class="rounded-[22px] border border-dashed border-line bg-[#fafbfd] px-6 py-16 text-center"
            >
              <p class="text-sm text-slate-600">{{ t.seller.assets.empty }}</p>
              <button
                type="button"
                class="mt-5 rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90"
                @click="openAssetForm"
              >
                {{ t.seller.assets.empty_cta }}
              </button>
            </div>

            <TransitionGroup v-else-if="assets.length" name="asset-list" tag="div" class="space-y-5">
              <SellerAssetCard
                v-for="asset in assets"
                :key="asset.slug"
                :asset="asset"
              />
            </TransitionGroup>

            <div v-if="pagination.last_page > 1" class="flex flex-wrap items-center justify-center gap-3 pb-2 pt-4">
              <button
                type="button"
                class="rounded-full border border-line bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50"
                :disabled="pagination.current_page <= 1 || assetsLoading"
                @click="goToPage(pagination.current_page - 1)"
              >
                {{ t.marketplace.pagination.previous }}
              </button>
              <span class="text-sm text-slate-600">
                {{ t.marketplace.pagination.page
                  .replace(':current', pagination.current_page)
                  .replace(':last', pagination.last_page) }}
              </span>
              <button
                type="button"
                class="rounded-full border border-line bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50"
                :disabled="pagination.current_page >= pagination.last_page || assetsLoading"
                @click="goToPage(pagination.current_page + 1)"
              >
                {{ t.marketplace.pagination.next }}
              </button>
            </div>
          </div>
        </Transition>
      </section>
    </div>
  </SellerShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import SellerShell from '../../components/layout/SellerShell.vue';
import SellerAssetCard from '../../components/seller/SellerAssetCard.vue';
import SellerAssetForm from '../../components/seller/SellerAssetForm.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();

const profileLoading = ref(true);
const profileLoadFailed = ref(false);
const profileSaving = ref(false);
const profileSavedMessage = ref('');
const profileGeneralError = ref('');
const profileErrors = reactive({});

const assetsLoading = ref(true);
const assetsLoadFailed = ref(false);
const showAssetForm = ref(false);
const assetCreatedMessage = ref('');
const assets = ref([]);
const formOptions = ref(null);
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 12,
  total: 0,
});

const profileForm = reactive({
  company_name: '',
  description: '',
});

function applyProfileValidationErrors(apiErrors) {
  Object.keys(profileErrors).forEach((key) => delete profileErrors[key]);

  Object.entries(apiErrors ?? {}).forEach(([key, messages]) => {
    profileErrors[key] = Array.isArray(messages) ? messages[0] : messages;
  });
}

async function loadProfile() {
  profileLoading.value = true;
  profileLoadFailed.value = false;
  profileSavedMessage.value = '';
  profileGeneralError.value = '';

  try {
    const { data } = await axios.get('/seller/profile');
    profileForm.company_name = data.company_name ?? '';
    profileForm.description = data.description ?? '';
  } catch {
    profileLoadFailed.value = true;
  } finally {
    profileLoading.value = false;
  }
}

async function saveProfile() {
  profileSaving.value = true;
  profileSavedMessage.value = '';
  profileGeneralError.value = '';
  applyProfileValidationErrors({});

  try {
    const { data } = await axios.put('/seller/profile', {
      company_name: profileForm.company_name,
      description: profileForm.description,
    });

    profileForm.company_name = data.company_name ?? '';
    profileForm.description = data.description ?? '';
    profileSavedMessage.value = t.value.seller.messages.profile_saved;
  } catch (error) {
    if (error.response?.status === 422) {
      applyProfileValidationErrors(error.response.data.errors);
    } else {
      profileGeneralError.value = t.value.common.generic_error;
    }
  } finally {
    profileSaving.value = false;
  }
}

async function fetchAssets(page = pagination.value.current_page) {
  assetsLoading.value = true;
  assetsLoadFailed.value = false;

  try {
    const { data } = await axios.get('/seller/assets', {
      params: { page, per_page: pagination.value.per_page },
    });

    assets.value = data.assets ?? [];
    pagination.value = data.pagination ?? pagination.value;
    formOptions.value = data.form_options ?? formOptions.value;
  } catch {
    assetsLoadFailed.value = true;
  } finally {
    assetsLoading.value = false;
  }
}

function openAssetForm() {
  showAssetForm.value = true;
}

function closeAssetForm() {
  showAssetForm.value = false;
}

async function onAssetCreated() {
  showAssetForm.value = false;
  profileSavedMessage.value = '';
  assetCreatedMessage.value = t.value.seller.assets.created;
  await fetchAssets(1);
}

function goToPage(page) {
  fetchAssets(page);
}

onMounted(async () => {
  await Promise.all([loadProfile(), fetchAssets()]);
});
</script>
