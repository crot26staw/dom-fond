import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import heroVideoUrl from './assets/hero-scroll.mp4?url';
import compactVideoUrl from './assets/hero-scroll-compact.mp4?url';

const videoFps = 24;
const videoScroll = 180;
const windowScroll = 95;
const videoEnd = videoScroll / (videoScroll + windowScroll);
const clampProgress = gsap.utils.clamp(0, 1);
const ease = gsap.parseEase('power1.inOut');

// Inner window corners (clockwise from top left) in hero-video02, at half resolution.
const referenceWidth = 966;
const referenceHeight = 536;
const windowOutlines = [
  [345, 366, 458, 368, 458, 487, 345, 487],
  [342, 353, 466, 355, 466, 485, 342, 485],
  [338, 337, 474, 341, 474, 484, 338, 484],
  [334, 318, 486, 322, 485, 483, 334, 483],
  [329, 294, 499, 299, 498, 483, 329, 483],
  [324, 265, 519, 270, 519, 482, 324, 482],
  [316, 227, 543, 235, 542, 483, 316, 483],
  [304, 173, 575, 182, 575, 483, 304, 483],
  [285,  94, 620, 106, 621, 486, 286, 486],
];
const firstWindowFrame = 112;
const windowFrameStep = 4;
const finalWindowFrame = firstWindowFrame + (windowOutlines.length - 1) * windowFrameStep;

export function initHeroMotion(hero) {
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
    // Reveal the heading through the same window mask as the room, before the section takes over.
    const roomTitle = hero.nextElementSibling?.querySelector('.programs-title')?.cloneNode(true);
    if (roomTitle) {
      roomTitle.querySelector('h2').removeAttribute('id');
      room.append(roomTitle);
    }
    let progress = 0;
    let scrollProgress = 0;
    let displayedFrame = 0;
    let renderedFrame = -1;
    let renderedEntry = -1;
    let width;
    let height;

    function renderWindow() {
      const entry = clampProgress((scrollProgress - videoEnd) / (1 - videoEnd));
      const entering = entry > 0;
      const frame = entering ? finalWindowFrame : displayedFrame;
      // Scrolling can update several times while the decoder is presenting the same frame.
      if (frame === renderedFrame && entry === renderedEntry) return;
      if (frame !== renderedFrame) {
        camera.style.setProperty('--hero-approach', ease(clampProgress(frame / firstWindowFrame)));
        const titleFade = clampProgress((frame - (firstWindowFrame - 20)) / 27);
        title.style.opacity = 1 - ease(titleFade);
        actions.inert = titleFade === 1;
      }
      renderedFrame = frame;
      renderedEntry = entry;
      hero.toggleAttribute('data-entered-room', entry >= 1);

      still.hidden = !entering;
      room.hidden = !entering;
      aperture.toggleAttribute('data-opening', entering);
      if (!entering) {
        camera.style.removeProperty('transform');
        camera.style.removeProperty('transform-origin');
      }
      aperture.hidden = frame < firstWindowFrame;
      if (aperture.hidden) return;

      const sample = Math.min(windowOutlines.length - 1, (frame - firstWindowFrame) / windowFrameStep);
      const before = Math.floor(sample);
      const after = Math.ceil(sample);
      const outline = windowOutlines[before].map((pixel, index) =>
        gsap.utils.interpolate(pixel, windowOutlines[after][index], sample - before));

      const cover = Math.max(width / referenceWidth, height / referenceHeight);
      const left = (width - referenceWidth * cover) / 2;
      const top = (height - referenceHeight * cover) / 2;
      // Fit a rectangle entirely inside the slightly skewed opening.
      const innerLeft = Math.max(outline[0], outline[6]);
      const innerRight = Math.min(outline[2], outline[4]);
      const innerTop = Math.max(outline[1], outline[3]);
      const innerBottom = Math.min(outline[5], outline[7]);
      const x = left + (innerLeft + innerRight) / 2 * cover;
      const y = top + (innerTop + innerBottom) / 2 * cover;
      const zoomProgress = ease(entry);
      const fill = Math.max(width / ((innerRight - innerLeft) * cover), height / ((innerBottom - innerTop) * cover)) * 1.08;
      const scale = fill ** zoomProgress;
      const shiftX = (width / 2 - x) * zoomProgress;
      const shiftY = (height / 2 - y) * zoomProgress;

      const points = [];
      for (let i = 0; i < outline.length; i += 2) {
        const pointX = x + (left + outline[i] * cover - x) * scale + shiftX;
        const pointY = y + (top + outline[i + 1] * cover - y) * scale + shiftY;
        points.push(`${pointX}px ${pointY}px`);
      }
      if (entering) {
        camera.style.transformOrigin = `${x}px ${y}px`;
        camera.style.transform = `translate(${shiftX}px, ${shiftY}px) scale(${scale})`;
      }
      aperture.style.clipPath = `polygon(${points.join(', ')})`;
      aperture.style.setProperty('--window-shadow', ease(clampProgress((frame - firstWindowFrame) / 15)));
      aperture.style.setProperty('--window-x', `${x + shiftX}px`);
      aperture.style.setProperty('--window-y', `${y + shiftY}px`);
      aperture.style.setProperty('--window-feather', `${Math.min(width, height) * 0.17}px`);
      const opening = ease(clampProgress((entry - 0.15) / 0.81)) * Math.hypot(width, height) * 0.8;
      aperture.style.setProperty('--window-opening', `${opening}px`);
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
      camera.style.removeProperty('--hero-approach');
      actions.inert = false;
      room.style.removeProperty('height');
      roomTitle?.remove();
      still.hidden = true;
      room.hidden = true;
      aperture.removeAttribute('data-opening');
      aperture.hidden = true;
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
      renderedFrame = -1;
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
      ScrollTrigger.refresh();
    }, { signal });

    const visibility = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      const compact = window.matchMedia('(max-width: 1199px), (pointer: coarse)').matches;
      video.src = compact ? compactVideoUrl : heroVideoUrl;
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
