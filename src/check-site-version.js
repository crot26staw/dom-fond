(() => {
  const version = document.currentScript.dataset.siteVersion;
  const revisionParam = '__dom_rev';
  const page = new URL(location.href);
  if (page.searchParams.get(revisionParam) === version) {
    page.searchParams.delete(revisionParam);
    history.replaceState(history.state, '', page);
  }

  async function checkVersion() {
    try {
      // Pages caches HTML and the marker at the edge, including on a normal reload.
      const marker = new URL('./site-version.txt', location.href);
      marker.searchParams.set('t', Date.now());
      const response = await fetch(marker, { cache: 'no-store' });
      if (!response.ok) return;
      const latest = (await response.text()).trim();
      const url = new URL(location.href);
      if (!/^[0-9a-f]{16}$/.test(latest) || latest === version || url.searchParams.get(revisionParam) === latest) return;
      url.searchParams.set(revisionParam, latest);
      location.replace(url);
    } catch {
      // Keep using the loaded page when the version marker is unavailable.
    }
  }

  checkVersion();
  window.addEventListener('pageshow', event => {
    if (event.persisted) checkVersion();
  });
})();
