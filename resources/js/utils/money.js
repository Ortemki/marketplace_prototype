/**
 * Backend stores money in cents. UI works in whole major currency units.
 */

export function formatMajorUnits(value) {
  if (value == null || value === '') {
    return '';
  }

  const digits = String(value).replace(/\D/g, '');

  if (digits === '') {
    return '';
  }

  return digits.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

export function parseFormattedMajorUnits(value) {
  if (value == null || value === '') {
    return null;
  }

  const digits = String(value).replace(/\s/g, '');

  if (digits === '') {
    return null;
  }

  return Number(digits);
}

export function centsToDisplayAmount(cents) {
  if (cents == null) {
    return '';
  }

  return formatMajorUnits(Math.floor(Number(cents) / 100));
}

export function displayAmountToCents(displayValue) {
  const majorUnits = parseFormattedMajorUnits(displayValue);

  if (majorUnits == null) {
    return null;
  }

  return majorUnits * 100;
}

export function formatPriceFromCents(cents, symbol = '', code = '') {
  const amount = centsToDisplayAmount(cents);

  if (!amount) {
    return '';
  }

  if (symbol) {
    return `${symbol} ${amount}`;
  }

  if (code) {
    return `${amount} ${code}`;
  }

  return amount;
}

export function formatCompactPriceFromCents(cents, symbol = '€') {
  const major = Number(cents) / 100;

  if (!Number.isFinite(major) || major <= 0) {
    return `${symbol}0`;
  }

  if (major >= 1_000_000_000) {
    return `${symbol}${trimTrailingZero(major / 1_000_000_000)}B`;
  }

  if (major >= 1_000_000) {
    return `${symbol}${trimTrailingZero(major / 1_000_000)}M`;
  }

  if (major >= 1_000) {
    return `${symbol}${trimTrailingZero(major / 1_000)}K`;
  }

  return `${symbol}${Math.round(major)}`;
}

function trimTrailingZero(value) {
  return Number(value.toFixed(1)).toString();
}

export function formatBudgetInput(event) {
  const input = event.target;
  const caretFromEnd = input.value.length - input.selectionStart;

  input.value = formatMajorUnits(input.value);

  const nextCaret = Math.max(0, input.value.length - caretFromEnd);
  input.setSelectionRange(nextCaret, nextCaret);
}
