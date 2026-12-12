import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { sky } from './sky';
import { lighting } from './lighting';

/**
 * scene.js — owns the renderer, camera, lights, orbit controls, resize and the
 * requestAnimationFrame loop. The rest of the app imports `scene`, `camera`
 * and helpers from here so there is exactly one WebGL context per page.
 */

export const scene = new THREE.Scene();
scene.background = new THREE.Color('#FFF8F0');

// Gradient sky will be initialized separately via sky()

export const camera = new THREE.PerspectiveCamera(
  60, window.innerWidth / window.innerHeight, 0.1, 2000,
);

// Default camera position - products will orbit around this
camera.position.set(0, 4, 14);

export const renderer = new THREE.WebGLRenderer({
  antialias: true,
  alpha: false,
});

const pixelRatio = Math.min(window.devicePixelRatio, 2);
renderer.setPixelRatio(pixelRatio);
renderer.setSize(window.innerWidth, window.innerHeight);
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

function onResize() {
  camera.aspect = window.innerWidth / window.innerHeight;
  camera.updateProjectionMatrix();
  renderer.setSize(window.innerWidth, window.innerHeight);
}

/**
 * Mount the renderer canvas into `container` (a <canvas id="landing-canvas">)
 * and keep it sized to the viewport. Sets up orbit controls.
 */
export function mount(container) {
  if (!container) return;
  container.replaceWith(renderer.domElement);
  renderer.domElement.id = 'landing-canvas';
  renderer.domElement.style.position = 'fixed';
  renderer.domElement.style.inset = '0';
  renderer.domElement.style.zIndex = '1';

  // Orbit controls with gentle limits
  const controls = new OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.08;
  controls.maxPolarAngle = Math.PI / 2.3; // limit to "above" view
  controls.minPolarAngle = Math.PI / 4.5;
  controls.maxAzimuthAngle = Math.PI;
  controls.minAzimuthAngle = -Math.PI;
  controls.enablePan = false;

  window.addEventListener('resize', onResize);
}

/**
 * Lights: soft hemisphere + directional key light + rim light so the pastel
 * store reads bright and airy (no dark cyberpunk shadows).
 */
export function addLights() {
  const hemi = new THREE.HemisphereLight(0xffffff, 0xffe5d9, 1.1);
  const key = new THREE.DirectionalLight(0xffffff, 1.2);
  key.position.set(10, 20, 12);
  key.castShadow = true;
  key.shadow.mapSize.width = 1024;
  key.shadow.mapSize.height = 1024;

  const rim = new THREE.PointLight(0xff9aa2, 0.6, 60);
  rim.position.set(-12, 8, -6);

  scene.add(hemi, key, rim);
}

/**
 * Runs the RAF loop until the page navigates away or is hidden.
 * `onFrame` receives (delta, elapsed, camera, scene).
 */
export function animate(onFrame) {
  const clock = new THREE.Clock();

  const loop = () => {
    if (window.__landingStopped) return;
    const dt = clock.getDelta();
    const t = clock.elapsedTime;
    onFrame?.(dt, t, camera, scene);
    renderer.render(scene, camera);
    requestAnimationFrame(loop);
  };
  loop();
}

/** Dispose the whole renderer context (used on teardown). */
export function dispose() {
  window.removeEventListener('resize', onResize);
  renderer.dispose();
}