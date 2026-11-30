import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import heroVideoUrl from '../hero-video.mp4?url';
import mobileVideoUrl from '../hero-video-mob.mp4?url';

const videoFps = 24;
const videoScroll = 180;
const windowScroll = 95;
const videoEnd = videoScroll / (videoScroll + windowScroll);
const clampProgress = gsap.utils.clamp(0, 1);
const ease = gsap.parseEase('power1.inOut');

// Lower window pane [left, top, right, bottom] on each film's final frame, at half resolution.
const desktopFilm = {
  src: heroVideoUrl, width: 960, height: 540,
  pane: [275, 166, 658, 485],
};
const mobileFilm = {
  src: mobileVideoUrl, width: 360, height: 640,
  pane: [56, 226, 298, 475],
};
// Trace the opening between the curtains in coordinates relative to the pane.
const curtainOpening = [
  [0.375, 0], [0.645, 0], [0.675, 0.23], [0.72, 0.46], [0.79, 0.7],
  [0.88, 0.87], [0.855, 1], [0.165, 1], [0.145, 0.89], [0.205, 0.72],
  [0.275, 0.48], [0.335, 0.24],
];
const titleFadeStart = 92;
const finalWindowFrame = 144;

export function initHeroMotion(hero, observeReveals) {
  if (!hero) return;

  const scene = hero.querySelector('.hero-scene');
  const camera = scene.querySelector('.hero-camera');
  const video = scene.querySelector('.hero-video');
  const still = scene.querySelector('.hero-window-still');
  const title = scene.querySelector('.hero-title');
  const actions = title.querySelector('.hero-actions');
  const aperture = scene.querySelector('.hero-window');
  const room = aperture.querySelector('.hero-window-room');
  const programsRoom = hero.nextElementSibling?.querySelector('.programs-room');

  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
    const events = new AbortController();
    const mobile = window.matchMedia('(max-width: 599px)');
    let film = mobile.matches ? mobileFilm : desktopFilm;
    // Reveal the heading through the same window mask as the room, before the section takes over.
    const programsTitle = hero.nextElementSibling?.querySelector('.programs-title');
    const roomTitle = programsTitle?.cloneNode(true);
    if (roomTitle) {
      roomTitle.querySelector('h2').removeAttribute('id');
      room.append(roomTitle);
    }
    let progress = 0;
    let scrollProgress = 0;
    let displayedFrame = 0;
    let renderedFrame = -1;
    let renderedEntry = -1;
    let titleRevealed = false;
    let width;
    let height;

    // The masked preview hands off to an identical heading in the next scene.
    // Animate whichever copy the visitor reaches first, including direct links.
    function revealProgramsTitle(title) {
      if (titleRevealed || !title) return;
      titleRevealed = true;
      for (const line of title.children) line.setAttribute('data-reveal', '');
      observeReveals(title);
    }

    function renderWindow() {
      const entry = clampProgress((scrollProgress - videoEnd) / (1 - videoEnd));
      const entering = entry > 0;
      const frame = entering ? finalWindowFrame : displayedFrame;
      if (frame !== renderedFrame) {
        const titleFade = clampProgress((frame - titleFadeStart) / 27);
        title.style.opacity = 1 - ease(titleFade);
        actions.inert = titleFade === 1;
        renderedFrame = frame;
      }
      if (entry === renderedEntry) return;
      renderedEntry = entry;
      hero.toggleAttribute('data-entered-room', entry >= 1);

      still.hidden = !entering;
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
      if (opening > 0) revealProgramsTitle(entry >= 1 ? programsTitle : roomTitle);
    }

    function seekVideo() {
      if (video.seeking || !Number.isFinite(video.duration)) return;

      // Finish on the last frame instead of seeking past it.
      const lastFrame = Math.round(video.duration * videoFps) - 1;
      const frame = Math.round(progress * lastFrame);
      const time = frame === 0 ? 0 : (frame + 0.25) / videoFps;
      if (Math.abs(video.currentTime - time) > 0.5 / videoFps) video.currentTime = time;
    }

    function showVideoFrame() {
      if (video.seeking || video.readyState < HTMLMediaElement.HAVE_CURRENT_DATA) return;

      video.hidden = false;
      displayedFrame = Math.floor(video.currentTime * videoFps);
      renderWindow();

      // If scrolling continued during this seek, render the newest requested frame next.
      seekVideo();
    }

    function resetMedia() {
      video.hidden = true;
      delete hero.dataset.heroScroll;
      delete hero.dataset.enteredRoom;
      hero.style.removeProperty('--hero-scroll-distance');
      camera.style.removeProperty('transform');
      camera.style.removeProperty('transform-origin');
      title.style.removeProperty('opacity');
      actions.inert = false;
      room.style.removeProperty('height');
      roomTitle?.remove();
      still.hidden = true;
      aperture.style.removeProperty('--window-opening');
      aperture.style.removeProperty('clip-path');
    }

    function updateScroll({ progress: nextProgress }) {
      scrollProgress = nextProgress;
      progress = clampProgress(scrollProgress / videoEnd);
      renderWindow();
      seekVideo();
    }

    function measureScene() {
      width = scene.clientWidth;
      height = scene.getBoundingClientRect().height;
      room.style.height = `${programsRoom?.getBoundingClientRect().height || height}px`;
      renderedEntry = -1;
    }

    hero.style.setProperty('--hero-scroll-distance', `${videoScroll + windowScroll}svh`);
    hero.dataset.heroScroll = '';
    measureScene();
    const trigger = ScrollTrigger.create({
      trigger: hero,
      start: 'top top',
      end: () => `+=${hero.getBoundingClientRect().height - height}`,
      onUpdate: updateScroll,
      onRefreshInit: measureScene,
      onRefresh: updateScroll,
    });

    const { signal } = events;
    const size = new ResizeObserver(() => {
      measureScene();
      renderWindow();
    });
    size.observe(scene);
    video.addEventListener('loadedmetadata', seekVideo, { signal });
    video.addEventListener('loadeddata', showVideoFrame, { signal });
    video.addEventListener('seeked', showVideoFrame, { signal });
    video.addEventListener('error', () => {
      trigger.kill();
      events.abort();
      size.disconnect();
      resetMedia();
      revealProgramsTitle(programsTitle);
      ScrollTrigger.refresh();
    }, { signal });

    function loadFilm() {
      film = mobile.matches ? mobileFilm : desktopFilm;
      video.hidden = true;
      displayedFrame = 0;
      renderedEntry = -1;
      renderWindow();
      video.src = film.src;
    }

    const visibility = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      loadFilm();
      mobile.addEventListener('change', loadFilm, { signal });
      visibility.disconnect();
    });
    visibility.observe(scene);

    return () => {
      visibility.disconnect();
      events.abort();
      size.disconnect();
      resetMedia();
      if (video.hasAttribute('src')) {
        video.removeAttribute('src');
        video.load();
      }
    };
  });
}
