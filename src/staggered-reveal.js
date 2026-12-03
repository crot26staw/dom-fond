const settings = {
  duration: 800,
  stagger: 100,
  distance: 24,
  mobileDistance: 16,
  mobile: '(max-width: 599px)',
  easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
};

// Mark a visual unit with data-reveal. Sections stagger independently, and
// data-reveal-group starts a separate sequence within a section (e.g. a grid).
export function createStaggeredReveal() {
  const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');
  if (!motion.matches || !window.IntersectionObserver || !Element.prototype.animate) return () => {};

  const mobile = window.matchMedia(settings.mobile);
  const registered = new WeakSet();
  const pending = new Set();
  const playing = new Map();
  const pairedTargets = new WeakMap();
  const nextStart = new WeakMap();
  const groupSelector = '[data-reveal-group], section, header, footer, dialog';

  function showImmediately(element) {
    observer.unobserve(element);
    pending.delete(element);
    element.removeAttribute('data-reveal-pending');
    playing.get(element)?.forEach(animation => animation.cancel());
    playing.delete(element);
  }

  const observer = new IntersectionObserver(entries => {
    const visible = entries.filter(entry => entry.isIntersecting && entry.intersectionRatio >= 0.01
      && entry.boundingClientRect.width && entry.boundingClientRect.height && pending.has(entry.target));
    // Use painted positions so responsive grid reordering follows the reader's eye.
    visible.sort((a, b) => {
      const vertical = a.boundingClientRect.top - b.boundingClientRect.top;
      return Math.abs(vertical) > 1 ? vertical : a.boundingClientRect.left - b.boundingClientRect.left;
    });

    const now = document.timeline.currentTime;
    const distance = mobile.matches ? settings.mobileDistance : settings.distance;
    for (const { target } of visible) {
      // Both copies can intersect on the same frame at a sticky scene handoff.
      if (!pending.has(target)) continue;
      const targets = pairedTargets.get(target) ?? [target];
      const group = targets[0].closest(groupSelector) ?? targets[0];
      const start = Math.max(now, nextStart.get(group) ?? now);
      nextStart.set(group, start + settings.stagger);
      const timing = {
        duration: settings.duration,
        delay: start - now,
        easing: settings.easing,
        fill: 'backwards',
      };
      for (const element of targets) {
        showImmediately(element);
        const fade = element.animate([{ opacity: 0 }, {}], timing);
        // Add only the entrance offset to the live transform (scroll, hover, centering).
        const rise = element.animate([
          { transform: `translateY(${distance}px)` },
          { transform: 'translateY(0px)' },
        ], { ...timing, composite: 'add' });
        playing.set(element, [fade, rise]);
        fade.onfinish = () => playing.delete(element);
      }
    }
  }, { threshold: 0.01 });

  function showControl(event) {
    const target = event.target.closest('[data-reveal]');
    // Keep a button under the pointer between pointerdown and click during its entrance.
    if (target && (pending.has(target) || (playing.has(target) && event.target.matches(':focus-visible')))) {
      showImmediately(target);
    }
  }
  document.addEventListener('focusin', showControl);

  motion.addEventListener('change', () => {
    for (const target of pending) showImmediately(target);
    for (const target of playing.keys()) showImmediately(target);
  });

  return function observe(scope, mirror) {
    if (!scope || (mirror && registered.has(scope))) return;
    const targets = [...scope.querySelectorAll('[data-reveal]')];
    if (scope.matches('[data-reveal]')) targets.unshift(scope);
    if (mirror) {
      const pair = [scope, mirror];
      pairedTargets.set(scope, pair);
      pairedTargets.set(mirror, pair);
      targets.push(mirror);
    }
    for (const target of targets) {
      if (registered.has(target) || target.closest('[data-reveal-hold]')) continue;
      if (target.parentElement?.closest('[data-reveal]')) continue;
      registered.add(target);
      if (!motion.matches || target.contains(document.activeElement)) continue;
      target.setAttribute('data-reveal-pending', '');
      pending.add(target);
      observer.observe(target);
    }
  };
}
