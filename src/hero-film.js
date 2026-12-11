import heroVideoUrl from '../hero-video.mp4?url';

export const lastFilmFrame = 144;
// Each sheet contains every third frame of the matching film, including both endpoints.
const frameStride = 3;

export function initHeroFilm(camera, film, useFrames) {
  const events = new AbortController();
  const { signal } = events;
  const video = camera.querySelector('.hero-video');
  const canvas = camera.querySelector('.hero-frames');
  const layer = useFrames ? canvas : video;
  const sheet = useFrames ? new Image() : null;
  let context;
  let paintedTile = -1;
  let decodedVideoFrame = -1;
  let seekRequest = 0;
  let targetFrame = 0;

  function paint() {
    let ready;
    if (sheet) {
      ready = Boolean(context);
      const tile = Math.round(targetFrame / frameStride);
      if (ready && tile !== paintedTile) {
        const { width, height } = canvas;
        const x = (tile % film.columns) * width;
        const y = Math.floor(tile / film.columns) * height;
        context.drawImage(sheet, x, y, width, height, 0, 0, width, height);
        paintedTile = tile;
      }
    } else {
      ready = decodedVideoFrame >= 0 && Math.abs(decodedVideoFrame - targetFrame) <= 8;
    }
    // At either end use the matching full-resolution still for the handoff.
    layer.toggleAttribute('data-visible', ready && targetFrame > 0 && targetFrame < lastFilmFrame);
  }

  function scheduleSeek() {
    if (seekRequest || video.seeking || !Number.isFinite(video.duration) || !video.duration) return;
    seekRequest = requestAnimationFrame(() => {
      seekRequest = 0;
      const step = video.duration / (lastFilmFrame + 1);
      const time = targetFrame === 0 ? 0 : (targetFrame + 0.25) * step;
      if (Math.abs(video.currentTime - time) > 0.5 * step) video.currentTime = time;
    });
  }

  function onVideoFrame() {
    if (video.seeking || video.readyState < HTMLMediaElement.HAVE_CURRENT_DATA) return;
    decodedVideoFrame = Math.floor(video.currentTime / video.duration * (lastFilmFrame + 1));
    paint();
    scheduleSeek();
  }

  function load() {
    if (sheet) {
      sheet.src = film.sheet;
      sheet.decode().then(() => {
        if (signal.aborted) return;
        canvas.width = sheet.naturalWidth / film.columns;
        canvas.height = sheet.naturalHeight / film.rows;
        context = canvas.getContext('2d');
        paint();
      }).catch(() => { /* Keep the scroll-driven transition between the two stills. */ });
      return;
    }

    video.addEventListener('loadedmetadata', scheduleSeek, { signal });
    video.addEventListener('loadeddata', onVideoFrame, { signal });
    video.addEventListener('seeked', onVideoFrame, { signal });
    video.addEventListener('error', () => {
      decodedVideoFrame = -1;
      paint();
    }, { signal });
    video.src = heroVideoUrl;
  }

  function render(progress) {
    // These layers keep moving even before the sheet or a requested video frame is ready.
    camera.style.setProperty('--poster-scale', 1 + 1.5 * progress * progress);
    const mix = Math.min(1, Math.max(0, (progress - 0.2) / 0.7));
    camera.style.setProperty('--window-opacity', mix * mix * (3 - 2 * mix));
    targetFrame = Math.round(progress * lastFilmFrame);
    paint();
    if (!sheet) scheduleSeek();
  }

  function dispose() {
    events.abort();
    cancelAnimationFrame(seekRequest);
    layer.removeAttribute('data-visible');
    camera.style.removeProperty('--poster-scale');
    camera.style.removeProperty('--window-opacity');
    if (context) canvas.width = canvas.height = 0;
    if (!sheet && video.hasAttribute('src')) {
      video.removeAttribute('src');
      video.load();
    }
  }

  return { load, render, dispose };
}
