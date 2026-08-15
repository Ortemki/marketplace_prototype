<template>
  <MarketplaceShell active-nav="profile">
    <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-navy">{{ t.buyer.title }}</h1>
        <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.buyer.subtitle }}</p>
      </div>

      <Transition name="fade-up" mode="out-in">
        <div v-if="loading" key="loading" class="py-12 text-center text-sm text-muted profile-loading-pulse">
          {{ t.buyer.messages.loading }}
        </div>

        <div v-else-if="loadFailed" key="load-error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.buyer.messages.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="loadProfile"
          >
            {{ t.buyer.actions.retry }}
          </button>
        </div>

        <form v-else key="form" class="space-y-8" @submit.prevent="saveProfile">
          <div>
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
              {{ t.buyer.sections.interests }}
            </h2>
            <label class="mt-3 block text-sm font-medium text-slate-700" for="bio">
              {{ t.buyer.fields.bio }}
            </label>
            <textarea
              id="bio"
              v-model="form.bio"
              rows="5"
              class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
              :placeholder="t.buyer.fields.bio_placeholder"
            />
            <p v-if="errors.bio" class="mt-1 text-xs text-red-600">{{ errors.bio }}</p>
          </div>

          <div>
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
              {{ t.buyer.sections.categories }}
            </h2>
            <p class="mt-2 text-xs text-slate-500">{{ t.buyer.fields.categories_hint }}</p>
            <div class="mt-3 flex flex-wrap gap-2">
              <button
                v-for="category in availableCategories"
                :key="category.id"
                type="button"
                class="category-chip rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-600 hover:border-brand/40"
                :class="{ 'category-chip--selected': isCategorySelected(category.id) }"
                :aria-pressed="isCategorySelected(category.id)"
                @click="toggleCategory(category.id)"
              >
                {{ category.name }}
              </button>
            </div>
            <p v-if="errors.category_ids" class="mt-2 text-xs text-red-600">{{ errors.category_ids }}</p>
          </div>

          <div>
            <div class="flex items-center justify-between gap-4">
              <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                {{ t.buyer.sections.budgets }}
              </h2>
              <button
                type="button"
                class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
                @click="addBudgetRow"
              >
                {{ t.buyer.actions.add_budget }}
              </button>
            </div>

            <p v-if="form.budgets.length === 0" class="mt-3 text-xs text-slate-500">
              {{ t.buyer.fields.budgets_empty }}
            </p>

            <TransitionGroup name="budget-row" tag="div" class="budget-rows mt-4 space-y-4">
              <div
                v-for="(budget, index) in form.budgets"
                :key="budget._key"
                class="grid gap-3 rounded-2xl border border-line p-4 md:grid-cols-[1fr_1fr_1fr_1fr_auto]"
              >
                <div>
                  <label class="text-xs font-medium text-slate-600">{{ t.buyer.fields.currency }}</label>
                  <select
                    v-model.number="budget.currency_id"
                    class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none transition focus:border-brand"
                  >
                    <option v-for="currency in availableCurrencies" :key="currency.id" :value="currency.id">
                      {{ currency.code }} ({{ currency.symbol }})
                    </option>
                  </select>
                </div>
                <div>
                  <label class="text-xs font-medium text-slate-600">{{ t.buyer.fields.min_budget }}</label>
                  <input
                    :value="budget.min_budget_display"
                    type="text"
                    inputmode="numeric"
                    autocomplete="off"
                    class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none transition focus:border-brand"
                    :placeholder="t.buyer.fields.amount_placeholder"
                    @input="onBudgetAmountInput(budget, 'min_budget_display', $event)"
                  />
                </div>
                <div>
                  <label class="text-xs font-medium text-slate-600">{{ t.buyer.fields.max_budget }}</label>
                  <input
                    :value="budget.max_budget_display"
                    type="text"
                    inputmode="numeric"
                    autocomplete="off"
                    class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none transition focus:border-brand"
                    :placeholder="t.buyer.fields.amount_placeholder"
                    @input="onBudgetAmountInput(budget, 'max_budget_display', $event)"
                  />
                </div>
                <div>
                  <label class="text-xs font-medium text-slate-600">{{ t.buyer.fields.available_balance }}</label>
                  <input
                    :value="budget.balance_display"
                    type="text"
                    inputmode="numeric"
                    autocomplete="off"
                    class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm outline-none transition focus:border-brand"
                    :placeholder="t.buyer.fields.amount_placeholder"
                    @input="onBudgetAmountInput(budget, 'balance_display', $event)"
                  />
                </div>
                <div class="flex items-end">
                  <button
                    type="button"
                    class="rounded-xl px-3 py-2 text-sm text-red-600 transition hover:bg-red-50"
                    @click="removeBudgetRow(index)"
                  >
                    {{ t.buyer.actions.remove_budget }}
                  </button>
                </div>
                <p v-if="budgetError(index)" class="md:col-span-5 text-xs text-red-600">{{ budgetError(index) }}</p>
              </div>
            </TransitionGroup>
          </div>

          <div class="flex flex-wrap items-center gap-4">
            <button
              type="submit"
              class="rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="saving"
            >
              {{ t.buyer.actions.save }}
            </button>

            <Transition name="profile-message">
              <p v-if="savedMessage" key="saved" class="text-sm text-emerald-600">{{ savedMessage }}</p>
              <p v-else-if="generalError" key="error" class="text-sm text-red-600">{{ generalError }}</p>
            </Transition>
          </div>
        </form>
      </Transition>

      <section v-if="!loading && !loadFailed" class="mt-8 border-t border-line pt-8">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
          {{ t.buyer.sections.purchases }}
        </h2>

        <p v-if="purchasedAssets.length === 0" class="mt-3 text-sm text-slate-500">
          {{ t.buyer.purchases.empty }}
        </p>

        <div v-else class="mt-4 space-y-3">
          <article
            v-for="purchase in purchasedAssets"
            :key="purchase.slug"
            class="rounded-2xl border border-line bg-[#fafbfd] p-4"
          >
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-lg leading-none">{{ countryFlag(purchase.country_code) }}</span>
                  <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                    {{ purchase.category.name }}
                  </span>
                </div>
                <h3 class="mt-2 text-sm font-semibold text-navy">{{ purchase.title }}</h3>
                <p class="mt-1 text-xs text-slate-500">
                  {{ purchase.country_label ?? purchase.country_code }}
                  ·
                  {{ t.buyer.purchases.purchased_on.replace(':date', formatPurchaseDate(purchase.purchased_at)) }}
                </p>
              </div>

              <div class="text-right">
                <div class="text-[11px] font-medium uppercase tracking-wide text-slate-500">
                  {{ t.buyer.purchases.price_paid }}
                </div>
                <div class="mt-1 text-sm font-bold text-navy">
                  {{ formatCompactPriceFromCents(purchase.price_cents, purchase.currency.symbol) }}
                </div>
              </div>
            </div>
          </article>
        </div>
      </section>
    </section>
  </MarketplaceShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import MarketplaceShell from '../../components/layout/MarketplaceShell.vue';
