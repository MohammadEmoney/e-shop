import * as THREE from 'three';
import { camera, renderer } from './scene';
import { initRaycaster } from './raycaster';
import { animateProducts } from './products';

/**
 * interaction.js — handles:
 * - Pointer hover/click on products (via raycaster)
 * - Orbit controls with gentle limits
 * - Subtle mouse parallax on the scene
 * - Product center-on-click animation
 */

let controls = null;
let raycaster = null;
let tooltipEl = null;
let isReducedMotion = false;

// Mouse parallax state
const mouse = { x: 0, y: 0 };
let lastMouseTime = 0;

export function initInteraction(meshes, products, onProductSelect, reduceMotion = false) {
  isReducedMotion = reduceMotion;

  // Initialize raycaster for hover/click
  raycaster = initRaycaster(meshes, (id) => {
    const p = products.find((x) => Number(x.id) === Number(id));
    return p ? `<strong>${p.name}</strong><span>${p.price}</span>` : '';
  });

  // Tooltip host
  const tooltipContainer = document.getElementById('landing-tooltip');
  if (tooltipContainer) {
    tooltipEl = tooltipContainer;
  } else {
    tooltipEl = document.createElement('div');
    tooltipEl.id = 'landing-tooltip';
    tooltipEl.className = 'landing-tooltip';
    tooltipEl.style.position = 'fixed';
    tooltipEl.style.bottom = '24px';
    tooltipEl.style.left = '50%';
    tooltipEl.style.transform = 'translateX(-50%)';
    tooltipEl.style.background = 'rgba(255, 255, 255, 0.95)';
    tooltipEl.style.padding = '8px 12px';
    tooltipEl.style.borderRadius = '999px';
    tooltipEl.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    tooltipEl.style.zIndex = '10';
    tooltipEl.style.opacity = '0';
    tooltipEl.style.transition = 'opacity 0.15s ease';
    document.body.appendChild(tooltipEl);
  }

  // Orbit controls setup - will be attached after mount
  function setupControls() {
    if (!controls) {
      controls = new THREE.OrbitControls(camera, renderer.domElement);
      controls.enableDamping = true;
      controls.dampingFactor = 0.08;
      controls.maxPolarAngle = Math.PI / 2.3;
      controls.minPolarAngle = Math.PI / 4.5;
      controls.maxAzimuthAngle = Math.PI;
      controls.minAzimuthAngle = -Math.PI;
      controls.enablePan = false;
    }
  }

  // Mouse move parallax - subtle scene tilt
  let parallaxTicking = false;
  function onMouseMove(event) {
    const rect = renderer.domElement.getBoundingClientRect();
    mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

    if (!parallaxTicking) {
      window.requestAnimationFrame(updateParallax);
      parallaxTicking = true;
    }
  }

  function updateParallax() {
    // Subtle tilt based on mouse position
    if (controls) {
      controls.target.x = mouse.y * 0.05;
      controls.target.y = mouse.x * -0.05;
      controls.update();
    }
    parallaxTicking = false;
  }

  // Event listeners
  renderer.domElement.addEventListener('pointermove', onMouseMove);
  renderer.domElement.addEventListener('click', (event) => {
    raycaster.setFromCamera(mouse, camera);
    const hit = raycaster.intersectObjects(meshes, true)[0];
    if (hit) {
      const root = hit.object.userData.productId
        ? hit.object
        : hit.object.parent;
      if (root?.userData?.productId && onProductSelect) {
        onProductSelect(root.userData.productId);
      }
    }
  });

  // Handle reduced motion
  if (isReducedMotion) {
    if (controls) {
      controls.enabled = false;
    }
  }

  return {
    setupControls,
    raycaster,
    tooltipEl,
    updateParallax,
    toggleReducedMotion(enabled) {
      isReducedMotion = enabled;
      if (controls) {
        controls.enabled = !enabled;
      }
    },
  };
}

/**
 * Hover highlight - scales mesh up and brightens halo.
 * Called from raycaster or separately.
 * @param {THREE.Group[]} meshes - product meshes
 * @param {number} id - product id
 * @param {boolean} highlight - true to highlight, false to remove
 */
export function setProductHighlight(meshes, id, highlight) {
  const mesh = meshes.find((m) => m.userData?.productId === id);
  if (!mesh) return;

  const scale = highlight ? 1.08 : 1.0;
  mesh.scale.setScalar(scale);

  // Brighten halo if present
  const halo = mesh.userData?.halo;
  if (halo) {
    const opacity = highlight ? 0.6 : 0.3;
    halo.material.opacity = opacity;
  }
}

/** Reset all product highlights. */
export function resetHighlights(meshes) {
  meshes.forEach((m) => {
    m.scale.setScalar(1);
    if (m.userData?.halo) {
      m.userData.halo.material.opacity = 0.3;
    }
  });
}

/** Dispose interaction event listeners. */
export function destroy() {
  if (renderer.domElement) {
    renderer.domElement.removeEventListener('pointermove', () => {});
    renderer.domElement.removeEventListener('click', () => {});
  }
}