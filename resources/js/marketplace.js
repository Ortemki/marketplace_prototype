import './bootstrap';
import { createApp } from 'vue';
import LocaleRoot from './components/common/LocaleRoot.vue';
import { initI18n } from './i18n/locale';
import BuyerAssetDetailPage from './pages/buyer/BuyerAssetDetailPage.vue';
import BuyerHomePage from './pages/buyer/BuyerHomePage.vue';
import BuyerMessagesPage from './pages/buyer/BuyerMessagesPage.vue';
import BuyerProfilePage from './pages/buyer/BuyerProfilePage.vue';
import BuyerRecommendationsPage from './pages/buyer/BuyerRecommendationsPage.vue';

initI18n(window.__I18N__);

const el = document.getElementById('marketplace-app');
const marketplace = window.__MARKETPLACE__ ?? {};
const page = marketplace.page ?? 'buyer-home';

const pageComponents = {
  'buyer-home': BuyerHomePage,
  'buyer-profile': BuyerProfilePage,
  'buyer-asset': BuyerAssetDetailPage,
  'buyer-messages': BuyerMessagesPage,
  'buyer-recommendations': BuyerRecommendationsPage,
};

if (el) {
  const component = pageComponents[page] ?? BuyerHomePage;
  const assetSlug = marketplace.assetSlug
    ?? window.location.pathname.split('/').filter(Boolean).pop()
    ?? '';
  const props = page === 'buyer-asset' ? { assetSlug } : {};

  createApp(LocaleRoot, {
    pageComponent: component,
    pageProps: props,
  }).mount(el);
}
