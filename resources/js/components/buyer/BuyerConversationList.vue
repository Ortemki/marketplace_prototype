<template>
  <aside class="flex h-full w-full flex-col border-r border-line bg-[#fafbfd] md:w-[300px] md:shrink-0">
    <div class="border-b border-line px-4 py-4">
      <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
        {{ t.buyer.conversations.title }}
      </h2>
    </div>

    <div v-if="loading" class="flex flex-1 items-center justify-center px-4 text-sm text-muted">
      {{ t.buyer.conversations.loading }}
    </div>

    <div v-else-if="loadFailed" class="flex flex-1 flex-col items-center justify-center gap-3 px-4 text-center">
      <p class="text-sm text-red-600">{{ t.buyer.conversations.load_error }}</p>
      <button
        type="button"
        class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
        @click="$emit('retry')"
      >
        {{ t.buyer.actions.retry }}
      </button>
    </div>

    <div v-else-if="conversations.length === 0" class="flex flex-1 items-center justify-center px-4 text-center text-sm text-slate-600">
      {{ t.buyer.conversations.empty }}
    </div>

    <ul v-else class="flex-1 overflow-y-auto">
      <li v-for="conversation in conversations" :key="conversationKey(conversation)">
        <button
          type="button"
          class="flex w-full flex-col gap-1 border-b border-line px-4 py-4 text-left transition hover:bg-white"
          :class="isSelected(conversation) ? 'bg-white shadow-[inset_3px_0_0_0_var(--color-brand)]' : ''"
          @click="$emit('select', conversation)"
        >
          <div class="flex items-start justify-between gap-2">
            <span class="truncate text-sm font-semibold text-navy">{{ sellerLabel(conversation) }}</span>
            <time class="shrink-0 text-[10px] text-slate-400">{{ formatShortTime(conversation.last_message.created_at) }}</time>
          </div>
          <span class="truncate text-xs text-slate-500">{{ conversation.asset.title }}</span>
          <span
            class="truncate text-xs"
            :class="conversation.last_message.is_mine ? 'text-slate-500' : 'text-slate-700'"
          >
            <template v-if="conversation.last_message.is_mine">{{ t.buyer.conversations.you_prefix }}: </template>{{ conversation.last_message.preview }}
          </span>
        </button>
      </li>
    </ul>
  </aside>
</template>

<script setup>
import { useI18n } from '../../i18n/locale';

const props = defineProps({
  conversations: {
    type: Array,
    default: () => [],
  },
  loading: {
    type: Boolean,
    default: false,
  },
  loadFailed: {
    type: Boolean,
    default: false,
  },
  selectedConversation: {
    type: Object,
    default: null,
  },
});

defineEmits(['select', 'retry']);

const { t } = useI18n();

function conversationKey(conversation) {
  return `${conversation.seller_id}-${conversation.asset.id}`;
}

function isSelected(conversation) {
  if (!props.selectedConversation) {
    return false;
  }

  return conversationKey(conversation) === conversationKey(props.selectedConversation);
}

function sellerLabel(conversation) {
  return conversation.seller?.company_name || conversation.seller?.name || '—';
}

function formatShortTime(value) {
  if (!value) {
    return '';
  }

  return new Intl.DateTimeFormat(undefined, {
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(new Date(value));
}
</script>
