import { landing, observeReveals, initSiteHeader, pageScroller } from './site.js';

initSiteHeader();
observeReveals(landing);

const contents = document.querySelector('.legal-contents');
if (contents) {
  const links = [...contents.querySelectorAll('a')];
  const sections = links.map(link => document.getElementById(decodeURIComponent(link.hash.slice(1))));
  const desktop = window.matchMedia('(min-width: 1200px)');

  function syncCurrentSection() {
    if (!desktop.matches) return;
    const top = parseFloat(getComputedStyle(contents).top) + 1;
    const current = sections.findLastIndex(section => section.getBoundingClientRect().top <= top);
    const active = links[Math.max(0, current)];
    const previous = contents.querySelector('[aria-current]');
    if (previous === active) return;
    previous?.removeAttribute('aria-current');
    active.setAttribute('aria-current', 'location');
  }

  pageScroller.addEventListener('scroll', syncCurrentSection, { passive: true });
  window.addEventListener('resize', syncCurrentSection);
  window.addEventListener('pageshow', syncCurrentSection);
  document.fonts.ready.then(syncCurrentSection);
  syncCurrentSection();
}
