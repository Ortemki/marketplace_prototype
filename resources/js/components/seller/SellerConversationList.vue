<template>
  <aside class="flex w-full flex-col border-b border-line md:w-[320px] md:border-b-0 md:border-r">
    <div v-if="loading" class="flex flex-1 items-center justify-center p-6 text-sm text-muted profile-loading-pulse">
      {{ t.seller.conversations.loading }}
    </div>

    <div v-else-if="loadFailed" class="flex flex-1 flex-col items-center justify-center gap-4 p-6 text-center">
      <p class="text-sm text-red-600">{{ t.seller.conversations.load_error }}</p>
      <button
        type="button"
        class="rounded-full border border-line px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand hover:text-brand"
        @click="$emit('retry')"
      >
        {{ t.seller.actions.retry }}
      </button>
    </div>

    <div v-else-if="!conversations.length" class="flex flex-1 flex-col items-center justify-center gap-4 p-6 text-center">
      <p class="text-sm text-slate-600">{{ t.seller.conversations.empty }}</p>
      <a
        href="/seller/buyers"
        class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90"
      >
        {{ t.seller.conversations.browse_buyers }}
      </a>
    </div>

    <div v-else class="overflow-y-auto">
      <button
        v-for="conversation in conversations"
        :key="conversationKey(conversation)"
        type="button"
        class="w-full border-b border-line px-4 py-4 text-left transition hover:bg-[#fafbfd]"
        :class="{ 'bg-brand/5': isSelected(conversation) }"
        @click="$emit('select', conversation)"
      >
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-navy">{{ conversation.buyer.name }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">
              {{ conversation.asset?.title ?? t.seller.conversations.general_inquiry }}
            </p>
          </div>
          <span v-if="conversation.last_message.is_mine" class="shrink-0 text-[10px] font-semibold uppercase text-brand">
            {{ t.seller.conversations.you_prefix }}
          </span>
        </div>
        <p class="mt-2 line-clamp-2 text-xs text-slate-600">{{ conversation.last_message.preview }}</p>
      </button>
    </div>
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
  return `${conversation.buyer_id}-${conversation.asset?.id ?? 0}`;
}

function isSelected(conversation) {
  if (!props.selectedConversation) {
    return false;
  }

  return conversationKey(conversation) === conversationKey(props.selectedConversation);
}
</script>
