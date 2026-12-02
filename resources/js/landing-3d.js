import { scene, camera, renderer, mount, addLights, animate, dispose } from './three/scene';
import { buildStore } from './three/store';
import { buildProducts } from './three/products';
import { initScroll } from './three/scroll';
import { initRaycaster } from './three/raycaster';

/**
 * landing-3d.js — entry point for the scroll-driven 3D store landing page.
 * Singleton-guarded so Livewire re-renders never re-init the WebGL scene.
 * Product building is deferred until the Livewire @script publishes
 * window.__landingProducts (which it does after this module has loaded).
 */
const KEY = '__landingScene';

export default function initLanding() {
  if (window[KEY]) return window[KEY]; // already running
  if (typeof window.matchMedia !== 'function') return null;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const container = document.getElementById('landing-canvas');
  if (!container) return null;

  window[KEY] = { ready: false, raycaster: null, scroll: null };

  mount(container);
  addLights();
  const { clouds, stops } = buildStore();

  // Tooltip host
  let tooltipEl = document.getElementById('landing-tooltip');
  if (!tooltipEl) {
    tooltipEl = document.createElement('div');
    tooltipEl.id = 'landing-tooltip';
    tooltipEl.className = 'landing-tooltip';
    document.body.appendChild(tooltipEl);
  }

  let meshes = [];

  function buildProductsNow() {
    const products = Array.isArray(window.__landingProducts) ? window.__landingProducts : [];
    if (!products.length) return;
    const built = buildProducts(products, stops);
    meshes = built.meshes;

    const raycaster = initRaycaster(meshes, (id) => {
      const p = products.find((x) => Number(x.id) === Number(id));
      return p ? `<strong>${p.name}</strong><span>${p.price}</span>` : '';
    });
    window[KEY].raycaster = raycaster;
  }

  // If data is already published, build now; otherwise wait for landing:data.
  if (Array.isArray(window.__landingProducts) && window.__landingProducts.length) {
    buildProductsNow();
  } else {
    window.addEventListener('landing:data', buildProductsNow, { once: true });
  }

  // Scroll camera (skip under reduced motion)
  let scroll = null;
  let onFrame = null;
  if (!reduceMotion) {
    scroll = initScroll(stops, clouds);
    onFrame = () => window[KEY].raycaster?.reset();
  }
  window[KEY].scroll = scroll;

  // RAF loop with perf / visibility guards
  let running = true;
  const io = new IntersectionObserver((entries) => { running = entries[0].isIntersecting; }, { threshold: 0.05 });
  io.observe(renderer.domElement);

  document.addEventListener('visibilitychange', () => { running = !document.hidden; });

  animate((dt, t) => {
    if (!running) return;
    clouds.forEach((c, i) => { c.position.y += Math.sin(t * 0.5 + i) * 0.002; });
    if (onFrame) onFrame();
  });

  window[KEY].ready = true;
  const loader = document.getElementById('landing-loader');
  if (loader) loader.style.opacity = '0';

  // Teardown on Livewire navigation away
  document.addEventListener('livewire:navigated', () => {
    if (!document.body.contains(renderer.domElement)) {
      window[KEY].scroll?.kill();
      window[KEY].raycaster?.destroy();
      io.disconnect();
      dispose();
      delete window[KEY];
    }
  });

  return window[KEY];
}

// Auto-init once DOM ready.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initLanding);
} else {
  initLanding();
}
