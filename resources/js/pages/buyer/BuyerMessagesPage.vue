<template>
  <MarketplaceShell active-nav="messages">
    <section class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
      <div class="border-b border-line px-6 py-5">
        <h1 class="text-2xl font-bold text-navy">{{ t.buyer.conversations.title }}</h1>
        <p class="mt-1 text-sm text-slate-600">{{ t.buyer.conversations.subtitle }}</p>
      </div>

      <div class="flex h-[min(72vh,720px)] flex-col md:flex-row">
        <BuyerConversationList
          :conversations="conversations"
          :loading="loadingConversations"
          :load-failed="conversationsFailed"
          :selected-conversation="selectedConversation"
          @select="selectConversation"
          @retry="loadConversations"
        />

        <BuyerConversationThread
          :conversation="selectedConversation"
          @message-sent="onMessageSent"
        />
      </div>
    </section>
  </MarketplaceShell>
</template>

<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';
import BuyerConversationList from '../../components/buyer/BuyerConversationList.vue';
import BuyerConversationThread from '../../components/buyer/BuyerConversationThread.vue';
import MarketplaceShell from '../../components/layout/MarketplaceShell.vue';
import { useI18n } from '../../i18n/locale';

const { t } = useI18n();

const conversations = ref([]);
const selectedConversation = ref(null);
const loadingConversations = ref(true);
const conversationsFailed = ref(false);

function conversationKey(conversation) {
  return `${conversation.seller_id}-${conversation.asset.id}`;
}

function selectConversation(conversation) {
  selectedConversation.value = conversation;
}

function updateConversationPreview(conversation, content, createdAt, isMine = true) {
  const key = conversationKey(conversation);
  const index = conversations.value.findIndex((item) => conversationKey(item) === key);

  if (index === -1) {
    return;
  }

  conversations.value[index] = {
    ...conversations.value[index],
    last_message: {
      preview: content.length > 120 ? `${content.slice(0, 117)}…` : content,
      created_at: createdAt,
      is_mine: isMine,
    },
  };

  conversations.value = [...conversations.value].sort(
    (left, right) => new Date(right.last_message.created_at) - new Date(left.last_message.created_at),
  );
}

function onMessageSent({ conversation, message }) {
  updateConversationPreview(
    conversation,
    message.content,
    message.created_at,
    true,
  );
}

async function loadConversations() {
  loadingConversations.value = true;
  conversationsFailed.value = false;

  try {
    const { data } = await axios.get('/buyer/conversations');
    conversations.value = Array.isArray(data) ? data : [];

    if (selectedConversation.value) {
      const key = conversationKey(selectedConversation.value);
      selectedConversation.value = conversations.value.find((item) => conversationKey(item) === key) ?? null;
    } else if (conversations.value.length === 1) {
      selectedConversation.value = conversations.value[0];
    }
  } catch {
    conversationsFailed.value = true;
  } finally {
    loadingConversations.value = false;
  }
}

onMounted(() => {
  loadConversations();
});
</script>
