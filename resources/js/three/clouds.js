import * as THREE from 'three';
import { scene } from './scene';

/**
 * clouds.js — enhanced dreamy floating clouds for the nursery sky.
 * Returns cloud meshes array for parallax and animation.
 */

const CLOUD_PALETTE = [0xffffff, 0xffe5d9, 0xFDF3C7];

function makeCloud(x, y, z, scale = 1) {
  const group = new THREE.Group();

  // Soft white cloud material with slight tint
  const mat = new THREE.MeshStandardMaterial({
    color: 0xffffff,
    emissive: 0xcde7f0,
    emissiveIntensity: 0.08,
    roughness: 0.9,
  });

  // Multiple spheres to make a cloud blob
  const blob = (sx, sy, sz, px, py) => {
    const m = new THREE.Mesh(new THREE.SphereGeometry(1, 20, 20), mat);
    m.scale.set(sx, sy, sz);
    m.position.set(px, py, 0);
    group.add(m);
  };

  // Randomized cloud shape
  blob(1.3, 0.8, 0.8, 0, 0);
  blob(0.9, 0.6, 0.7, 1.2, 0.3);
  blob(0.8, 0.5, 0.9, -1.2, 0.2);
  blob(1.1, 0.7, 0.6, 0.5, -0.2);
  blob(0.7, 0.4, 0.8, -0.8, -0.3);

  group.position.set(x, y, z);
  group.scale.setScalar(scale);

  // Add slight random drift offset to initial position
  group.userData.driftSpeed = 0.001 + Math.random() * 0.003;
  group.userData.driftDirection = Math.random() < 0.5 ? -1 : 1;

  return group;
}

export function initClouds(count = 10) {
  const clouds = [];

  for (let i = 0; i < count; i++) {
    const i5 = i % 5;
    const i3 = i % 3;
    const c = makeCloud(
      (i5 - 2) * 8,
      2.5 + i3 * 1.2,
      -8 - i * 2.5,
      0.5 + i3 * 0.2,
    );
    clouds.push(c);
    scene.add(c);
  }

  return clouds;
}

/**
 * Update cloud positions during RAF loop for drifting effect.
 * @param {THREE.Group[]} clouds - the cloud meshes array
 * @param {number} t - elapsed time in seconds
 */
export function animateClouds(clouds, t) {
  clouds.forEach((c, i) => {
    const speed = c.userData.driftSpeed * (i + 1);
    const direction = c.userData.driftDirection;
    c.position.y += Math.sin(t * speed * direction) * 0.002;
    c.position.x += Math.sin(t * speed * 0.7 * direction) * 0.001;
  });
}