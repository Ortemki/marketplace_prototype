import axios from 'axios';
import { computed, ref } from 'vue';

const locale = ref('en');
const catalogs = ref({
    en: {},
    de: {},
});

export function initI18n(payload) {
    const initial = payload?.locale === 'de' ? 'de' : 'en';
    const messages = payload?.messages ?? {};

    catalogs.value = {
        en: messages.en ?? {},
        de: messages.de ?? {},
    };
    locale.value = initial;
    applyClientLocale(initial);
}

export function useI18n() {
    const t = computed(() => catalogs.value[locale.value] ?? catalogs.value.en);

    async function setLocale(next) {
        if (next !== 'en' && next !== 'de') {
            return;
        }

        locale.value = next;
        applyClientLocale(next);
        await axios.post('/api/locale', { locale: next });
    }

    return { locale, t, setLocale };
}

function applyClientLocale(next) {
    document.documentElement.lang = next;
    axios.defaults.headers.common['Accept-Language'] = next;
}
