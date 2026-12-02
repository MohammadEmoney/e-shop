import * as THREE from 'three';
import { camera, renderer } from './scene';

/**
 * raycaster.js — pointer hover + click selection on product meshes.
 * Hover: scales the mesh up and toggles a floating HTML tooltip.
 * Click: dispatches a browser CustomEvent('product-selected', { detail: { id } })
 * that the Livewire view bridges to selectProduct(). Using a native browser
 * event keeps the 3D layer fully decoupled from Livewire (cleaner than
 * reaching into $wire from the render loop).
 */
export function initRaycaster(meshes, getTooltip) {
  const raycaster = new THREE.Raycaster();
  const pointer = new THREE.Vector2(-2, -2);
  
  let hovered = null;

  const onClick = (event) => {
    setPointer(event);
    raycaster.setFromCamera(pointer, camera);
    const hit = raycaster.intersectObjects(meshes, true)[0];
    if (hit) {
      const root = hit.object.userData.productId
        ? hit.object
        : hit.object.parent;
      if (root?.userData?.productId) {
        window.dispatchEvent(new CustomEvent('product-selected', {
          detail: { id: root.userData.productId },
        }));
      }
    }
  };

  const onMove = (event) => {
    setPointer(event);
    raycaster.setFromCamera(pointer, camera);
    const hit = raycaster.intersectObjects(meshes, true)[0];
    const id = hit?.object?.userData?.productId ?? hit?.object?.parent?.userData?.productId ?? null;

    if (id !== hovered) {
      if (hovered !== null) resetMesh(meshes, hovered);
      hovered = id;
      if (id !== null) {
        scaleMesh(meshes, id, 1.12);
        renderer.domElement.style.cursor = 'pointer';
        const p = getTooltip?.(id);
        if (p) showTooltip(p);
      } else {
        renderer.domElement.style.cursor = 'default';
        hideTooltip();
      }
    }
  };

  function setPointer(e) {
    const rect = renderer.domElement.getBoundingClientRect();
    pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
    pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
  }
  function findMesh(id) {
    return meshes.find((m) => m.userData?.productId === id);
  }
  function scaleMesh(list, id, s) {
    const m = findMesh(id);
    if (m) m.scale.setScalar(s);
  }
  function resetMesh(list, id) {
    const m = findMesh(id);
    if (m) m.scale.setScalar(1);
  }
  function showTooltip(p) {
    const el = document.getElementById('landing-tooltip');
    if (el) { el.innerHTML = p; el.style.opacity = 1; }
  }
  function hideTooltip() {
    const el = document.getElementById('landing-tooltip');
    if (el) el.style.opacity = 0;
  }

  renderer.domElement.addEventListener('click', onClick);
  renderer.domElement.addEventListener('pointermove', onMove);

  return {
    setPointer,
    reset() {
      if (hovered !== null) resetMesh(meshes, hovered);
      hovered = null; hideTooltip(); renderer.domElement.style.cursor = 'default';
    },
    destroy() {
      renderer.domElement.removeEventListener('click', onClick);
      renderer.domElement.removeEventListener('pointermove', onMove);
    },
  };
}
