import './bootstrap';
import { createApp } from 'vue';
import LocaleRoot from './components/common/LocaleRoot.vue';
import { initI18n } from './i18n/locale';
import AuthPage from './pages/AuthPage.vue';

initI18n(window.__I18N__);

const el = document.getElementById('auth-app');

if (el) {
    createApp(LocaleRoot, {
        pageComponent: AuthPage,
        pageProps: {
            initialMode: el.dataset.mode === 'login' ? 'login' : 'register',
        },
    }).mount(el);
}

