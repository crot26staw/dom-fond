import 'lenis/dist/lenis.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { createStaggeredReveal } from './staggered-reveal.js';
import { initCookieNotice } from './cookie-notice.js';
import storyVideoUrl from './assets/stories-video.mp4?url';

export const landing = document.querySelector('[data-landing]');
const page = landing?.closest('.page-scroll');
const viewport = page?.parentElement;
// CSS selects the scroller before the first swipe. Keep it when input devices change.
if (viewport) viewport.style.display = getComputedStyle(viewport).display;
export const pageScroller = viewport?.style.display === 'block' ? page : window;

if (pageScroller !== window) {
  // Browsers restore window scrolling on history navigation, but can reset a nested scroller.
  const scrollKey = () => 'dom-scroll:' + (window.navigation?.currentEntry?.key || location.href);
  window.addEventListener('pagehide', () => {
    try { sessionStorage.setItem(scrollKey(), String(page.scrollTop)); } catch { /* Storage is optional. */ }
  });
  window.addEventListener('pageshow', event => {
    const type = performance.getEntriesByType('navigation')[0]?.type;
    if (event.persisted || (type !== 'back_forward' && type !== 'reload')) return;
    try {
      const saved = sessionStorage.getItem(scrollKey());
      if (saved !== null) page.scrollTop = Number(saved);
    } catch { /* Keep the browser's position if storage is unavailable. */ }
  });
}
export const observeReveals = createStaggeredReveal();

// Covered scenes have viewport geometry before the visitor can actually see them.
export function holdReveals(scope, hold) {
  if (scope.hasAttribute('data-reveal-hold') === hold) return;
  scope.toggleAttribute('data-reveal-hold', hold);
  if (!hold) observeReveals(scope);
}

function initBackgroundMusic(landing) {
  const music = landing?.querySelector('#background-music');
  if (!music) return;

  const buttons = landing.querySelectorAll('button[aria-controls="background-music"]');
  const volume = 0.2;
  music.volume = volume;
  let context;

  function syncButtons() {
    const playing = !music.paused && !music.ended && !music.error;
    for (const button of buttons) {
      button.setAttribute('aria-pressed', String(playing));
      button.title = playing ? 'Приостановить музыку' : 'Включить музыку';
    }
  }

  async function toggleMusic() {
    if (!music.paused && !music.error) {
      music.pause();
      return;
    }

    try {
      if (music.error) music.load();
      // Use a gain node on devices that keep media element volume fixed at 1.
      if (music.volume !== volume && !context) {
        context = new AudioContext();
        const gain = context.createGain();
        gain.gain.value = volume;
        context.createMediaElementSource(music).connect(gain).connect(context.destination);
      }
      await Promise.all([context?.resume(), music.play()]);
    } catch (error) {
      if (error.name !== 'AbortError') music.pause();
      syncButtons();
    }
  }

  for (const event of ['playing', 'pause', 'ended', 'error']) {
    music.addEventListener(event, syncButtons);
  }
  for (const button of buttons) button.addEventListener('click', toggleMusic);
  syncButtons();
}

export function initSiteHeader(initIntro) {
  const header = landing?.querySelector('.landing-header');
  const opening = landing?.querySelector('.hero, .legal-heading');
  if (!header || !opening) return;

  const intro = opening.querySelector('[data-hero-intro]');
  const nextSection = opening.nextElementSibling;
  function syncHeader() {
    const overOpening = nextSection.getBoundingClientRect().top >= 1;
    if (!overOpening) holdReveals(header, false);
    header.toggleAttribute('data-filled-nav', !overOpening);
    header.inert = overOpening && !!intro?.hasAttribute('data-intro-active');
  }

  initIntro?.(intro, syncHeader);
  syncHeader();
  pageScroller.addEventListener('scroll', syncHeader, { passive: true });
  new ResizeObserver(syncHeader).observe(opening);

  const menu = header.querySelector('.landing-menu');
  const compact = window.matchMedia('(max-width: 1199px)');
  const summary = menu.querySelector('summary');
  const coveredContent = document.querySelectorAll('[data-landing] > section, .landing-footer');
  function syncMenu() {
    const expanded = compact.matches && menu.open;
    coveredContent.forEach(element => { element.inert = expanded; });
    summary.setAttribute('aria-label', menu.open ? 'Закрыть меню' : 'Меню');
    if (expanded) lenis?.stop();
    else if (!dialog.open && !videoDialog.open) lenis?.start();
  }
  function closeMenu() {
    menu.open = false;
    syncMenu();
  }
  compact.addEventListener('change', closeMenu);
  menu.addEventListener('toggle', syncMenu);

  menu.addEventListener('click', (event) => {
    if (event.target.closest('a, [data-dialog]')) closeMenu();
  });
  header.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.open) {
      menu.open = false;
      summary.focus();
    }
  });
  document.addEventListener('pointerdown', (event) => {
    if (menu.open && !header.contains(event.target)) menu.open = false;
  });
  header.querySelector('.landing-logo').addEventListener('click', () => { menu.open = false; });
  header.addEventListener('focusout', (event) => {
    const next = event.relatedTarget;
    if (!next || header.contains(next)) return;
    // Safari focuses the scroll container on pointerdown, before a menu link receives its click.
    if (next === page && !next.matches(':focus-visible')) return;
    menu.open = false;
  });
}

const dialog = document.querySelector('#action-dialog');
const videoDialog = document.querySelector('#story-dialog');
const player = videoDialog.querySelector('video');
const dialogPanel = dialog.querySelector('[data-dialog-panel]');
const dialogLogo = dialog.querySelector('.dialog-brand');

