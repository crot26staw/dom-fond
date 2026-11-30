import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const graphemes = new Intl.Segmenter();

function smoothStep(from, to, value) {
  const t = gsap.utils.clamp(0, 1, (value - from) / (to - from));
  return t * t * (3 - 2 * t);
}

function paintCopy(context, copy, media, ratio) {
  const bounds = media.getBoundingClientRect();
  const range = document.createRange();
  const supportsTracking = 'letterSpacing' in context;
  context.scale(ratio, ratio);
  context.textAlign = 'left';
  context.textBaseline = 'alphabetic';

  for (const element of copy.children) {
    const style = getComputedStyle(element);
    const fontSize = parseFloat(style.fontSize);
    context.font = `${style.fontStyle} ${style.fontWeight} ${style.fontSize} ${style.fontFamily}`;
    context.fillStyle = style.color;
    if (supportsTracking) context.letterSpacing = style.letterSpacing === 'normal' ? '0px' : style.letterSpacing;
    const metrics = context.measureText('M');
    const ascent = metrics.fontBoundingBoxAscent ?? fontSize * 0.8;
    const descent = metrics.fontBoundingBoxDescent ?? fontSize * 0.2;
    const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
    const lines = new Map();

    // Match the HTML wrapping and alignment, including nonbreaking spaces and explicit line breaks.
    for (let node = walker.nextNode(); node; node = walker.nextNode()) {
      for (const { segment, index } of graphemes.segment(node.data)) {
        range.setStart(node, index);
        range.setEnd(node, index + segment.length);
        const rect = range.getBoundingClientRect();
        if (!rect.width || !rect.height) continue;

        let line = lines.get(rect.top);
        if (!line) {
          const baseline = rect.top + (rect.height + ascent - descent) / 2;
          line = { baseline: baseline - bounds.top, glyphs: [] };
          lines.set(rect.top, line);
        }
        line.glyphs.push({ segment, x: rect.left - bounds.left });
      }
    }

    for (const { baseline, glyphs } of lines.values()) {
      if (supportsTracking) {
        context.fillText(glyphs.map(({ segment }) => segment).join(''), glyphs[0].x, baseline);
      } else {
        glyphs.forEach(({ segment, x }) => context.fillText(segment, x, baseline));
      }
    }
  }
}

function cacheCard(card, ratio) {
  const { element, image, media, texture } = card;
  if (!image.complete || !image.naturalWidth) return false;
  const { width, height } = texture;
  const context = texture.getContext('2d');
  context.clearRect(0, 0, width, height);

  const styles = getComputedStyle(element);
  const value = (property) => parseFloat(styles.getPropertyValue(property));
  const scale = Math.max(width / image.naturalWidth, height / image.naturalHeight);
  const cropWidth = width / scale;
  const cropHeight = height / scale;
  card.crop = [(image.naturalWidth - cropWidth) / 2, (image.naturalHeight - cropHeight) / 2, cropWidth, cropHeight];
  card.radius = parseFloat(getComputedStyle(media).borderTopLeftRadius) * ratio;

  context.save();
  const shade = context.createLinearGradient(0, 0, 0, height);
  shade.addColorStop(value('--program-shade-start') / 100, 'transparent');
  shade.addColorStop(value('--program-shade-end') / 100, `rgba(0, 0, 0, ${value('--program-shade-opacity')})`);
  context.fillStyle = shade;
  context.fillRect(0, 0, width, height);
  paintCopy(context, card.copy, card.media, ratio);
  context.restore();
  return true;
}

