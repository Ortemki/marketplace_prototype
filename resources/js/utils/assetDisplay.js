/**
 * Country code to flag emoji for listing cards.
 */
export function countryFlag(code) {
  if (!code || String(code).length !== 2) {
    return '🏳️';
  }

  const upper = String(code).toUpperCase();

  if (!/^[A-Z]{2}$/.test(upper)) {
    return '🏳️';
  }

  try {
    return String.fromCodePoint(
      ...upper.split('').map((char) => 0x1f1e6 + char.charCodeAt(0) - 65),
    );
  } catch {
    return '🏳️';
  }
}

export function licenseAbbreviation(name) {
  if (!name) {
    return '—';
  }

  const words = String(name).trim().split(/\s+/);

  if (words.length === 1) {
    return words[0].slice(0, 3).toUpperCase();
  }

  return words.map((word) => word[0]?.toUpperCase() ?? '').join('');
}

export function formatListingDate(value) {
  if (!value) {
    return '—';
  }

  return new Date(value).toLocaleDateString(undefined, {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
}

export function truncateText(text, maxLength = 28) {
  if (!text || text.length <= maxLength) {
    return text ?? '';
  }

  return `${text.slice(0, maxLength).trim()}…`;
}