import { useI18n } from '../../i18n/locale';
import {
  centsToDisplayAmount,
  displayAmountToCents,
  formatBudgetInput,
  formatCompactPriceFromCents,
} from '../../utils/money';
import { countryFlag, formatListingDate } from '../../utils/assetDisplay';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const saving = ref(false);
const savedMessage = ref('');
const generalError = ref('');
const errors = reactive({});
const availableCategories = ref([]);
const availableCurrencies = ref([]);
const purchasedAssets = ref([]);
let nextBudgetKey = 1;

const form = reactive({
  bio: '',
  category_ids: [],
  budgets: [],
});

function onBudgetAmountInput(budget, field, event) {
  formatBudgetInput(event);
  budget[field] = event.target.value;
}

function createBudgetRow(source = {}) {
  return {
    _key: nextBudgetKey++,
    currency_id: source.currency_id ?? availableCurrencies.value[0]?.id ?? null,
    min_budget_display: centsToDisplayAmount(source.min_budget_cents),
    max_budget_display: centsToDisplayAmount(source.max_budget_cents),
    balance_display: centsToDisplayAmount(source.balance_cents),
  };
}

function isCategorySelected(categoryId) {
  return form.category_ids.includes(Number(categoryId));
}

function toggleCategory(categoryId) {
  const id = Number(categoryId);
  const index = form.category_ids.indexOf(id);

  if (index === -1) {
    form.category_ids.push(id);
  } else {
    form.category_ids.splice(index, 1);
  }
}

function addBudgetRow() {
  form.budgets.push(createBudgetRow());
}

function removeBudgetRow(index) {
  form.budgets.splice(index, 1);
}

function budgetError(index) {
  return errors[`budgets.${index}.max_budget_cents`] ?? errors[`budgets.${index}.currency_id`];
}

function applyValidationErrors(apiErrors) {
  Object.keys(errors).forEach((key) => delete errors[key]);

  Object.entries(apiErrors ?? {}).forEach(([key, messages]) => {
    errors[key] = Array.isArray(messages) ? messages[0] : messages;
  });
}

function formatPurchaseDate(value) {
  return formatListingDate(value);
}

function applyProfileData(data) {
  form.bio = data.bio ?? '';
  form.category_ids = (data.categories ?? []).map((category) => Number(category.id));
  form.budgets = (data.budgets ?? []).map((budget) => createBudgetRow(budget));
  purchasedAssets.value = Array.isArray(data.purchased_assets)
    ? data.purchased_assets
    : (data.purchased_assets?.data ?? []);
}

async function loadProfile() {
  loading.value = true;
  loadFailed.value = false;
  generalError.value = '';
  savedMessage.value = '';

  try {
    const { data } = await axios.get('/buyer/profile');

    availableCategories.value = data.available_categories ?? [];
    availableCurrencies.value = data.available_currencies ?? [];
    applyProfileData(data);
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

async function saveProfile() {
  saving.value = true;
  savedMessage.value = '';
  generalError.value = '';
  applyValidationErrors({});

  const payload = {
    bio: form.bio,
    category_ids: form.category_ids,
    budgets: form.budgets.map((budget) => ({
      currency_id: budget.currency_id,
      min_budget_cents: displayAmountToCents(budget.min_budget_display),
      max_budget_cents: displayAmountToCents(budget.max_budget_display),
      balance_cents: displayAmountToCents(budget.balance_display) ?? 0,
    })),
  };

  try {
    const { data } = await axios.put('/buyer/profile', payload);

    applyProfileData(data);
    savedMessage.value = t.value.buyer.messages.saved;
  } catch (error) {
    if (error.response?.status === 422) {
      applyValidationErrors(error.response.data.errors);
    } else {
      generalError.value = t.value.common.generic_error;
    }
  } finally {
    saving.value = false;
  }
}

onMounted(loadProfile);
</script>