export function initProgramsGallery(gallery, observeReveals) {
  if (!gallery) return;

  const section = gallery.closest('.programs');
  const scene = gallery.closest('.programs-scene');
  const curtain = scene.querySelector('.programs-curtain');
  const title = scene.querySelector('.programs-title');
  const intro = scene.querySelector('.programs-intro');
  const track = gallery.firstElementChild;

  gsap.matchMedia().add({
    motion: '(prefers-reduced-motion: no-preference)',
    compact: '(max-width: 1199px)',
  }, ({ conditions: { motion, compact } }) => {
    if (!motion) return;
    // Each surface belongs to its card so the compositor can reveal its photo
    // and caption together while the existing ribbon continues to follow scroll.
    const cards = [...track.children].map((element) => {
      const canvas = compact ? null : document.createElement('canvas');
      const context = canvas?.getContext('2d');
      if (context) {
        canvas.className = 'programs-wave';
        canvas.setAttribute('aria-hidden', 'true');
        element.prepend(canvas);
      }
      return {
        element, canvas, context,
        media: element.querySelector('.program-card-media'),
        image: element.querySelector('img'),
        copy: element.querySelector('.program-copy'),
        texture: context ? document.createElement('canvas') : null,
        ready: false,
      };
    });
    const bendCards = cards.every(card => card.context);

    gallery.scrollLeft = 0;
    section.setAttribute('data-programs-scroll', '');
    const moveTrack = gsap.quickSetter(track, 'x', 'px');
    let width = 0;
    let ratio = 1;
    let minHeight = 0;
    let maxHeight = 0;
    let ribbonRadius = 0;
    let startOffset = 0;
    let introThreshold = 0;
    let distance = 0;
    let entryDistance = 0;
    let trackStartScroll = 0;
    let firstCardScroll = 0;
    let scrollDistance = 0;
    let position = 0;
    let entryProgress = 0;
    let edgeShade;
    const roomFadeEnd = 0.68;

    function ribbonAt(pixelX) {
      const x = pixelX / ratio;
      const drop = smoothStep(0, ribbonRadius, Math.abs(x - width / 2));
      const height = maxHeight - (maxHeight - minHeight) * drop;
      const curve = Math.sin((x / width - 0.5) * Math.PI * 1.2 + 0.72);
      const top = (maxHeight - height) * (0.52 + curve * 0.10);
      return {
        top: top * ratio,
        bottom: (top + height) * ratio,
      };
    }

    function clipCard(context, left, right, radius) {
      const first = left + radius;
      const last = right - radius;
      const start = ribbonAt(first);
      const end = ribbonAt(last);
      const step = 16 * ratio;
      context.beginPath();
      context.moveTo(first, start.top);
      for (let x = first + step; x < last; x += step) context.lineTo(x, ribbonAt(x).top);
      context.lineTo(last, end.top);
      context.quadraticCurveTo(right, end.top, right, end.top + radius);
      context.lineTo(right, end.bottom - radius);
      context.quadraticCurveTo(right, end.bottom, last, end.bottom);
      for (let x = last - step; x > first; x -= step) context.lineTo(x, ribbonAt(x).bottom);
      context.lineTo(first, start.bottom);
      context.quadraticCurveTo(left, start.bottom, left, start.bottom - radius);
      context.lineTo(left, start.top + radius);
      context.quadraticCurveTo(left, start.top, first, start.top);
      context.closePath();
      context.clip();
    }

    function render() {
      const offset = width - distance * position;
      moveTrack(offset - startOffset);
      const trackOpacity = !compact
        ? gsap.utils.clamp(0, 1, (offset - introThreshold) / Math.max(1, startOffset - introThreshold))
        : 1;
      curtain.style.opacity = smoothStep(0.07, roomFadeEnd, entryProgress);
      intro.style.opacity = smoothStep(roomFadeEnd, 1, entryProgress) * trackOpacity;
      if (entryProgress > roomFadeEnd && trackOpacity > 0 && !intro.hasAttribute('data-reveal')) {
        intro.setAttribute('data-reveal', '');
        observeReveals(intro);
      }

      if (!bendCards) return;
      if (document.fonts.status === 'loading' || !cards.every((card) => card.ready || (card.ready = cacheCard(card, ratio)))) {
        gallery.removeAttribute('data-bending');
        return;
      }

      const viewportWidth = Math.round(width * ratio);
      const step = Math.max(1, Math.round(3 * ratio));
      cards.forEach(({ context, texture, image, crop, radius, left }) => {
        const x = Math.round((left + offset) * ratio);
        if (x >= viewportWidth || x + texture.width <= 0) return;
        context.clearRect(0, 0, texture.width, texture.height);
        context.save();
        context.translate(-x, 0);
        clipCard(context, x, x + texture.width, radius);
        context.drawImage(image, ...crop, x, 0, texture.width, texture.height);

        // Only the caption and its shade follow the ribbon surface.
        const start = Math.max(0, Math.floor(-x / step) * step);
        const end = Math.min(texture.width, viewportWidth - x);
        for (let column = start; column < end; column += step) {
          const span = Math.min(step, texture.width - column);
          const center = column + span / 2;
          const ribbon = ribbonAt(x + center);
          context.drawImage(
            texture, column, 0, span, texture.height,
            x + column, ribbon.top, span, ribbon.bottom - ribbon.top,
          );
        }
        context.globalCompositeOperation = 'source-atop';
        context.fillStyle = edgeShade;
        context.fillRect(x, 0, texture.width, texture.height);
        context.restore();
      });
      gallery.setAttribute('data-bending', '');
    }

    function measure() {
      width = gallery.clientWidth;
      if (!width) return;
      const styles = getComputedStyle(gallery);
      const rootSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
      const pixels = (property) => {
        const length = styles.getPropertyValue(property).trim();
        return parseFloat(length) * (length.endsWith('rem') ? rootSize : 1);
      };
      const gap = pixels('--programs-heading-gap');
      const headingBottom = title.getBoundingClientRect().bottom - scene.getBoundingClientRect().top;
      minHeight = pixels('--program-card-min-height');
      ribbonRadius = width / 2 - 0.75 * rootSize;
      const cardTop = width < 600 ? gallery.offsetTop : headingBottom + gap;
      gallery.style.setProperty('--programs-card-top', `${cardTop}px`);
      maxHeight = cards[0].element.offsetHeight;
      startOffset = parseFloat(getComputedStyle(track).marginInlineStart);
      introThreshold = intro.offsetLeft + intro.offsetWidth + 0.5625 * rootSize + width * 0.035;
      const gutter = pixels('--programs-gutter');
      const lastCardWidth = cards.at(-1).element.offsetWidth;
      const endGutter = compact ? gutter : Math.max(gutter, (width - lastCardWidth) / 2);
      const endOffset = Math.min(gutter, width - track.offsetWidth - endGutter);
      const arrivalDistance = width - startOffset;
      const galleryDistance = Math.max(0, startOffset - endOffset);
      distance = arrivalDistance + galleryDistance;
      const contentHeight = cardTop + maxHeight + pixels('--programs-bottom-gap');
      section.style.setProperty('--programs-content-height', `${contentHeight}px`);
      const sceneHeight = scene.getBoundingClientRect().height;
      // The pin's top inset accounts for content taller than its stable viewport.
      // Recomputing with innerHeight here shifts every later section on mobile.
      const visibleHeight = sceneHeight + parseFloat(getComputedStyle(scene).top);
      entryDistance = Math.round(visibleHeight * 0.78);
      trackStartScroll = entryDistance * roomFadeEnd;
      // Keep the gallery's scroll rate across the whole track, including the way in.
      const scrollPerPixel = galleryDistance > 0
        ? Math.round(Math.max(visibleHeight * 0.85, galleryDistance * 0.95)) / galleryDistance
        : 0.95;
      const trackScroll = Math.round(distance * scrollPerPixel);
      firstCardScroll = trackStartScroll + trackScroll * arrivalDistance / distance;
      scrollDistance = trackStartScroll + trackScroll;
      section.style.setProperty('--programs-scroll-distance', `${scrollDistance}px`);

      if (!bendCards) return;
      const viewportWidth = Math.round(width * Math.min(window.devicePixelRatio || 1, 2));
      ratio = viewportWidth / width;
      edgeShade = cards[0].context.createLinearGradient(0, 0, viewportWidth, 0);
      edgeShade.addColorStop(0, 'rgb(0 0 0 / 14%)');
      edgeShade.addColorStop(0.38, 'transparent');
      edgeShade.addColorStop(0.62, 'transparent');
      edgeShade.addColorStop(1, 'rgb(0 0 0 / 14%)');

      const trackBounds = track.getBoundingClientRect();
      cards.forEach((card) => {
        const bounds = card.element.getBoundingClientRect();
        const media = card.media.getBoundingClientRect();
        card.left = bounds.left - trackBounds.left;
        card.texture.width = Math.round(media.width * ratio);
        card.texture.height = Math.round(media.height * ratio);
        card.canvas.width = card.texture.width;
        card.canvas.height = card.texture.height;
        card.ready = false;
      });
    }

    function followScroll({ progress }) {
      const travelled = progress * scrollDistance;
      entryProgress = gsap.utils.clamp(0, 1, travelled / entryDistance);
      position = gsap.utils.clamp(0, 1, (travelled - trackStartScroll) / (scrollDistance - trackStartScroll));
      render();
    }

    measure();
    const listeners = new AbortController();
    cards.forEach((card) => card.image.addEventListener('load', () => {
      card.ready = false;
      render();
    }, { signal: listeners.signal }));
    document.fonts.addEventListener('loadingdone', () => {
      cards.forEach((card) => { card.ready = false; });
      render();
    }, { signal: listeners.signal });

    const trigger = ScrollTrigger.create({
      trigger: section,
      start: () => `top ${getComputedStyle(scene).top}`,
      end: () => `+=${scrollDistance}`,
      onRefreshInit: measure,
      onRefresh: followScroll,
      onUpdate: followScroll,
    });
    gallery.addEventListener('focus', () => {
      const firstCardTarget = trigger.start + firstCardScroll;
      if (trigger.scroll() < firstCardTarget && gallery.matches(':focus-visible')) {
        window.scrollTo({ top: firstCardTarget, behavior: 'instant' });
      }
    }, { signal: listeners.signal });
    let refreshFrame;
    const layoutResize = new ResizeObserver(() => {
      cancelAnimationFrame(refreshFrame);
      refreshFrame = requestAnimationFrame(() => ScrollTrigger.refresh());
    });
    layoutResize.observe(title);
    // On compact screens the browser toolbar changes the scene height throughout a swipe.
    // Refresh for changes to the actual cards and copy, which determine the track geometry.
    layoutResize.observe(compact ? gallery : scene);
    if (compact) layoutResize.observe(intro);

    return () => {
      trigger.kill();
      layoutResize.disconnect();
      cancelAnimationFrame(refreshFrame);
      listeners.abort();
      gallery.removeAttribute('data-bending');
      section.removeAttribute('data-programs-scroll');
      section.style.removeProperty('--programs-content-height');
      section.style.removeProperty('--programs-scroll-distance');
      curtain.style.removeProperty('opacity');
      intro.style.removeProperty('opacity');
      gallery.style.removeProperty('--programs-card-top');
      track.style.removeProperty('transform');
      cards.forEach(card => card.canvas?.remove());
    };
  });
}
