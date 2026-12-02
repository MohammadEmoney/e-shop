import * as THREE from 'three';
import { scene } from './scene';

/**
 * store.js — builds the static "store" environment: a rounded floor, soft
 * pastel shelves, a dreamy backdrop and ambient floating shapes/clouds.
 * Static geometry; products are added by products.js.
 */
const PASTELS = {
  peach: 0xffe5d9,
  mint: 0xd8f3dc,
  babyBlue: 0xcde7f0,
  cream: 0xfff8f0,
  coral: 0xff9aa2,
};

function roundedBox(w, h, d, color, x = 0, y = 0, z = 0) {
  const geo = new THREE.BoxGeometry(w, h, d);
  const mat = new THREE.MeshStandardMaterial({ color, roughness: 0.6 });
  const mesh = new THREE.Mesh(geo, mat);
  mesh.position.set(x, y, z);
  return mesh;
}

function makeCloud(x, y, z, scale = 1) {
  const group = new THREE.Group();
  const mat = new THREE.MeshStandardMaterial({
    color: 0xffffff,
    emissive: 0xcde7f0,
    emissiveIntensity: 0.15,
    roughness: 1,
  });
  const blob = (sx, sy, sz, px, py) => {
    const m = new THREE.Mesh(new THREE.SphereGeometry(1, 20, 20), mat);
    m.scale.set(sx, sy, sz);
    m.position.set(px, py, 0);
    group.add(m);
  };
  blob(1.2, 0.7, 0.7, 0, 0);
  blob(0.8, 0.6, 0.6, 1, 0.1);
  blob(0.9, 0.6, 0.6, -1, 0.1);
  group.position.set(x, y, z);
  group.scale.setScalar(scale);
  return group;
}

/**
 * Build the store environment. Returns the cloud meshes (for parallax) and a
 * list of stop positions where product groups are anchored along the scroll path.
 */
export function buildStore() {
  const store = new THREE.Group();

  // Floor
  const floor = roundedBox(90, 0.5, 70, PASTELS.cream);
  floor.position.y = -0.25;
  floor.receiveShadow = true;
  store.add(floor);

  // Soft pastel shelves
  const shelves = [PASTELS.mint, PASTELS.babyBlue, PASTELS.peach, PASTELS.coral];
  shelves.forEach((color, i) => {
    const shelf = roundedBox(6, 0.4, 2.4, color, 0, 0.2, -6 + i * 4);
    shelf.castShadow = true;
    store.add(shelf);
  });

  // Floating clouds (ambient particles / parallax)
  const clouds = [];
  for (let i = 0; i < 10; i++) {
    const c = makeCloud((i % 5 - 2) * 8, 3 + (i % 3), -10 - i * 3, 0.6 + (i % 3) * 0.3);
    clouds.push(c);
    store.add(c);
  }

  scene.add(store);

  // Stop positions (camera targets) along the walk-through
  const stops = [
    { pos: [0, 3, 24], look: [0, 1.4, 0] },
    { pos: [0, 2.6, 12], look: [0, 1.3, -1] },
    { pos: [0, 2.4, 2], look: [0, 1.3, -1] },
    { pos: [0, 2.4, -6], look: [0, 1.4, -6] },
    { pos: [0, 2.4, -14], look: [0, 1.4, -10] },
  ];

  return { clouds, stops };
}
