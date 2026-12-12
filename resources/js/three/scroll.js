import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { camera } from './scene';

gsap.registerPlugin(ScrollTrigger);

/**
 * scroll.js — drives the camera along the store via a scrubbed GSAP timeline.
 * Returns { kill } so the entry point can clean up on navigation away.
 * Updated for the new gradient sky and softer camera movement.
 */
export function initScroll(stops, onStopChange) {
  const posKeys = {};
  const lookKeys = {};
  stops.forEach((s, i) => {
    posKeys[i] = { x: s.pos[0], y: s.pos[1], z: s.pos[2] };
    lookKeys[i] = { x: s.look[0], y: s.look[1], z: s.look[2] };
  });

  const tl = gsap.timeline({
    scrollTrigger: {
      trigger: '#landing-scroll',
      start: 'top top',
      end: 'bottom bottom',
      scrub: 1,
      onUpdate(self) {
        const i = Math.min(stops.length - 1, Math.floor(self.progress * stops.length));
        onStopChange?.(i);
      },
    },
    defaults: { ease: 'power2.out' },
  });

  tl.to(camera.position, {
    keyframes: Object.values(posKeys).map((p) => ({ x: p.x, y: p.y, z: p.z })),
  });

  // Soft look-at targets for each stop
  tl.to(camera.lookAt.bind(camera), {
    keyframes: Object.values(lookKeys).map((l) => ({ x: l.x, y: l.y, z: l.z })),
    ease: 'power2.out',
  });

  // Subtle cloud parallax (already handled in the RAF loop now)
  // The timeline just ensures we're at the right scroll position

  return {
    kill() {
      tl.kill();
      ScrollTrigger.getAll().forEach((st) => st.kill());
    },
  };
}