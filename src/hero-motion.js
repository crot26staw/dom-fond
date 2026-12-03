import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initHeroFilm, lastFilmFrame } from './hero-film.js';
import wideSheet from './assets/hero-frames-wide.webp';
import mobileSheet from './assets/hero-frames-mobile.webp';

const videoScroll = 180;
const windowScroll = 95;
const videoEnd = videoScroll / (videoScroll + windowScroll);
const clampProgress = gsap.utils.clamp(0, 1);
const ease = gsap.parseEase('power1.inOut');

// Lower window pane [left, top, right, bottom] on each film's final frame, at half resolution.
const desktopFilm = {
  sheet: wideSheet, columns: 5, rows: 10, width: 960, height: 540,
  pane: [275, 166, 658, 485],
};
const mobileFilm = {
  sheet: mobileSheet, columns: 10, rows: 5, width: 360, height: 640,
  pane: [56, 226, 298, 475],
};
// Trace the opening between the curtains in coordinates relative to the pane.
const curtainOpening = [
  [0.375, 0], [0.645, 0], [0.675, 0.23], [0.72, 0.46], [0.79, 0.7],
  [0.88, 0.87], [0.855, 1], [0.165, 1], [0.145, 0.89], [0.205, 0.72],
  [0.275, 0.48], [0.335, 0.24],
];
const actionsFadeStart = 92;

