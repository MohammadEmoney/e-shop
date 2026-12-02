# resources/js/three — 3D store landing page

A plain Three.js (no React/Fiber) scroll-driven "3D store" for the baby-clothes
landing page (`/3d`). GSAP ScrollTrigger moves the camera through a pastel store
as the user scrolls; clicking a product opens a Livewire detail panel.

## Files

- `scene.js` — WebGL renderer, camera, lights, resize, RAF loop (single context).
- `store.js` — static store environment: cream floor, pastel shelves, clouds, and the camera "stop" positions.
- `products.js` — one 3D object per product; loads a `.glb` if present, else a pastel placeholder box; sets `userData.productId`.
- `scroll.js` — GSAP ScrollTrigger timeline scrubbing `camera.position` across the stops.
- `raycaster.js` — pointer hover (scale + tooltip) and click (dispatches `product-selected`).
- `landing-3d.js` — entry point; singleton-guarded so Livewire re-renders never re-init the scene.

## How to add a real 3D product model

Drop a glTF model at `storage/app/public/models/{product-slug}.glb`
(for example `storage/app/public/models/white-onesie.glb`). The loader in
`products.js` requests `/models/{slug}.glb` and swaps the placeholder box for
the model when it loads. No code change needed. Convert/shrink models with
`gltf-pipeline`; prefer a single `.glb` (with embedded textures) for fast loading.

## Placeholder environment

Until you provide models, the scene shows: a large cream floor plane, four soft
pastel shelves (mint/baby-blue/peach/coral), ten floating pastel "clouds", and
pastel rounded-box product placeholders arranged along the scroll path. Soft
hemisphere + directional lighting, white-ish cream background.
