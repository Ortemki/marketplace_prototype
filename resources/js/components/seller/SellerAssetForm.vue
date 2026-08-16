<template>
  <form class="rounded-3xl border border-brand/20 bg-white p-6 shadow-sm" @submit.prevent="submit">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h3 class="text-lg font-bold text-navy">{{ t.seller.assets.create_title }}</h3>
      <button
        type="button"
        class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
        @click="$emit('cancel')"
      >
        {{ t.seller.assets.cancel }}
      </button>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
      <div class="md:col-span-2">
        <label class="text-sm font-medium text-slate-700" for="asset-title">{{ t.seller.fields.title }}</label>
        <input
          id="asset-title"
          v-model="form.title"
          type="text"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
          :placeholder="t.seller.fields.title_placeholder"
        />
        <p v-if="errors.title" class="mt-1 text-xs text-red-600">{{ errors.title }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-country">{{ t.seller.fields.country }}</label>
        <select
          id="asset-country"
          v-model="form.country_code"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        >
          <option value="">{{ t.marketplace.filters.all }}</option>
          <option v-for="country in formOptions.countries" :key="country.code" :value="country.code">
            {{ country.label }}
          </option>
        </select>
        <p v-if="errors.country_code" class="mt-1 text-xs text-red-600">{{ errors.country_code }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-category">{{ t.seller.fields.category }}</label>
        <select
          id="asset-category"
          v-model.number="form.category_id"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        >
          <option :value="null">{{ t.marketplace.filters.all }}</option>
          <option v-for="category in formOptions.categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
        <p v-if="errors.category_id" class="mt-1 text-xs text-red-600">{{ errors.category_id }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-license">{{ t.seller.fields.license_type }}</label>
        <select
          id="asset-license"
          v-model.number="form.license_type_id"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        >
          <option :value="null">{{ t.marketplace.filters.all }}</option>
          <option v-for="license in formOptions.license_types" :key="license.id" :value="license.id">
            {{ license.name }}
          </option>
        </select>
        <p v-if="errors.license_type_id" class="mt-1 text-xs text-red-600">{{ errors.license_type_id }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-status">{{ t.seller.fields.status }}</label>
        <select
          id="asset-status"
          v-model.number="form.asset_status_id"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        >
          <option :value="null">{{ t.marketplace.filters.all }}</option>
          <option v-for="status in formOptions.statuses" :key="status.id" :value="status.id">
            {{ status.name }}
          </option>
        </select>
        <p v-if="errors.asset_status_id" class="mt-1 text-xs text-red-600">{{ errors.asset_status_id }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-currency">{{ t.seller.fields.currency }}</label>
        <select
          id="asset-currency"
          v-model.number="form.currency_id"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        >
          <option :value="null">{{ t.marketplace.filters.all }}</option>
          <option v-for="currency in formOptions.currencies" :key="currency.id" :value="currency.id">
            {{ currency.code }} ({{ currency.symbol }})
          </option>
        </select>
        <p v-if="errors.currency_id" class="mt-1 text-xs text-red-600">{{ errors.currency_id }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-price">{{ t.seller.fields.asking_price }}</label>
        <input
          id="asset-price"
          :value="form.price_display"
          type="text"
          inputmode="numeric"
          autocomplete="off"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
          :placeholder="t.seller.fields.amount_placeholder"
          @input="onPriceInput"
        />
        <p v-if="errors.asking_price_cents" class="mt-1 text-xs text-red-600">{{ errors.asking_price_cents }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-employees-min">{{ t.seller.fields.employees_min }}</label>
        <input
          id="asset-employees-min"
          v-model.number="form.employees_min"
          type="number"
          min="0"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        />
        <p v-if="errors.employees_min" class="mt-1 text-xs text-red-600">{{ errors.employees_min }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-employees-max">{{ t.seller.fields.employees_max }}</label>
        <input
          id="asset-employees-max"
          v-model.number="form.employees_max"
          type="number"
          min="0"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        />
        <p v-if="errors.employees_max" class="mt-1 text-xs text-red-600">{{ errors.employees_max }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-year">{{ t.seller.fields.year_of_issue }}</label>
        <input
          id="asset-year"
          v-model.number="form.year_of_issue"
          type="number"
          min="1900"
          :max="currentYear"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
        />
        <p v-if="errors.year_of_issue" class="mt-1 text-xs text-red-600">{{ errors.year_of_issue }}</p>
      </div>

      <div>
        <label class="text-sm font-medium text-slate-700" for="asset-regulatory">{{ t.seller.fields.regulatory_body }}</label>
        <input
          id="asset-regulatory"
          v-model="form.regulatory_body"
          type="text"
          class="mt-1 w-full rounded-xl border border-line px-4 py-2.5 text-sm outline-none transition focus:border-brand"
          :placeholder="t.seller.fields.regulatory_body_placeholder"
        />
        <p v-if="errors.regulatory_body" class="mt-1 text-xs text-red-600">{{ errors.regulatory_body }}</p>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm font-medium text-slate-700" for="asset-description">{{ t.seller.fields.description }}</label>
        <textarea
          id="asset-description"
          v-model="form.description"
          rows="4"
          class="mt-1 w-full rounded-xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
        />
        <p v-if="errors.description" class="mt-1 text-xs text-red-600">{{ errors.description }}</p>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm font-medium text-slate-700">{{ t.seller.fields.features }}</label>
        <p class="mt-1 text-xs text-slate-500">{{ t.seller.fields.features_hint }}</p>
        <div class="mt-3 flex flex-wrap gap-2">
          <button
            v-for="feature in formOptions.features"
            :key="feature.id"
            type="button"
            class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-brand/40"
            :class="{ 'border-brand bg-brand/10 text-brand': isFeatureSelected(feature.id) }"
            @click="toggleFeature(feature.id)"
          >
            {{ feature.name }}
          </button>
        </div>
        <p v-if="errors.feature_ids" class="mt-2 text-xs text-red-600">{{ errors.feature_ids }}</p>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-4">
      <button
        type="submit"
        class="rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
        :disabled="submitting"
      >
        {{ submitting ? t.seller.assets.creating : t.seller.assets.create_submit }}
      </button>
      <p v-if="generalError" class="text-sm text-red-600">{{ generalError }}</p>
    </div>
  </form>
</template>

<script setup>
import axios from 'axios';
import { reactive, ref } from 'vue';
import { useI18n } from '../../i18n/locale';
import { displayAmountToCents, formatBudgetInput } from '../../utils/money';

const props = defineProps({
  formOptions: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['created', 'cancel']);

const { t } = useI18n();
const submitting = ref(false);
const generalError = ref('');
const errors = reactive({});
const currentYear = new Date().getFullYear();

const form = reactive({
  title: '',
  country_code: '',
  category_id: null,
  license_type_id: null,
  asset_status_id: null,
  currency_id: props.formOptions.currencies?.[0]?.id ?? null,
  price_display: '',
  employees_min: null,
  employees_max: null,
  year_of_issue: null,
  regulatory_body: '',
  description: '',
  feature_ids: [],
});

function onPriceInput(event) {
  formatBudgetInput(event);
  form.price_display = event.target.value;
}

function isFeatureSelected(featureId) {
  return form.feature_ids.includes(Number(featureId));
}

function toggleFeature(featureId) {
  const id = Number(featureId);
  const index = form.feature_ids.indexOf(id);

  if (index === -1) {
    form.feature_ids.push(id);
  } else {
    form.feature_ids.splice(index, 1);
  }
}

function applyValidationErrors(apiErrors) {
  Object.keys(errors).forEach((key) => delete errors[key]);

  Object.entries(apiErrors ?? {}).forEach(([key, messages]) => {
    errors[key] = Array.isArray(messages) ? messages[0] : messages;
  });
}

function resetForm() {
  form.title = '';
  form.country_code = '';
  form.category_id = null;
  form.license_type_id = null;
  form.asset_status_id = props.formOptions.statuses?.find((status) => status.name === 'Active')?.id ?? null;
  form.currency_id = props.formOptions.currencies?.[0]?.id ?? null;
  form.price_display = '';
  form.employees_min = null;
  form.employees_max = null;
  form.year_of_issue = null;
  form.regulatory_body = '';
  form.description = '';
  form.feature_ids = [];
  applyValidationErrors({});
  generalError.value = '';
}

async function submit() {
  submitting.value = true;
  generalError.value = '';
  applyValidationErrors({});

  const payload = {
    title: form.title,
    country_code: form.country_code || null,
    category_id: form.category_id,
    license_type_id: form.license_type_id,
    asset_status_id: form.asset_status_id,
    currency_id: form.currency_id,
    asking_price_cents: displayAmountToCents(form.price_display),
    employees_min: form.employees_min || null,
    employees_max: form.employees_max || null,
    year_of_issue: form.year_of_issue || null,
    regulatory_body: form.regulatory_body || null,
    description: form.description || null,
    feature_ids: form.feature_ids,
  };

  try {
    const { data } = await axios.post('/seller/assets', payload);
    resetForm();
    emit('created', data);
  } catch (error) {
    if (error.response?.status === 422) {
      applyValidationErrors(error.response.data.errors);
    } else {
      generalError.value = t.value.common.generic_error;
    }
  } finally {
    submitting.value = false;
  }
}

resetForm();
</script>
