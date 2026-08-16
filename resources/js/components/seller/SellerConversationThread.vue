<template>
  <section class="flex min-h-[420px] flex-1 flex-col">
    <div v-if="!conversation" class="flex flex-1 flex-col items-center justify-center gap-2 p-8 text-center">
      <h2 class="text-lg font-semibold text-navy">{{ t.seller.conversations.select_chat }}</h2>
      <p class="max-w-sm text-sm text-slate-600">{{ t.seller.conversations.select_chat_hint }}</p>
    </div>

    <template v-else>
      <div class="border-b border-line px-5 py-4">
        <h2 class="text-base font-semibold text-navy">{{ conversation.buyer.name }}</h2>
        <p class="mt-1 text-xs text-slate-500">
          {{ conversation.asset?.title ?? t.seller.conversations.general_inquiry }}
        </p>
      </div>

      <div ref="scrollContainer" class="flex-1 overflow-y-auto px-5 py-4">
        <div v-if="loading" class="py-10 text-center text-sm text-muted profile-loading-pulse">
          {{ t.seller.conversations.loading_thread }}
        </div>

        <div v-else-if="loadFailed" class="py-10 text-center">
          <p class="text-sm text-red-600">{{ t.seller.conversations.thread_error }}</p>
          <button
            type="button"
            class="mt-4 rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
            @click="loadThread"
          >
            {{ t.seller.actions.retry }}
          </button>
        </div>

        <template v-else>
          <div v-if="hasMore" class="mb-4 text-center">
            <button
              type="button"
              class="rounded-full border border-line px-4 py-2 text-xs font-medium text-slate-600 transition hover:border-brand hover:text-brand disabled:opacity-60"
              :disabled="loadingOlder"
              @click="loadOlder"
            >
              {{ loadingOlder ? t.seller.conversations.loading_older : t.marketplace.pagination.previous }}
            </button>
          </div>

          <div v-if="!messages.length" class="py-10 text-center text-sm text-slate-500">
            {{ t.seller.conversations.no_messages }}
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="message in messages"
              :key="message.id"
              class="flex"
              :class="message.is_mine ? 'justify-end' : 'justify-start'"
            >
              <div
                class="max-w-[80%] rounded-2xl px-4 py-3 text-sm"
                :class="message.is_mine ? 'bg-brand text-white' : 'border border-line bg-[#fafbfd] text-slate-700'"
              >
                <p class="whitespace-pre-wrap">{{ message.content }}</p>
                <p class="mt-2 text-[10px] opacity-70">{{ formatTime(message.created_at) }}</p>
              </div>
            </div>
          </div>
        </template>
      </div>

      <form class="border-t border-line px-5 py-4" @submit.prevent="sendMessage">
        <div class="flex gap-3">
          <textarea
            v-model.trim="draft"
            rows="2"
            class="min-h-[44px] flex-1 resize-none rounded-2xl border border-line px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/15"
            :placeholder="t.seller.conversations.compose_placeholder"
            :disabled="sending"
          />
          <button
            type="submit"
            class="self-end rounded-full bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="sending || draft.length < 10"
          >
            {{ sending ? t.seller.conversations.sending : t.seller.conversations.send }}
          </button>
        </div>
        <p v-if="sendError" class="mt-2 text-xs text-red-600">{{ sendError }}</p>
      </form>
    </template>
  </section>
</template>

<script setup>
import axios from 'axios';
import { nextTick, ref, watch } from 'vue';
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  conversation: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['message-sent']);

const { t } = useI18n();

const messages = ref([]);
const loading = ref(false);
const loadFailed = ref(false);
const loadingOlder = ref(false);
const hasMore = ref(false);
const nextCursor = ref(null);
const draft = ref('');
const sending = ref(false);
const sendError = ref('');
const scrollContainer = ref(null);

function assetRouteKey(conversation) {
  return conversation.asset?.id ?? 0;
}

function formatTime(value) {
  return new Date(value).toLocaleString();
}

async function loadThread() {
  if (!props.conversation) {
    return;
  }

  loading.value = true;
  loadFailed.value = false;
  messages.value = [];
  hasMore.value = false;
  nextCursor.value = null;

  try {
    const { data } = await axios.get(
      `/seller/conversations/${props.conversation.buyer_id}/${assetRouteKey(props.conversation)}/messages`,
    );

    messages.value = data.messages ?? [];
    hasMore.value = data.pagination?.has_more ?? false;
    nextCursor.value = data.pagination?.next_cursor ?? null;
    await nextTick();
    scrollToBottom();
  } catch {
    loadFailed.value = true;
  } finally {
    loading.value = false;
  }
}

async function loadOlder() {
  if (!props.conversation || !hasMore.value || nextCursor.value === null) {
    return;
  }

  loadingOlder.value = true;

  try {
    const { data } = await axios.get(
      `/seller/conversations/${props.conversation.buyer_id}/${assetRouteKey(props.conversation)}/messages`,
      { params: { before_id: nextCursor.value } },
    );

    messages.value = [...(data.messages ?? []), ...messages.value];
    hasMore.value = data.pagination?.has_more ?? false;
    nextCursor.value = data.pagination?.next_cursor ?? null;
  } catch {
    sendError.value = t.value.seller.conversations.thread_error;
  } finally {
    loadingOlder.value = false;
  }
}

async function sendMessage() {
  if (!props.conversation || draft.value.length < 10) {
    return;
  }

  sending.value = true;
  sendError.value = '';

  try {
    const { data } = await axios.post('/seller/messages', {
      buyer_id: props.conversation.buyer_id,
      content: draft.value,
      asset_id: props.conversation.asset?.id ?? null,
    });

    messages.value = [...messages.value, data];
    emit('message-sent', {
      conversation: props.conversation,
      message: data,
    });
    draft.value = '';
    await nextTick();
    scrollToBottom();
  } catch (error) {
    sendError.value = error.response?.data?.message ?? t.value.common.generic_error;
  } finally {
    sending.value = false;
  }
}

function scrollToBottom() {
  if (scrollContainer.value) {
    scrollContainer.value.scrollTop = scrollContainer.value.scrollHeight;
  }
}

watch(
  () => props.conversation,
  (conversation) => {
    draft.value = '';
    sendError.value = '';

    if (conversation) {
      loadThread();
    } else {
      messages.value = [];
    }
  },
  { immediate: true },
);
</script>
