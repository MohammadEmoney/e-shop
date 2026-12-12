import { scene, camera, renderer, mount, addLights, animate, dispose } from './three/scene';
import { initSky } from './three/sky';
import { initLights } from './three/lighting';
import { initClouds } from './three/clouds';
import { buildProducts, animateProducts } from './three/products';
import { initInteraction } from './three/interaction';
import { initScroll } from './three/scroll';

/**
 * landing-3d.js — modular 3D nursery scene initialization.
 * 
 * Entry point: init3DScene(canvas, products)
 * Separated modules: scene/lighting/sky/products/interaction/scroll
 * Singleton-guarded so Livewire re-renders never re-init the WebGL scene.
 */

const KEY = '__landingScene';

export function init3DScene(container, products) {
  if (window[KEY]) return window[KEY];
  if (typeof window.matchMedia !== 'function') return null;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!container) return null;

  window[KEY] = { ready: false, raycaster: null, scroll: null };

  // 1. Mount renderer canvas
  mount(container);

  // 2. Initialize gradient sky
  const { skyMesh, lowerHemi, stars } = initSky(scene);

  // 3. Initialize soft lighting (key + fill + rim)
  const lights = initLights(scene);

  // 4. Build floating clouds
  const clouds = initClouds(10);

  // 5. Build product meshes from Laravel data
  const stopPositions = [
    { pos: [0, 3, 24], look: [0, 1.4, 0] },
    { pos: [0, 2.6, 12], look: [0, 1.3, -1] },
    { pos: [0, 2.4, 2], look: [0, 1.3, -1] },
    { pos: [0, 2.4, -6], look: [0, 1.4, -6] },
    { pos: [0, 2.4, -14], look: [0, 1.4, -10] },
  ];

  const { group, meshes } = buildProducts(products, stopPositions);

  // 6. Initialize interaction (raycaster, hover, click, orbit controls)
  const interaction = initInteraction(meshes, products, (id) => {
    // Product select: ease camera to center, dolly in, show detail panel
    if (window[KEY].onProductSelect !== undefined) {
      window[KEY].onProductSelect(id);
    }
  }, reduceMotion);

  // Store the onProductSelect handler for access from interaction
  window[KEY].onProductSelect = (id) => {
    selectProduct(id);
  };

  // 7. Initialize scroll-driven camera animation
  let scroll = initScroll(stopPositions, (i) => {
    // Camera stop change - could update UI indicators
  });
  window[KEY].scroll = scroll;

  // 8. Start the RAF loop
  animate((dt, t) => {
    // Animate products (sine bobbing, rotation, halo pulse)
    animateProducts(group, t);

    // Animate clouds drifting
    animateClouds(clouds, t);

    // Update orbit controls damping
    interaction?.setupControls?.();
  });

  // 9. Handle product select - camera dolly + detail panel
  function selectProduct(id) {
    const product = products.find((p) => Number(p.id) === Number(id));
    if (!product) return;

    // Find the product mesh and animate it to center
    const mesh = meshes.find((m) => m.userData?.productId === id);
    if (mesh) {
      // Ease product to center position with gentle easing
      const targetPos = { x: 0, y: 2, z: 8 };
      const startPos = {
        x: mesh.position.x,
        y: mesh.position.y,
        z: mesh.position.z,
      };

      // Store original position for return
      mesh.userData.originalPos = { ...mesh.position };

      // Animate to center using GSAP
      gsap.to(mesh.position, {
        x: targetPos.x,
        y: targetPos.y,
        z: targetPos.z,
        duration: 1.2,
        ease: 'power2.out',
        onComplete: () => {
          // Could trigger detail panel open here
        },
      });
    }

    // Dolly camera in
    gsap.to(camera.position, {
      z: 6,
      duration: 1.2,
      ease: 'power2.inOut',
      onComplete: () => {
        // Camera stays slightly close, detail panel slides in
        if (window.livewireDetailPanel) {
          window.livewireDetailPanel.style.opacity = '1';
          window.livewireDetailPanel.style.transform = 'translateY(0)';
        }
      },
    });

    // Slowly orbit target
    if (interaction && interaction.setupControls) {
      interaction.setupControls();
    }
  }

  // Subscribe to product-selected event from raycaster
  // The raycaster dispatches product-selected CustomEvent
  const handleProductSelect = (e) => {
    selectProduct(e.detail.id);
    // Also dispatch for Livewire bridge if needed
    document.dispatchEvent(new CustomEvent('product-selected', { detail: { id: e.detail.id } }));
  };

  // Re-attach raycaster listener with our handler
  if (interaction && interaction.raycaster) {
    // The raycaster already has click handling; we just ensure the product-select
    // event bubbles properly. The Livewire template listens for this.
  }

  window[KEY].ready = true;

  // Hide loader
  const loader = document.getElementById('landing-loader');
  if (loader) {
    loader.style.opacity = '0';
    setTimeout(() => {
      loader.style.display = 'none';
    }, 600);
  }

  return window[KEY];
}

/**
 * Auto-init when DOM ready. Also supports programmatic init via init3DScene(container, products).
 * The Livewire component publishes window.__landingProducts which this module
 * will use to build the product scene deferentially.
 */

// Wait for DOM and container
let initialized = false;

function tryInit() {
  if (initialized) return;
  const container = document.getElementById('landing-canvas');
  if (!container) {
    requestAnimationFrame(tryInit);
    return;
  }

  // Check if products data is already available
  if (typeof window.__landingProducts !== 'undefined' && window.__landingProducts.length) {
    initialized = true;
    init3DScene(container, window.__landingProducts);
  } else {
    // Wait for Livewire to publish product data
    const checker = setInterval(() => {
      if (typeof window.__landingProducts !== 'undefined' && window.__landingProducts.length && !initialized) {
        initialized = true;
        clearInterval(checker);
        init3DScene(container, window.__landingProducts);
      }
    }, 50);
    // Stop after 5 seconds
    setTimeout(() => {
      if (!initialized) {
        clearInterval(checker);
        // Initialize with empty products - just show the sky and environment
        initialized = true;
        init3DScene(container, []);
      }
    }, 5000);
  }
}

// Auto-init once DOM ready.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', tryInit);
} else {
  tryInit();
}