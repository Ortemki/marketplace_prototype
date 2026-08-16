import './bootstrap';
import { createApp } from 'vue';
import LocaleRoot from './components/common/LocaleRoot.vue';
import { initI18n } from './i18n/locale';
import BuyerAssetDetailPage from './pages/buyer/BuyerAssetDetailPage.vue';
import BuyerHomePage from './pages/buyer/BuyerHomePage.vue';
import BuyerMessagesPage from './pages/buyer/BuyerMessagesPage.vue';
import BuyerProfilePage from './pages/buyer/BuyerProfilePage.vue';
import BuyerRecommendationsPage from './pages/buyer/BuyerRecommendationsPage.vue';
import SellerHomePage from './pages/seller/SellerHomePage.vue';
import SellerBuyersPage from './pages/seller/SellerBuyersPage.vue';
import SellerMessagesPage from './pages/seller/SellerMessagesPage.vue';
import ManagerHomePage from './pages/manager/ManagerHomePage.vue';
import ManagerUsersPage from './pages/manager/ManagerUsersPage.vue';
import ManagerUserDetailPage from './pages/manager/ManagerUserDetailPage.vue';
import ManagerAssetsPage from './pages/manager/ManagerAssetsPage.vue';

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
  'seller-home': SellerHomePage,
  'seller-buyers': SellerBuyersPage,
  'seller-messages': SellerMessagesPage,
  'manager-home': ManagerHomePage,
  'manager-users': ManagerUsersPage,
  'manager-user': ManagerUserDetailPage,
  'manager-assets': ManagerAssetsPage,
};

if (el) {
  const component = pageComponents[page] ?? BuyerHomePage;
  const assetSlug = marketplace.assetSlug
    ?? window.location.pathname.split('/').filter(Boolean).pop()
    ?? '';
  const props = page === 'buyer-asset'
    ? { assetSlug }
    : page === 'manager-user'
      ? { userId: marketplace.userId }
      : {};

  createApp(LocaleRoot, {
    pageComponent: component,
    pageProps: props,
  }).mount(el);
}
