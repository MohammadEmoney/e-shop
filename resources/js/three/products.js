import * as THREE from 'three';
import { scene } from './scene';

/**
 * products.js — builds one visible 3D product card per product with:
 * - Halo glow behind each product
 * - Gentle sine bobbing animation
 * - Slow rotation
 * - Hover: scale up + halo brightens, name tooltip fades in
 * - Click: product eases to center, camera dollies in, info overlay slides in
 * - Anchored along the scroll path using stop positions
 * - userData.productId is set on the root group so the raycaster maps clicks.
 */

const PALETTE = [0xff9aa2, 0xd8f3dc, 0xcde7f0, 0xffe5d9, 0xfdf3c7];

function loadTexture(url) {
  return new THREE.TextureLoader().load(url, undefined, undefined, () => null);
}

export function buildProducts(products, stopPositions, onProductSelect) {
  const group = new THREE.Group();
  const meshes = [];
  const loader = new THREE.TextureLoader();

  products.forEach((product, i) => {
    const stop = stopPositions[i % stopPositions.length];
    const color = PALETTE[i % PALETTE.length];

    // Root group carrying the product id (raycast target).
    const root = new THREE.Group();
    root.userData.productId = product.id;

    // Card body (pastel rounded box look via box + soft mat).
    const body = new THREE.Mesh(
      new THREE.BoxGeometry(1.6, 2.0, 0.12),
      new THREE.MeshStandardMaterial({ color, roughness: 0.5 }),
    );
    body.position.y = 1.0;
    body.castShadow = true;
    body.receiveShadow = true;
    root.add(body);

    // Front image plane (product photo).
    const imgUrl = product.image && product.image.startsWith('/') ? product.image : null;
    const texture = imgUrl ? loader.load(imgUrl, undefined, undefined, () => null) : null;
    const plane = new THREE.Mesh(
      new THREE.PlaneGeometry(1.44, 1.84),
      new THREE.MeshBasicMaterial({
        map: texture,
        toneMapped: false,
        transparent: true,
      })
    );
    plane.position.set(0, 1.0, 0.065);
    plane.castShadow = false;
    root.add(plane);

    // Halo glow behind the product
    const haloGeometry = new THREE.PlaneGeometry(1.8, 2.2);
    const haloMaterial = new THREE.MeshBasicMaterial({
      color: color,
      opacity: 0.4,
      transparent: true,
      depthWrite: false,
    });
    const halo = new THREE.Mesh(haloGeometry, haloMaterial);
    halo.position.z = -0.08;
    halo.rotation.x = -0.3;
    root.add(halo);

    // Store reference for animation
    root.userData = {
      productId: product.id,
      halo,
      baseColor: color,
      bobBaseY: 1.0 + (Math.random() - 0.5) * 0.1,
    };

    // Position along scroll path
    root.position.set(stop.pos[0], stop.pos[1], stop.pos[2]);
    root.scale.setScalar(1);

    // Add subtle rotation hint - will be animated in the RAF loop
    root.userData.rotationSpeed = (Math.random() - 0.5) * 0.01;

    group.add(root);
    meshes.push(root);
  });

  scene.add(group);

  // Return with animation references
  return { group, meshes };
}

/**
 * Animates all product roots (called from the main RAF loop).
 * Updates sine bobbing and rotation for each product.
 * @param {number} t - elapsed time in seconds
 * @param {THREE.Group} group - the product group returned from buildProducts
 */
export function animateProducts(group, t) {
  if (!group) return;

  group.children.forEach((root) => {
    const ud = root.userData;
    if (!ud) return;

    // Sine bobbing
    const bobAmplitude = 0.08;
    const bobFrequency = 0.5;
    root.position.y = ud.bobBaseY + Math.sin(t * bobFrequency + ud.productId * 0.1) * bobAmplitude;

    // Slow rotation
    root.rotation.y += (ud.rotationSpeed || 0) * 0.016;
    root.rotation.x += (ud.rotationSpeed || 0) * 0.008;

    // Halo pulse (subtle opacity breathe)
    if (ud.halo) {
      const pulse = 0.3 + 0.1 * Math.sin(t * 1.5);
      ud.halo.material.opacity = Math.max(0.1, Math.min(0.5, pulse));
    }
  });
}