export function initHeroMotion(hero, observeReveals) {
  if (!hero) return;

  const scene = hero.querySelector('.hero-scene');
  const camera = scene.querySelector('.hero-camera');
  const actions = scene.querySelector('.hero-actions');
  const aperture = scene.querySelector('.hero-window');
  const room = aperture.querySelector('.hero-window-room');
  const programsRoom = hero.nextElementSibling?.querySelector('.programs-room');

  gsap.matchMedia().add({
    motion: '(prefers-reduced-motion: no-preference)',
    mobile: '(max-width: 599px)',
    touch: '(pointer: coarse)',
  }, ({ conditions: { motion, mobile, touch } }) => {
    if (!motion) return;
    const film = mobile ? mobileFilm : desktopFilm;
    const player = initHeroFilm(camera, film, mobile || touch);
    // Reveal the heading through the same window mask as the room, before the section takes over.
    const programsTitle = hero.nextElementSibling?.querySelector('.programs-title');
    const roomTitle = programsTitle?.cloneNode(true);
    if (roomTitle) {
      roomTitle.querySelector('h2').removeAttribute('id');
      room.append(roomTitle);
    }
    let progress = 0;
    let scrollProgress = 0;
    let renderedFrame = -1;
    let renderedEntry = -1;
    let titleRevealed = false;
    let width;
    let height;

    // Keep both copies at the same opacity and offset across a fast swipe.
    function revealProgramsTitle() {
      if (titleRevealed || !programsTitle) return;
      titleRevealed = true;
      Array.from(programsTitle.children).forEach((line, index) => {
        const mirror = roomTitle?.isConnected ? roomTitle.children[index] : null;
        line.setAttribute('data-reveal', '');
        mirror?.setAttribute('data-reveal', '');
        observeReveals(line, mirror);
      });
    }

    function renderWindow() {
      const entry = clampProgress((scrollProgress - videoEnd) / (1 - videoEnd));
      const entering = entry > 0;
      const frame = Math.round(progress * lastFilmFrame);
      if (frame !== renderedFrame) {
        const actionsFade = clampProgress((frame - actionsFadeStart) / 27);
        actions.style.opacity = 1 - ease(actionsFade);
        actions.inert = actionsFade === 1;
        renderedFrame = frame;
      }
      if (entry === renderedEntry) return;
      renderedEntry = entry;
      hero.toggleAttribute('data-entered-room', entry >= 1);

      if (!entering) {
        camera.style.removeProperty('transform');
        camera.style.removeProperty('transform-origin');
      }

      const [left, top, right, bottom] = film.pane;
      const cover = Math.max(width / film.width, height / film.height);
      const paneLeft = (width - film.width * cover) / 2 + left * cover;
      const paneTop = (height - film.height * cover) / 2 + top * cover;
      const paneWidth = (right - left) * cover;
      const paneHeight = (bottom - top) * cover;
      // Zoom into a rectangle that stays entirely between the curtains.
      const x = paneLeft + paneWidth * 0.5;
      const y = paneTop + paneHeight * 0.75;
      const zoomProgress = ease(entry);
      const fill = Math.max(width / (paneWidth * 0.42), height / (paneHeight * 0.45)) * 1.08;
      const scale = fill ** zoomProgress;
      const shiftX = (width / 2 - x) * zoomProgress;
      const shiftY = (height / 2 - y) * zoomProgress;

      const points = curtainOpening.map(([u, v]) => {
        const pointX = x + (paneLeft + u * paneWidth - x) * scale + shiftX;
        const pointY = y + (paneTop + v * paneHeight - y) * scale + shiftY;
        return `${pointX}px ${pointY}px`;
      });
      if (entering) {
        camera.style.transformOrigin = `${x}px ${y}px`;
        camera.style.transform = `translate(${shiftX}px, ${shiftY}px) scale(${scale})`;
      }
      aperture.style.clipPath = `polygon(${points.join(', ')})`;
      aperture.style.setProperty('--window-x', `${x + shiftX}px`);
      aperture.style.setProperty('--window-y', `${y + shiftY}px`);
      aperture.style.setProperty('--window-feather', `${Math.min(width, height) * 0.17}px`);
      const opening = ease(clampProgress((entry - 0.15) / 0.81)) * Math.hypot(width, height) * 0.8;
      aperture.style.setProperty('--window-opening', `${opening}px`);
      if (opening > 0) revealProgramsTitle();
    }

    function resetMedia() {
      delete hero.dataset.heroScroll;
      delete hero.dataset.heroStarted;
      delete hero.dataset.enteredRoom;
      hero.style.removeProperty('--hero-scroll-distance');
      camera.style.removeProperty('transform');
      camera.style.removeProperty('transform-origin');
      actions.style.removeProperty('opacity');
      actions.inert = false;
      room.style.removeProperty('height');
      roomTitle?.remove();
      aperture.style.removeProperty('--window-opening');
      aperture.style.removeProperty('clip-path');
    }

    function updateScroll({ progress: nextProgress }) {
      scrollProgress = nextProgress;
      hero.toggleAttribute('data-hero-started', scrollProgress > 0);
      progress = clampProgress(scrollProgress / videoEnd);
      player.render(progress);
      renderWindow();
    }

    function measureScene() {
      width = scene.clientWidth;
      height = scene.getBoundingClientRect().height;
      room.style.height = `${programsRoom?.getBoundingClientRect().height || height}px`;
      renderedEntry = -1;
    }

    const scrollDistance = () => hero.getBoundingClientRect().height - scene.getBoundingClientRect().height;
    hero.style.setProperty('--hero-scroll-distance', `${videoScroll + windowScroll}svh`);
    hero.dataset.heroScroll = '';
    measureScene();
    const trigger = ScrollTrigger.create({
      trigger: hero,
      start: 'top top',
      end: () => `+=${scrollDistance()}`,
      onUpdate: updateScroll,
      onRefreshInit: measureScene,
      onRefresh: updateScroll,
    });

    const size = new ResizeObserver(() => {
      measureScene();
      // Toolbar or orientation changes can resize the svh travel without
      // changing the lvh film. Keep the handoff aligned with the next section.
      if (Math.abs(scrollDistance() - (trigger.end - trigger.start)) > 1) ScrollTrigger.refresh();
      renderWindow();
    });
    size.observe(scene);
    size.observe(hero);

    const visibility = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      player.load();
      visibility.disconnect();
    });
    visibility.observe(scene);

    return () => {
      visibility.disconnect();
      player.dispose();
      size.disconnect();
      resetMedia();
    };
  });
}
