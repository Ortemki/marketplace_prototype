<template>
  <section class="flex min-h-[560px] flex-1 flex-col bg-white">
    <div v-if="!conversation" class="flex flex-1 flex-col items-center justify-center px-6 text-center">
      <p class="text-lg font-semibold text-navy">{{ t.buyer.conversations.select_chat }}</p>
      <p class="mt-2 max-w-sm text-sm text-slate-600">{{ t.buyer.conversations.select_chat_hint }}</p>
    </div>

    <template v-else>
      <header class="border-b border-line px-5 py-4">
        <p class="text-base font-semibold text-navy">{{ sellerLabel }}</p>
        <p class="mt-1 text-sm text-slate-500">{{ conversation.asset.title }}</p>
      </header>

      <div
        ref="scrollContainer"
        class="relative flex-1 overflow-y-auto px-4 py-4"
        @scroll="onScroll"
      >
        <div
          v-if="loadingOlder"
          class="sticky top-0 z-10 mb-3 flex justify-center py-2"
        >
          <div class="flex items-center gap-2 rounded-full bg-white/95 px-4 py-2 text-xs text-slate-500 shadow-sm">
            <span class="inline-block h-3 w-3 animate-spin rounded-full border-2 border-brand/30 border-t-brand" />
            {{ t.buyer.conversations.loading_older }}
          </div>
        </div>

        <div v-if="loadingThread" class="flex h-full items-center justify-center text-sm text-muted">
          {{ t.buyer.conversations.loading_thread }}
        </div>

        <div v-else-if="threadFailed" class="flex h-full flex-col items-center justify-center gap-3 text-center">
          <p class="text-sm text-red-600">{{ t.buyer.conversations.thread_error }}</p>
          <button
            type="button"
            class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
            @click="reloadThread"
          >
            {{ t.buyer.actions.retry }}
          </button>
        </div>

        <div v-else-if="messages.length === 0" class="flex h-full items-center justify-center text-sm text-slate-500">
          {{ t.buyer.conversations.no_messages }}
        </div>

        <div v-else class="flex flex-col gap-3">
          <div
            v-for="message in messages"
            :key="message.id"
            class="message-enter flex max-w-[80%] flex-col"
            :class="message.is_mine ? 'ml-auto items-end' : 'mr-auto items-start'"
          >
            <div
              class="rounded-2xl px-4 py-2.5 text-sm leading-6 shadow-sm"
              :class="message.is_mine
                ? 'rounded-br-md bg-brand text-white'
                : 'rounded-bl-md border border-line bg-[#fafbfd] text-slate-800'"
            >
              {{ message.content }}
            </div>
            <time class="mt-1 px-1 text-[10px] text-slate-400">
              {{ formatMessageTime(message.created_at) }}
            </time>
          </div>
        </div>
      </div>

      <form class="border-t border-line px-4 py-4" @submit.prevent="sendMessage">
        <div class="flex items-end gap-3">
          <textarea
            v-model.trim="draft"
            rows="2"
            class="min-h-[44px] flex-1 resize-none rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
            :placeholder="t.buyer.conversations.compose_placeholder"
            :disabled="sending"
          />
          <button
            type="submit"
            class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="sending || draft.length < 10"
          >
            {{ sending ? t.buyer.conversations.sending : t.buyer.conversations.send }}
          </button>
        </div>
        <p v-if="sendError" class="mt-2 text-xs text-red-600">{{ sendError }}</p>
      </form>
    </template>
  </section>
</template>

<script setup>
import axios from 'axios';
import { computed, nextTick, ref, watch } from 'vue';
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  conversation: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['message-sent']);

const { t } = useI18n();

const scrollContainer = ref(null);
const messages = ref([]);
const hasMore = ref(false);
const loadingThread = ref(false);
const loadingOlder = ref(false);
const threadFailed = ref(false);
const scrollLoadLocked = ref(false);
const draft = ref('');
const sending = ref(false);
const sendError = ref('');

const sellerLabel = computed(() => {
  if (!props.conversation) {
    return '';
  }

  return props.conversation.seller?.company_name
    || props.conversation.seller?.name
    || '—';
});

function formatMessageTime(value) {
  if (!value) {
    return '';
  }

  return new Intl.DateTimeFormat(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short',
  }).format(new Date(value));
}

function threadUrl() {
  if (!props.conversation) {
    return '';
  }

  return `/buyer/conversations/${props.conversation.seller_id}/${props.conversation.asset.id}/messages`;
}

async function scrollToBottom() {
  await nextTick();

  const container = scrollContainer.value;

  if (container) {
    container.scrollTop = container.scrollHeight;
  }
}

async function loadThread(initial = true) {
  if (!props.conversation) {
    return;
  }

  if (initial) {
    loadingThread.value = true;
    threadFailed.value = false;
    messages.value = [];
    hasMore.value = false;
  }

  try {
    const { data } = await axios.get(threadUrl(), { params: { limit: 50 } });
    messages.value = data.messages ?? [];
    hasMore.value = data.pagination?.has_more ?? false;

    if (initial) {
      await scrollToBottom();
    }
  } catch {
    if (initial) {
      threadFailed.value = true;
    }
  } finally {
    if (initial) {
      loadingThread.value = false;
    }
  }
}

async function reloadThread() {
  await loadThread(true);
}

async function loadOlderMessages() {
  if (!props.conversation || !hasMore.value || loadingOlder.value || loadingThread.value) {
    return;
  }

  const oldestId = messages.value[0]?.id;

  if (!oldestId) {
    return;
  }

  loadingOlder.value = true;
  scrollLoadLocked.value = true;

  const container = scrollContainer.value;
  const previousScrollHeight = container?.scrollHeight ?? 0;

  try {
    const { data } = await axios.get(threadUrl(), {
      params: {
        before_id: oldestId,
        limit: 50,
      },
    });

    const olderMessages = data.messages ?? [];

    if (olderMessages.length > 0) {
      messages.value = [...olderMessages, ...messages.value];
    }

    hasMore.value = data.pagination?.has_more ?? false;

    await nextTick();

    if (container) {
      container.scrollTop = container.scrollHeight - previousScrollHeight;
    }
  } finally {
    loadingOlder.value = false;

    window.setTimeout(() => {
      scrollLoadLocked.value = false;
    }, 150);
  }
}

function onScroll() {
  const container = scrollContainer.value;

  if (!container || scrollLoadLocked.value || loadingOlder.value || !hasMore.value) {
    return;
  }

  if (container.scrollTop < 96) {
    loadOlderMessages();
  }
}

async function sendMessage() {
  if (!props.conversation || draft.value.length < 10) {
    return;
  }

  sending.value = true;
  sendError.value = '';

  try {
    const { data } = await axios.post('/buyer/messages', {
      asset_slug: props.conversation.asset.slug,
      content: draft.value,
    });

    messages.value = [...messages.value, data];
    draft.value = '';
    emit('message-sent', {
      conversation: props.conversation,
      message: data,
    });

    await scrollToBottom();
  } catch (error) {
    sendError.value = error.response?.data?.message ?? t.value.common.generic_error;
  } finally {
    sending.value = false;
  }
}

watch(
  () => props.conversation,
  (conversation) => {
    draft.value = '';
    sendError.value = '';

    if (conversation) {
      loadThread(true);
    } else {
      messages.value = [];
    }
  },
  { immediate: true },
);
</script>

<style scoped>
.message-enter {
  animation: messageFadeIn 0.28s ease-out both;
}

@keyframes messageFadeIn {
  from {
    opacity: 0;
    transform: translateY(6px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
