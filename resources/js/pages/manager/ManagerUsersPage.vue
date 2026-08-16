<template>
  <ManagerShell active-nav="users">
    <div class="space-y-5">
      <section class="rounded-3xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-6">
          <h1 class="text-3xl font-bold text-navy">{{ t.manager.users.title }}</h1>
          <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ t.manager.users.subtitle }}</p>
        </div>

        <ManagerUserFilters
          :model="filters"
          :filter-options="filterOptions"
          @update-field="updateFilter"
          @reset="resetFilters"
          @search-submit="fetchUsers"
        />
      </section>

      <Transition name="content-panel" mode="out-in">
        <div v-if="loading" key="loading" class="py-16 text-center text-sm text-muted profile-loading-pulse">
          {{ t.manager.users.loading }}
        </div>

        <div v-else-if="loadFailed" key="error" class="rounded-2xl border border-red-100 bg-red-50 px-5 py-6 text-center">
          <p class="text-sm text-red-700">{{ t.manager.users.load_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-red-200 bg-white px-5 py-2 text-sm font-medium text-red-700 transition hover:border-red-300"
            @click="fetchUsers"
          >
            {{ t.manager.actions.retry }}
          </button>
        </div>

        <div v-else key="results" class="space-y-5">
          <p class="text-sm text-slate-600">
            {{ t.manager.users.results_count.replace(':count', pagination.total) }}
          </p>

          <TransitionGroup v-if="users.length" name="asset-list" tag="div" class="space-y-4">
            <ManagerUserCard
              v-for="user in users"
              :key="user.id"
              :user="user"
            />
          </TransitionGroup>

          <div
            v-else
            class="rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center text-sm text-slate-500"
          >
            {{ t.manager.users.no_results }}
          </div>

          <div v-if="pagination.last_page > 1" class="flex flex-wrap items-center justify-center gap-3 pb-8">
            <button
              type="button"
              class="rounded-full border border-line bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50"
              :disabled="pagination.current_page <= 1 || loading"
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
              :disabled="pagination.current_page >= pagination.last_page || loading"
              @click="goToPage(pagination.current_page + 1)"
            >
              {{ t.marketplace.pagination.next }}
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </ManagerShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import ManagerShell from '../../components/layout/ManagerShell.vue';
import ManagerUserCard from '../../components/manager/ManagerUserCard.vue';
import ManagerUserFilters from '../../components/manager/ManagerUserFilters.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();

const loading = ref(true);
const loadFailed = ref(false);
const users = ref([]);
const filterOptions = ref({ roles: [], statuses: [] });
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 12,
  total: 0,
});

const filters = reactive({
  search: '',
  role: null,
  status: null,
});

function updateFilter(field, value) {
  filters[field] = value;
  fetchUsers(1);
}

function resetFilters() {
  filters.search = '';
  filters.role = null;
  filters.status = null;
  fetchUsers(1);
}

function goToPage(page) {
  fetchUsers(page);
}

async function fetchUsers(page = pagination.value.current_page) {
  loading.value = true;
  loadFailed.value = false;

  try {
    const params = {
      page,
      per_page: pagination.value.per_page,
    };

    if (filters.search.trim()) {
      params.search = filters.search.trim();
    }

    if (filters.role) {
      params.role = filters.role;
    }

    if (filters.status) {
      params.status = filters.status;
    }

    const { data } = await axios.get('/manager/users', { params });

    users.value = data.users ?? [];
    pagination.value = data.pagination ?? pagination.value;
    filterOptions.value = data.filter_options ?? filterOptions.value;
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  fetchUsers();
});
</script>
