<template>
  <ManagerShell active-nav="users">
    <div class="space-y-5">
      <a href="/manager/users" class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
        ← {{ t.manager.users.back_to_list }}
      </a>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.manager.users.profile_loading }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.manager.users.profile_not_found }}</p>
          <a
            href="/manager/users"
            class="mt-4 inline-block rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
          >
            {{ t.manager.users.back_to_list }}
          </a>
        </div>

        <div v-else-if="user" key="profile" class="space-y-5">
          <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
              <div>
                <h1 class="text-3xl font-bold text-navy">{{ user.name }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ user.email }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                  <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                    {{ user.role.label }}
                  </span>
                  <span
                    class="rounded-full px-2.5 py-1 text-[11px] font-semibold"
                    :class="user.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'"
                  >
                    {{ user.status_label }}
                  </span>
                </div>
              </div>

              <button
                type="button"
                class="rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
                :class="user.status === 'active' ? 'bg-red-600' : 'bg-emerald-600'"
                :disabled="updating"
                @click="toggleStatus"
              >
                {{ updating ? t.manager.users.blocking : (user.status === 'active' ? t.manager.users.block : t.manager.users.unblock) }}
              </button>
            </div>

            <p v-if="statusMessage" class="mt-4 text-sm text-emerald-600">{{ statusMessage }}</p>
          </section>

          <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
            <h2 class="text-lg font-bold text-navy">{{ t.manager.users.account_info }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">ID</dt>
                <dd class="mt-1 text-sm text-navy">{{ user.id }}</dd>
              </div>
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ t.manager.filters.role }}</dt>
                <dd class="mt-1 text-sm text-navy">{{ user.role.label }}</dd>
              </div>
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ t.manager.filters.status }}</dt>
                <dd class="mt-1 text-sm text-navy">{{ user.status_label }}</dd>
              </div>
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ t.marketplace.date_label }}</dt>
                <dd class="mt-1 text-sm text-navy">{{ formatDate(user.created_at) }}</dd>
              </div>
            </dl>
          </section>

          <section v-if="user.buyer_profile" class="rounded-3xl border border-line bg-white p-8 shadow-sm">
            <h2 class="text-lg font-bold text-navy">{{ t.manager.users.buyer_profile }}</h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-600">
              {{ user.buyer_profile.bio || t.manager.users.no_bio }}
            </p>

            <div class="mt-6">
              <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                {{ t.seller.buyers.interests }}
              </h3>
              <div v-if="user.buyer_profile.categories?.length" class="mt-2 flex flex-wrap gap-2">
                <span
                  v-for="category in user.buyer_profile.categories"
                  :key="category.id"
                  class="rounded-full border border-line bg-[#f8faff] px-3 py-1.5 text-xs font-medium text-slate-600"
                >
                  {{ category.name }}
                </span>
              </div>
              <p v-else class="mt-2 text-sm text-slate-500">{{ t.manager.users.no_categories }}</p>
            </div>

            <div class="mt-6">
              <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Budgets</h3>
              <div v-if="user.buyer_profile.budgets?.length" class="mt-3 space-y-2">
                <div
                  v-for="budget in user.buyer_profile.budgets"
                  :key="budget.currency_id"
                  class="rounded-xl border border-line bg-[#fafbfd] px-4 py-3 text-sm text-slate-700"
                >
                  {{ budget.code }}: {{ formatMoney(budget.min_budget_cents, budget.symbol) }}
                  – {{ formatMoney(budget.max_budget_cents, budget.symbol) }}
                  (balance: {{ formatMoney(budget.balance_cents, budget.symbol) }})
                </div>
              </div>
              <p v-else class="mt-2 text-sm text-slate-500">{{ t.manager.users.no_budgets }}</p>
            </div>
          </section>

          <section v-if="user.seller_profile" class="rounded-3xl border border-line bg-white p-8 shadow-sm">
            <h2 class="text-lg font-bold text-navy">{{ t.manager.users.seller_profile }}</h2>
            <dl class="mt-4 space-y-4">
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                  {{ t.seller.fields.company_name }}
                </dt>
                <dd class="mt-1 text-sm text-navy">
                  {{ user.seller_profile.company_name || t.manager.users.no_company }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                  {{ t.seller.fields.description }}
                </dt>
                <dd class="mt-1 text-sm leading-relaxed text-slate-600">
                  {{ user.seller_profile.description || t.manager.users.no_company }}
                </dd>
              </div>
            </dl>

            <div v-if="user.recent_assets?.length" class="mt-6">
              <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                {{ t.manager.users.recent_assets }}
              </h3>
              <ul class="mt-3 space-y-2">
                <li
                  v-for="asset in user.recent_assets"
                  :key="asset.id"
                  class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-[#fafbfd] px-4 py-3 text-sm"
                >
                  <span class="font-medium text-navy">{{ asset.title }}</span>
                  <span
                    class="rounded-full px-2 py-0.5 text-[11px] font-semibold"
                    :class="asset.is_visible ? 'bg-sky-50 text-sky-700' : 'bg-red-50 text-red-700'"
                  >
                    {{ asset.is_visible ? t.manager.assets.visible : t.manager.assets.hidden }}
                  </span>
                </li>
              </ul>
            </div>
          </section>
        </div>
      </Transition>
    </div>
  </ManagerShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';
import ManagerShell from '../../components/layout/ManagerShell.vue';
import { useI18n } from '../../i18n/locale';
import { formatCompactPriceFromCents } from '../../utils/money';

const props = defineProps({
  userId: {
    type: [String, Number],
    required: true,
  },
});

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const updating = ref(false);
const user = ref(null);
const statusMessage = ref('');

function formatDate(value) {
  if (!value) {
    return '—';
  }

  return new Date(value).toLocaleDateString();
}

function formatMoney(cents, symbol) {
  return formatCompactPriceFromCents(cents, symbol);
}

async function loadUser() {
  loading.value = true;
  loadFailed.value = false;
  statusMessage.value = '';

  try {
    const { data } = await axios.get(`/manager/users/${props.userId}`);
    user.value = data;
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

async function toggleStatus() {
  if (!user.value) {
    return;
  }

  updating.value = true;
  statusMessage.value = '';

  const nextStatus = user.value.status === 'active' ? 'suspended' : 'active';

  try {
    const { data } = await axios.patch(`/manager/users/${props.userId}/status`, {
      status: nextStatus,
    });

    user.value = data;
    statusMessage.value = nextStatus === 'suspended'
      ? t.value.manager.users.blocked_success
      : t.value.manager.users.unblocked_success;
  } catch {
    statusMessage.value = t.value.common.generic_error;
  } finally {
    updating.value = false;
  }
}

onMounted(() => {
  loadUser();
});
</script>
