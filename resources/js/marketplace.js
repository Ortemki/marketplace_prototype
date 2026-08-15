import './bootstrap';
import { createApp } from 'vue';
import { initI18n } from './i18n/locale';
import BuyerAssetDetailPage from './pages/buyer/BuyerAssetDetailPage.vue';
import BuyerHomePage from './pages/buyer/BuyerHomePage.vue';
import BuyerProfilePage from './pages/buyer/BuyerProfilePage.vue';

initI18n(window.__I18N__);

const el = document.getElementById('marketplace-app');
const marketplace = window.__MARKETPLACE__ ?? {};
const page = marketplace.page ?? 'buyer-home';

const pageComponents = {
  'buyer-home': BuyerHomePage,
  'buyer-profile': BuyerProfilePage,
  'buyer-asset': BuyerAssetDetailPage,
};

if (el) {
  const component = pageComponents[page] ?? BuyerHomePage;
  const assetSlug = marketplace.assetSlug
    ?? window.location.pathname.split('/').filter(Boolean).pop()
    ?? '';
  const props = page === 'buyer-asset' ? { assetSlug } : {};

  createApp(component, props).mount(el);
}
