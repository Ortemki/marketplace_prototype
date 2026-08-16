import './bootstrap';
import { createApp } from 'vue';
import LocaleRoot from './components/common/LocaleRoot.vue';
import { initI18n } from './i18n/locale';
import AccountSuspendedPage from './pages/AccountSuspendedPage.vue';

initI18n(window.__I18N__);

const el = document.getElementById('suspended-app');

if (el) {
  createApp(LocaleRoot, {
    pageComponent: AccountSuspendedPage,
    pageProps: {},
  }).mount(el);
}