export let lenis;
if (pageScroller === window && landing?.querySelector('.hero')) {
  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const smoothScroll = new Lenis({ anchors: true, stopInertiaOnNavigate: true });
    const advanceScroll = (time) => smoothScroll.raf(time * 1000);
    lenis = smoothScroll;
    smoothScroll.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(advanceScroll);
    gsap.ticker.lagSmoothing(0);
    if (dialog.open || videoDialog.open) smoothScroll.stop();

    return () => {
      gsap.ticker.remove(advanceScroll);
      smoothScroll.destroy();
      lenis = undefined;
    };
  });
}

function initFormBackgroundVideos() {
  const backgrounds = document.querySelectorAll('.form-background-video');
  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const visible = new Set();
    function syncPlayback() {
      for (const video of backgrounds) {
        const inActiveForm = dialog.open === dialog.contains(video);
        if (visible.has(video) && inActiveForm && !videoDialog.open && !document.hidden) {
          // Keep the poster if the browser blocks background playback.
          if (video.paused) video.play().catch(() => {});
        } else {
          video.pause();
        }
      }
    }

    const observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) visible.add(entry.target);
        else visible.delete(entry.target);
      }
      syncPlayback();
    });
    backgrounds.forEach(video => observer.observe(video));
    dialog.addEventListener('toggle', syncPlayback);
    videoDialog.addEventListener('toggle', syncPlayback);
    document.addEventListener('visibilitychange', syncPlayback);
    return () => {
      observer.disconnect();
      dialog.removeEventListener('toggle', syncPlayback);
      videoDialog.removeEventListener('toggle', syncPlayback);
      document.removeEventListener('visibilitychange', syncPlayback);
      backgrounds.forEach(video => video.pause());
    };
  });
}

initBackgroundMusic(landing);
if (landing) initCookieNotice();
initFormBackgroundVideos();
observeReveals(document.querySelector('.landing-footer'));
observeReveals(dialog);
observeReveals(videoDialog);

let dialogTrigger;
document.addEventListener('click', (event) => {
  const trigger = event.target.closest('[data-dialog]');
  if (!trigger) return;

  const form = document.getElementById(trigger.dataset.dialog);
  dialogPanel.replaceChildren(form.content.cloneNode(true));
  dialog.querySelector('[data-donate-caption]').hidden = trigger.dataset.dialog !== 'donate';
  dialogTrigger = trigger.closest('.landing-menu')?.querySelector('summary') ?? trigger;
  dialog.showModal();
  lenis?.stop();
  dialog.querySelector('[data-dialog-close]').focus({ preventScroll: true });
});

dialog.querySelector('[data-dialog-close]').addEventListener('click', () => dialog.close());
dialogLogo.addEventListener('click', () => dialog.close());
dialog.addEventListener('close', () => {
  if (!videoDialog.open) lenis?.start();
  dialogTrigger?.focus({ preventScroll: true });
});

const videos = {
  story: { title: 'Видео о работе фонда', source: storyVideoUrl },
  bread: { title: 'Видео о бесплатном хлебе', source: storyVideoUrl },
  'spiritual-support': { title: 'Видео о духовной поддержке', source: storyVideoUrl },
  donation: { title: 'Видео о фонде', source: storyVideoUrl },
};
let videoTrigger;
const videoError = videoDialog.querySelector('.story-video-error');

function openVideo(event) {
  const trigger = event.target.closest('[data-story-play], [data-project-video], [data-video]');
  if (!trigger || videoDialog.open) return;

  const preset = videos[trigger.dataset.video ?? trigger.dataset.projectVideo ?? 'story'];
  const title = trigger.dataset.videoTitle || preset?.title || 'Видео';
  const source = trigger.dataset.videoSrc ?? preset?.source;
  if (!source) return;
  videoTrigger = trigger;
  videoDialog.setAttribute('aria-label', title);
  player.setAttribute('aria-label', title);
  videoError.hidden = true;
  if (player.getAttribute('src') !== source || player.error) {
    player.style.removeProperty('--video-ratio');
    player.src = source;
  }
  videoDialog.showModal();
  lenis?.stop();
  player.play().catch(() => {
    if (player.error && videoDialog.open) videoError.hidden = false;
  });
}

landing?.addEventListener('click', openVideo);
dialog.addEventListener('click', openVideo);

player.addEventListener('loadedmetadata', () => {
  if (player.videoHeight) player.style.setProperty('--video-ratio', player.videoWidth / player.videoHeight);
});

player.addEventListener('error', () => {
  if (videoDialog.open) videoError.hidden = false;
});

videoDialog.querySelector('.story-close').addEventListener('click', () => videoDialog.close());
videoDialog.addEventListener('click', (event) => {
  if (event.target === videoDialog) videoDialog.close();
});

videoDialog.addEventListener('close', () => {
  if (videoDialog.open) return;

  player.pause();
  player.currentTime = 0;
  if (!dialog.open) lenis?.start();
  videoTrigger?.focus({ preventScroll: true });
});

function syncAmountPresets(amount) {
  amount.form.querySelectorAll('[data-amount]').forEach((item) => {
    item.setAttribute('aria-pressed', String(item.dataset.amount === amount.value));
  });
}

document.addEventListener('click', (event) => {
  const preset = event.target.closest('[data-static-form] [data-amount]');
  if (!preset) return;

  const amount = preset.form.elements.amount;
  amount.value = preset.dataset.amount;
  syncAmountPresets(amount);
  if (!amount.value) amount.focus();
});

document.addEventListener('input', (event) => {
  if (event.target.matches('[data-static-form] input[name="amount"]')) syncAmountPresets(event.target);
});

document.addEventListener('submit', (event) => {
  if (!event.target.matches('form[data-static-form]')) return;

  event.preventDefault();
  event.target.querySelector('.form-message').hidden = false;
});
