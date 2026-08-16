import axios from 'axios';
import { computed, ref } from 'vue';
import { withMinimumDelay } from '../utils/withMinimumDelay';

const locale = ref('en');
const localeChanging = ref(false);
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

export function finishLocaleTransition() {
    localeChanging.value = false;
}

export function useI18n() {
    const t = computed(() => catalogs.value[locale.value] ?? catalogs.value.en);

    async function setLocale(next) {
        if (next !== 'en' && next !== 'de') {
            return;
        }

        if (next === locale.value || localeChanging.value) {
            return;
        }

        localeChanging.value = true;
        locale.value = next;
        applyClientLocale(next);

        try {
            await withMinimumDelay(async () => {
                await axios.post('/locale', { locale: next });
            });
        } catch (error) {
            finishLocaleTransition();
            throw error;
        }
    }

    return { locale, localeChanging, t, setLocale };
}

function applyClientLocale(next) {
    document.documentElement.lang = next;
    axios.defaults.headers.common['Accept-Language'] = next;
}
