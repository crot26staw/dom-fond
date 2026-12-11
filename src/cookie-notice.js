import markup from './partials/cookie-notice.html?raw';

const storageKey = 'dom-fond:cookie-preferences';
const week = 7 * 24 * 60 * 60 * 1000;

export function initCookieNotice() {
  document.body.insertAdjacentHTML('beforeend', markup);
  const notice = document.querySelector('.cookie-notice');
  const settings = notice.querySelector('#cookie-settings');
  const toggles = notice.querySelectorAll('[aria-controls="cookie-settings"]');
  const settingsButton = notice.querySelector('.cookie-settings-button');
  const actions = notice.querySelector('.cookie-actions');
  const analytics = notice.querySelector('[name="analytics"]');
  const marketing = notice.querySelector('[name="marketing"]');
  const details = settings.querySelectorAll('details');
  const more = notice.querySelector('[data-cookie-policy]');
  const policy = document.querySelector('.landing-footer [data-privacy-policy]');
  if (policy) more.href = policy.href;
  else more.hidden = true;

  function setExpanded(expanded) {
    actions.hidden = expanded;
    settings.hidden = !expanded;
    for (const toggle of toggles) toggle.setAttribute('aria-expanded', String(expanded));
    if (expanded) {
      details.forEach((item, index) => {
        item.open = index === 0 && !window.matchMedia('(max-width: 599px)').matches;
      });
    }
  }

  for (const toggle of toggles) {
    toggle.addEventListener('click', () => {
      setExpanded(settings.hidden);
      if (toggle === settingsButton) notice.querySelector('#cookie-title button').focus();
    });
  }
  notice.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !settings.hidden) {
      setExpanded(false);
      settingsButton.focus();
    }
  });

  let fallbackExpiry = 0;
  let timer;
  function syncVisibility() {
    clearTimeout(timer);
    let expiresAt = fallbackExpiry;
    try {
      const saved = JSON.parse(localStorage.getItem(storageKey));
      if (Number.isSafeInteger(saved?.expiresAt)) expiresAt = Math.max(expiresAt, saved.expiresAt);
    } catch { /* Keep the current visit usable when storage is unavailable. */ }

    const remaining = expiresAt - Date.now();
    if (remaining > 0) {
      notice.hidden = true;
      timer = setTimeout(syncVisibility, Math.min(remaining, week));
    } else if (notice.hidden) {
      setExpanded(false);
      analytics.checked = marketing.checked = true;
      notice.hidden = false;
    }
  }

  function accept(customize) {
    const preferences = {
      expiresAt: Date.now() + week,
      analytics: !customize || analytics.checked,
      marketing: !customize || marketing.checked,
    };
    try {
      localStorage.setItem(storageKey, JSON.stringify(preferences));
    } catch {
      fallbackExpiry = preferences.expiresAt;
    }
    syncVisibility();
  }

  notice.querySelector('[data-cookie-accept]').addEventListener('click', () => accept(false));
  notice.querySelector('.cookie-save').addEventListener('click', () => accept(true));
  window.addEventListener('storage', event => {
    if (event.key === storageKey || event.key === null) syncVisibility();
  });
  window.addEventListener('pageshow', syncVisibility);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) syncVisibility();
  });
  syncVisibility();
}
