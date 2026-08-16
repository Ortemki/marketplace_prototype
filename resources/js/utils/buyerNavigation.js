export const BUYER_LISTING_SOURCES = {
  marketplace: 'marketplace',
  recommendations: 'recommendations',
};

const RETURN_PATHS = {
  marketplace: '/buyer',
  recommendations: '/buyer/recommendations',
};

export function buyerAssetUrl(slug, source = BUYER_LISTING_SOURCES.marketplace) {
  const safeSource = RETURN_PATHS[source] ? source : BUYER_LISTING_SOURCES.marketplace;

  return `/buyer/assets/${slug}?from=${safeSource}`;
}

export function resolveBuyerBackNavigation(fromParam) {
  if (fromParam === BUYER_LISTING_SOURCES.recommendations) {
    return RETURN_PATHS.recommendations;
  }

  return RETURN_PATHS.marketplace;
}

export function readListingSourceFromSearch(search = window.location.search) {
  const from = new URLSearchParams(search).get('from');

  return from === BUYER_LISTING_SOURCES.recommendations
    ? BUYER_LISTING_SOURCES.recommendations
    : BUYER_LISTING_SOURCES.marketplace;
}
