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
