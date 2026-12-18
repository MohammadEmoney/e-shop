// Furniro scroll reveal (template Reveal.tsx): reveals [data-reveal] sections on scroll.
// CSS in front/css/storefront.css only hides them when <html> has .js and motion is allowed.
(function () {
  var elements = document.querySelectorAll('[data-reveal]');

  if (!elements.length || !('IntersectionObserver' in window)) {
    elements.forEach(function (element) { element.classList.add('is-visible'); });
    return;
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  elements.forEach(function (element) { observer.observe(element); });
})();

// Sticky bottom navigation: mobile search overlay + links bottom sheet.
(function () {
  var searchOverlay = document.getElementById('furSearchOverlay');
  var searchNavBtn = document.querySelector(
    '.fur-bottom-nav-action[data-bs-target="#furSearchOverlay"]'
  );

  if (searchOverlay && searchNavBtn) {
    // Auto-focus the search input whenever the full-screen overlay opens.
    searchOverlay.addEventListener('shown.bs.offcanvas', function () {
      var input = searchOverlay.querySelector('.fur-search-input');
      if (input) {
        // Defer a frame so Bootstrap's opening transition doesn't steal focus.
        window.requestAnimationFrame(function () { input.focus(); });
      }
    });

    // Mark the Search item active only while its overlay is open.
    searchOverlay.addEventListener('shown.bs.offcanvas', function () {
      searchNavBtn.classList.add('active');
    });
    searchOverlay.addEventListener('hidden.bs.offcanvas', function () {
      searchNavBtn.classList.remove('active');
    });
  }
})();
