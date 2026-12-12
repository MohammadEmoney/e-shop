import * as THREE from 'three';

/**
 * lighting.js — creates the soft three-point lighting setup for the nursery scene.
 * Warm key light, soft fill, gentle rim light — all pastel-friendly with
 * soft shadows where needed.
 */

export function initLights(scene) {
  // Warm key light (main direction)
  const key = new THREE.DirectionalLight(0xffffff, 1.0);
  key.position.set(15, 25, 15);
  key.castShadow = true;
  key.shadow.mapSize.width = 1024;
  key.shadow.mapSize.height = 1024;
  key.shadow.radius = 4;
  key.shadow.bias = -0.0001;

  // Soft fill light (gentle opposite)
  const fill = new THREE.DirectionalLight(0xffffff, 0.4);
  fill.position.set(-10, 10, -8);
  fill.castShadow = false;

  // Gentle rim/halo light from behind
  const rim = new THREE.PointLight(0xff9aa2, 0.5, 50);
  rim.position.set(-12, 6, -6);

  // Very soft hemisphere ambient
  const hemi = new THREE.HemisphereLight(0xfdf3c7, 0xcde7f0, 0.9);

  scene.add(key, fill, rim, hemi);

  return { key, fill, rim, hemi };
}