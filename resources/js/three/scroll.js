import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { camera } from './scene';

gsap.registerPlugin(ScrollTrigger);

/**
 * scroll.js — drives the camera along the store via a scrubbed GSAP timeline.
 * Returns { kill } so the entry point can clean up on navigation away.
 */
export function initScroll(stops, clouds, onStopChange) {
  // Build camera keyframes from the 4-5 stops.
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
    defaults: { ease: 'none' },
  });

  tl.to(camera.position, {
    keyframes: Object.values(posKeys).map((p) => ({ x: p.x, y: p.y, z: p.z })),
  });

  // Subtle cloud parallax
  clouds.forEach((c, i) => {
    tl.fromTo(
      c.position,
      { y: c.position.y },
      { y: c.position.y - 1.5, ease: 'none' },
      0,
    );
  });

  return {
    kill() {
      tl.kill();
      ScrollTrigger.getAll().forEach((st) => st.kill());
    },
  };
}
