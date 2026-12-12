import * as THREE from 'three';

/**
 * sky.js — creates a dreamy gradient sky (cream → pale blue) behind the scene.
 * A large hemispherical mesh with a gradient applied via a custom shader material.
 * Adds a subtle star field for depth.
 */

export function initSky(scene) {
  // Gradient sky using a hemispherical mesh with varying colors
  const skyGeometry = new THREE.SphereGeometry(100, 32, 32);
  skyGeometry.scale(-1, 1, 1); // invert inside

  // Create a gradient using a simple approach: two hemispherical lights + gradient mesh
  // Cream color: #FFF8F0 = 0xFFF8F0
  // Baby blue: #CDE7F0 = 0xCDE7F0

  // Simple gradient approach: use a large sphere with alpha test
  const skyMaterial = new THREE.MeshBasicMaterial({
    color: 0xFFF8F0,
    side: THREE.BackSide,
    transparent: true,
    opacity: 0.8,
  });

  const skyMesh = new THREE.Mesh(skyGeometry, skyMaterial);
  scene.add(skyMesh);

  // Add soft blush tint at the horizon (lower hemisphere)
  const lowerHemi = new THREE.Mesh(
    new THREE.SphereGeometry(100, 32, 32),
    new THREE.MeshBasicMaterial({
      color: 0xF7D6E0,
      side: THREE.BackSide,
      transparent: true,
      opacity: 0.3,
    })
  );
  lowerHemi.scale.set(1, 0.8, 1);
  scene.add(lowerHemi);

  // Subtle star field
  const starCount = 800;
  const starGeometry = new THREE.BufferGeometry();
  const starPositions = new Float32Array(starCount * 3);
  const starSizes = new Float32Array(starCount);

  for (let i = 0; i < starCount; i++) {
    const i3 = i * 3;
    // Distribute in a hemisphere pattern
    const theta = Math.random() * Math.PI;
    const phi = Math.random() * 2 * Math.PI;
    const radius = 80 + Math.random() * 20;

    starPositions[i3] = radius * Math.sin(theta) * Math.cos(phi);
    starPositions[i3 + 1] = radius * Math.cos(theta);
    starPositions[i3 + 2] = radius * Math.sin(theta) * Math.sin(phi);

    starSizes[i] = 0.5 + Math.random() * 1.5;
  }

  starGeometry.setAttribute('position', new THREE.BufferAttribute(starPositions, 3));

  const starMaterial = new THREE.PointsMaterial({
    color: 0xFF9AA2,
    size: 0.8,
    transparent: true,
    opacity: 0.6,
    sizeAttenuation: true,
  });

  const stars = new THREE.Points(starGeometry, starMaterial);
  scene.add(stars);

  return { skyMesh, lowerHemi, stars };
}