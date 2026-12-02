import * as THREE from 'three';
import { scene } from './scene';

/**
 * products.js — builds one visible 3D product card per product and anchors it
 * along the scroll path. Each card is a pastel rounded box with the product
 * image on a front plane (when available) and a floating HTML price tag.
 * userData.productId is set on the root group so the raycaster maps clicks.
 */
const PALETTE = [0xff9aa2, 0xd8f3dc, 0xcde7f0, 0xffe5d9, 0xf9c8d3];

function loadTexture(url) {
  return new THREE.TextureLoader().load(url, undefined, undefined, () => null);
}

export function buildProducts(products, stopPositions) {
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
    body.position.y = 1.0; // centre the card vertically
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
      }),
    );
    plane.position.set(0, 1.0, 0.065);
    root.add(plane);

    root.position.set(stop.pos[0], stop.pos[1], stop.pos[2]);
    root.scale.setScalar(1);
    group.add(root);
    meshes.push(root);
  });

  scene.add(group);
  return { group, meshes };
}
