document.addEventListener('DOMContentLoaded', function () {
  const banner = document.querySelector('[data-popup-banner]');
  if (!banner) return;

  if (document.cookie.split(';').some(function (cookie) {
    return cookie.trim() === 'okko_popup_banner_seen=1';
  })) {
    banner.remove();
    return;
  }

  const dialog = banner.querySelector('[role="dialog"]');
  const previousFocus = document.activeElement;
  const secure = location.protocol === 'https:' ? '; Secure' : '';

  document.cookie = 'okko_popup_banner_seen=1; path=/; SameSite=Lax' + secure;
  banner.hidden = false;
  document.documentElement.classList.add('popup-banner-open');
  dialog.focus({ preventScroll: true });

  function closeBanner() {
    banner.hidden = true;
    document.documentElement.classList.remove('popup-banner-open');
    document.removeEventListener('keydown', onKeydown);
    if (previousFocus && previousFocus.isConnected && typeof previousFocus.focus === 'function') {
      previousFocus.focus();
    }
  }

  function onKeydown(event) {
    if (event.key === 'Escape') {
      event.preventDefault();
      closeBanner();
    } else if (event.key === 'Tab') {
      const focusable = Array.from(dialog.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')).filter(function (element) {
        return element.getClientRects().length > 0;
      });
      const first = focusable[0];
      const last = focusable[focusable.length - 1];

      if (!first) {
        event.preventDefault();
      } else if (!dialog.contains(document.activeElement) || (event.shiftKey && (document.activeElement === first || document.activeElement === dialog))) {
        event.preventDefault();
        (event.shiftKey ? last : first).focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  }

  banner.querySelectorAll('[data-popup-banner-close]').forEach(function (element) {
    element.addEventListener('click', closeBanner);
  });
  document.addEventListener('keydown', onKeydown);
});