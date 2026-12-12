# Floating Dual-Cube Component — Reusable Starter Kit

A self-contained, framework-agnostic extraction of the **seamless dual-theme 3D halftone floating cubes** viewport from C28 Studios.

- **Zero framework dependencies** — drop into plain HTML, React/Next.js, Vue, Astro, or Laravel without requiring Tailwind CSS.
- **Zero box seam on any dark/light grid** — uses `#000000` / `#FFFFFF` chroma-clean video grounds with CSS `mix-blend-mode: lighten` (dark) and `mix-blend-mode: darken` (light) over a live CSS architectural grid.
- **Mathematically seamless 12 s loop** — 360 frames @ 30 fps (`frame[360] === frame[0]`), time-synced dark ↔ light crossfade, lazy inactive-theme loading, viewport/tab auto-pause, `prefers-reduced-motion` support, and `±6px` desktop parallax.

---

## 1. Files to Copy Into Your New Project

Copy these **8 generated media files** from `c28studios/public/media/` into your new project's `media/` (or `public/media/`) folder:

```text
your-project/
├── index.html
├── floating-cubes.css
├── floating-cubes.js
└── media/
    ├── hero-cubes-dark.mp4
    ├── hero-cubes-dark.webm
    ├── hero-cubes-dark-poster.webp
    ├── hero-cubes-dark-poster.jpg
    ├── hero-cubes-light.mp4
    ├── hero-cubes-light.webm
    ├── hero-cubes-light-poster.webp
    └── hero-cubes-light-poster.jpg
```

> [!TIP]
> If your new project is **dark-only** (or **light-only**), you only need the 4 files for that theme — remove the other `<video>` element and the controller still works cleanly.

---

## 2. Reusable HTML Markup

Change `data-theme="dark"` to `data-theme="light"` to boot in light mode. The top HUD bar and bottom-right playback button are optional — remove them if you want the pure floating cubes on the grid.

```html
<section
  id="floatingCubeStage"
  class="fc-stage"
  data-theme="dark"
  aria-label="Interactive 3D floating cubes viewport"
>
  <!-- Optional Top Telemetry HUD -->
  <div class="fc-hud-top" aria-hidden="false">
    <span class="fc-hud-chip">
      <span class="fc-hud-pulse" aria-hidden="true"></span>
      <span>ALL SYSTEMS OPERATIONAL</span>
    </span>

    <div class="fc-hud-chip fc-meter" data-fc-meter aria-hidden="true">
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar is-active"></span>
      <span class="fc-meter-bar"></span>
      <span class="fc-meter-bar"></span>
      <span class="fc-meter-bar"></span>
      <span class="fc-meter-bar"></span>
    </div>
  </div>

  <!-- Synchronized Dual-Theme Video Stack -->
  <div class="fc-video-stack" data-fc-stack>
    <!-- Dark Theme Loop (#000000 ground -> blends via mix-blend-mode: lighten) -->
    <video
      class="fc-video fc-video--dark is-active"
      data-fc-video="dark"
      width="812"
      height="812"
      autoplay
      loop
      muted
      playsinline
      disablepictureinpicture
      disableremoteplayback
      preload="auto"
      poster="./media/hero-cubes-dark-poster.webp"
      data-poster-fallback="./media/hero-cubes-dark-poster.jpg"
      aria-label="Dual rotating 3D dot-matrix cubes animation"
    >
      <source src="./media/hero-cubes-dark.mp4" type="video/mp4" />
      <source src="./media/hero-cubes-dark.webm" type="video/webm" />
    </video>

    <!-- Light Theme Loop (#FFFFFF ground -> blends via mix-blend-mode: darken; lazy-loaded) -->
    <video
      class="fc-video fc-video--light"
      data-fc-video="light"
      width="812"
      height="812"
      loop
      muted
      playsinline
      disablepictureinpicture
      disableremoteplayback
      preload="none"
      poster="./media/hero-cubes-light-poster.webp"
      data-poster-fallback="./media/hero-cubes-light-poster.jpg"
      aria-label="Dual rotating 3D dot-matrix cubes animation"
      aria-hidden="true"
    >
      <source data-src="./media/hero-cubes-light.mp4" type="video/mp4" />
      <source data-src="./media/hero-cubes-light.webm" type="video/webm" />
    </video>
  </div>

  <!-- Optional Accessible Play/Pause Toggle -->
  <div class="fc-controls">
    <button
      type="button"
      class="fc-playback-btn"
      data-fc-toggle
      aria-pressed="false"
      aria-label="Pause background 3D cube animation"
    >
      <span data-fc-toggle-label>30 FPS • LIVE</span>
      <span data-fc-toggle-icon aria-hidden="true">II</span>
    </button>
  </div>
</section>
```

---

## 3. Standalone CSS (`floating-cubes.css`)

Customize colors, grid spacing, and viewport size via the CSS custom properties at the top of `.fc-stage`.

> [!IMPORTANT]
> Keep `isolation: isolate` on `.fc-stage` and keep `mix-blend-mode` on `.fc-video-stack` (not on the inner `<video>` elements). Putting `transform` or `will-change` on a wrapper above a blended child isolates the child and would paint an opaque square behind the cubes.

```css
/* ==========================================================================
   Floating Dual-Cube Viewport (Standalone — No Tailwind Required)
   ========================================================================== */

.fc-stage {
  /* Theme & Layout Tokens — customize to match your project */
  --fc-bg-dark: #181818;
  --fc-grid-dark: rgba(255, 255, 255, 0.055);
  --fc-bg-light: #ffffff;
  --fc-grid-light: rgba(15, 23, 42, 0.065);
  --fc-grid-size: 56px;
  --fc-max-cube-size: 580px;
  --fc-accent: #00e676;
  --fc-accent-light: #10b981;
  --fc-font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;

  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  min-height: 340px;
  isolation: isolate;

  background-color: var(--fc-bg-dark);
  background-size: var(--fc-grid-size) var(--fc-grid-size);
  background-image:
    linear-gradient(to right, var(--fc-grid-dark) 1px, transparent 1px),
    linear-gradient(to bottom, var(--fc-grid-dark) 1px, transparent 1px);
  box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.04);
}

@media (min-width: 640px)  { .fc-stage { min-height: 440px; } }
@media (min-width: 1024px) { .fc-stage { min-height: 540px; } }
@media (min-width: 1280px) { .fc-stage { min-height: 600px; } }

.fc-stage[data-theme="light"] {
  background-color: var(--fc-bg-light);
  background-image:
    linear-gradient(to right, var(--fc-grid-light) 1px, transparent 1px),
    linear-gradient(to bottom, var(--fc-grid-light) 1px, transparent 1px);
  box-shadow: inset 0 1px 0 0 rgba(15, 23, 42, 0.04);
}

/* Video Wrapper — owns mix-blend-mode so it blends directly with .fc-stage's grid */
.fc-video-stack {
  position: relative;
  width: 100%;
  height: 100%;
  max-width: var(--fc-max-cube-size);
  max-height: var(--fc-max-cube-size);
  aspect-ratio: 1 / 1;
  display: flex;
  align-items: center;
  justify-content: center;
  user-select: none;

  mix-blend-mode: lighten;
  will-change: transform;
  transition: transform 650ms cubic-bezier(0.16, 1, 0.3, 1);
}

.fc-stage[data-theme="light"] .fc-video-stack {
  mix-blend-mode: darken;
}

.fc-video-stack.is-entering {
  opacity: 0;
  transform: scale(0.985);
}

.fc-video-stack.is-entered {
  opacity: 1;
  transform: scale(1);
  transition:
    opacity 650ms cubic-bezier(0.16, 1, 0.3, 1),
    transform 650ms cubic-bezier(0.16, 1, 0.3, 1);
}

/* Stacked Dark & Light HTML5 Videos */
.fc-video {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center;
  pointer-events: none;
  will-change: opacity;
}

.fc-video--dark {
  opacity: 1;
  visibility: visible;
  z-index: 2;
  transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0s;
  /* Crush any ±2-level H.264/VP9 dark macroblock lift to true #000000 for seamless lighten keying */
  filter: contrast(1.06) brightness(0.95);
}

.fc-video--light {
  opacity: 0;
  visibility: hidden;
  z-index: 1;
  transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 220ms;
  /* Lift any ±2-level H.264/VP9 near-white pixels to true #FFFFFF for seamless darken keying */
  filter: contrast(1.04) brightness(1.03);
}

.fc-stage[data-theme="light"] .fc-video--dark {
  opacity: 0;
  visibility: hidden;
  z-index: 1;
  transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 220ms;
}

.fc-stage[data-theme="light"] .fc-video--light {
  opacity: 1;
  visibility: visible;
  z-index: 2;
  transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0s;
}

/* Optional Top HUD */
.fc-hud-top {
  position: absolute;
  top: 16px;
  left: 16px;
  right: 16px;
  z-index: 20;
  display: flex;
  align-items: center;
  justify-content: space-between;
  pointer-events: none;
}

.fc-hud-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 4px 10px;
  background-color: rgba(24, 24, 24, 0.9);
  border: 1px solid rgba(34, 197, 94, 0.35);
  color: var(--fc-accent);
  font-family: var(--fc-font-mono);
  font-size: 10px;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  font-variant-numeric: tabular-nums;
  backdrop-filter: blur(6px);
}

.fc-stage[data-theme="light"] .fc-hud-chip {
  background-color: rgba(255, 255, 255, 0.92);
  border-color: rgba(15, 23, 42, 0.18);
  color: #0f172a;
}

.fc-hud-pulse {
  width: 6px;
  height: 6px;
  display: inline-block;
  flex-shrink: 0;
  background-color: var(--fc-accent);
  animation: fcHudPulse 2.2s ease-in-out infinite;
}

.fc-stage[data-theme="light"] .fc-hud-pulse {
  background-color: var(--fc-accent-light);
}

@keyframes fcHudPulse {
  0%, 100% { opacity: 1; }
  50%      { opacity: 0.35; }
}

/* 14-Bar Telemetry Meter */
.fc-meter {
  display: none;
  gap: 4px;
  padding: 4px 8px;
}

@media (min-width: 640px) {
  .fc-meter { display: flex; }
}

.fc-meter-bar {
  width: 4px;
  height: 12px;
  display: inline-block;
  background-color: rgba(255, 255, 255, 0.2);
  transition: background-color 180ms cubic-bezier(0.16, 1, 0.3, 1), opacity 180ms ease;
}

.fc-meter-bar.is-active {
  background-color: rgba(0, 230, 118, 0.85);
}

.fc-stage[data-theme="light"] .fc-meter-bar {
  background-color: rgba(15, 23, 42, 0.14);
}

.fc-stage[data-theme="light"] .fc-meter-bar.is-active {
  background-color: rgba(16, 185, 129, 0.9);
}

/* Optional Playback Control Button */
.fc-controls {
  position: absolute;
  bottom: 12px;
  right: 16px;
  z-index: 20;
  display: flex;
  align-items: center;
}

.fc-playback-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 8px;
  cursor: pointer;
  background-color: rgba(24, 24, 24, 0.85);
  border: 1px solid rgba(255, 255, 255, 0.16);
  color: rgba(203, 213, 225, 0.82);
  font-family: var(--fc-font-mono);
  font-size: 9px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  font-variant-numeric: tabular-nums;
  backdrop-filter: blur(8px);
  opacity: 0.45;
  transition: opacity 200ms ease, border-color 200ms ease, color 200ms ease;
}

.fc-playback-btn:hover,
.fc-playback-btn:focus-visible {
  opacity: 1;
  outline: none;
  border-color: rgba(0, 230, 118, 0.6);
  color: var(--fc-accent);
}

.fc-stage[data-theme="light"] .fc-playback-btn {
  background-color: rgba(255, 255, 255, 0.88);
  border-color: rgba(15, 23, 42, 0.18);
  color: rgba(15, 23, 42, 0.72);
}

.fc-stage[data-theme="light"] .fc-playback-btn:hover,
.fc-stage[data-theme="light"] .fc-playback-btn:focus-visible {
  opacity: 1;
  border-color: rgba(5, 150, 105, 0.55);
  color: #059669;
}

/* Reduced Motion Guardrails */
@media (prefers-reduced-motion: reduce) {
  .fc-video,
  .fc-video-stack,
  .fc-meter-bar {
    transition: none !important;
  }

  .fc-hud-pulse {
    animation: none !important;
    opacity: 1 !important;
  }
}
```

---

## 4. Zero-Dependency JS Controller (`floating-cubes.js`)

Works directly as an ES module (`import { createFloatingCubeStage } from './floating-cubes.js'`) or via a regular `<script>` tag. Includes a `destroy()` cleanup method for React `useEffect` / Vue `onUnmounted` / SPA navigation.

```javascript
/**
 * Initializes a dual-theme seamless floating cube stage.
 *
 * @param {HTMLElement} stageEl - The `.fc-stage` container element
 * @param {object} [options]
 * @param {'dark'|'light'} [options.initialTheme] - Defaults to stageEl.dataset.theme || 'dark'
 * @param {number} [options.parallaxPx=6] - Max desktop pointer micro-parallax offset in px (0 to disable)
 * @param {number} [options.defaultDuration=12] - Fallback loop duration in seconds
 * @returns {{ setTheme: (mode: 'dark'|'light') => void, play: () => void, pause: () => void, toggle: () => void, destroy: () => void } | null}
 */
export function createFloatingCubeStage(stageEl, options = {}) {
  if (!stageEl) return null;

  const videoWrap = stageEl.querySelector("[data-fc-stack]");
  const darkVideo = stageEl.querySelector('[data-fc-video="dark"]');
  const lightVideo = stageEl.querySelector('[data-fc-video="light"]');
  const toggleBtn = stageEl.querySelector("[data-fc-toggle]");
  const toggleLabel = stageEl.querySelector("[data-fc-toggle-label]");
  const toggleIcon = stageEl.querySelector("[data-fc-toggle-icon]");
  const meterBars = Array.from(stageEl.querySelectorAll("[data-fc-meter] .fc-meter-bar"));

  if (!darkVideo && !lightVideo) return null;

  const videos = { dark: darkVideo, light: lightVideo };
  const DEFAULT_DURATION = options.defaultDuration ?? 12.0;
  const MAX_PARALLAX = options.parallaxPx ?? 6;

  const reducedMotionQuery = window.matchMedia
    ? window.matchMedia("(prefers-reduced-motion: reduce)")
    : null;

  let activeTheme =
    options.initialTheme ||
    (stageEl.getAttribute("data-theme") === "light" ? "light" : "dark");
  if (!videos[activeTheme]) {
    activeTheme = darkVideo ? "dark" : "light";
  }

  let userPaused = Boolean(reducedMotionQuery && reducedMotionQuery.matches);
  let inViewport = true;
  let tabVisible = !document.hidden;
  let switchTimer = null;
  let switchSeq = 0;
  let meterTimer = null;
  let observer = null;
  let rafId = null;
  const cleanups = [];

  function hydrateVideo(video) {
    if (!video || video.dataset.hydrated === "true") return;
    const lazySources = video.querySelectorAll("source[data-src]");
    if (lazySources.length > 0) {
      lazySources.forEach((source) => {
        source.setAttribute("src", source.getAttribute("data-src"));
        source.removeAttribute("data-src");
      });
      video.setAttribute("preload", "auto");
      video.load();
    }
    video.dataset.hydrated = "true";
  }

  function attachErrorFallback(video) {
    if (!video) return;
    const sources = video.querySelectorAll("source");
    const lastSource = sources[sources.length - 1];
    const onError = () => {
      const jpgPoster = video.getAttribute("data-poster-fallback");
      if (jpgPoster && video.getAttribute("poster") !== jpgPoster) {
        video.setAttribute("poster", jpgPoster);
      }
      video.pause();
    };
    video.addEventListener("error", onError);
    cleanups.push(() => video.removeEventListener("error", onError));
    if (lastSource) {
      lastSource.addEventListener("error", onError);
      cleanups.push(() => lastSource.removeEventListener("error", onError));
    }
  }

  attachErrorFallback(darkVideo);
  attachErrorFallback(lightVideo);

  const shouldPlay = () => !userPaused && inViewport && tabVisible;

  function safePlay(video) {
    if (!video) return;
    video.muted = true;
    const promise = video.play();
    if (promise && typeof promise.catch === "function") {
      promise.catch(() => {});
    }
  }

  function updateToggleUI() {
    if (!toggleBtn) return;
    toggleBtn.setAttribute("aria-pressed", userPaused ? "true" : "false");
    toggleBtn.setAttribute(
      "aria-label",
      userPaused ? "Play background 3D cube animation" : "Pause background 3D cube animation"
    );
    if (toggleLabel) toggleLabel.textContent = userPaused ? "PAUSED" : "30 FPS • LIVE";
    if (toggleIcon) toggleIcon.textContent = userPaused ? "▶" : "II";
  }

  function syncActivePlayback() {
    const activeVideo = videos[activeTheme];
    const inactiveVideo = videos[activeTheme === "light" ? "dark" : "light"];
    if (inactiveVideo && !inactiveVideo.paused) inactiveVideo.pause();

    if (shouldPlay()) {
      hydrateVideo(activeVideo);
      safePlay(activeVideo);
    } else if (activeVideo && !activeVideo.paused) {
      activeVideo.pause();
    }
  }

  function setTheme(mode) {
    const requested = mode === "light" ? "light" : "dark";
    const nextTheme = videos[requested] ? requested : activeTheme;
    const prevTheme = activeTheme;
    activeTheme = nextTheme;
    stageEl.setAttribute("data-theme", nextTheme);

    const incoming = videos[nextTheme];
    const outgoing = videos[nextTheme === "light" ? "dark" : "light"];
    const currentSeq = ++switchSeq;

    if (switchTimer) {
      clearTimeout(switchTimer);
      switchTimer = null;
    }

    if (incoming) {
      incoming.classList.add("is-active");
      incoming.removeAttribute("aria-hidden");
    }
    if (outgoing) {
      outgoing.classList.remove("is-active");
      outgoing.setAttribute("aria-hidden", "true");
    }

    if (nextTheme === prevTheme || !outgoing || !incoming) {
      syncActivePlayback();
      return;
    }

    const outDuration =
      Number.isFinite(outgoing.duration) && outgoing.duration > 0
        ? outgoing.duration
        : DEFAULT_DURATION;
    const syncTime =
      Number.isFinite(outgoing.currentTime) && outgoing.currentTime > 0
        ? outgoing.currentTime % outDuration
        : 0;

    hydrateVideo(incoming);

    const applySyncAndPlay = () => {
      if (currentSeq !== switchSeq) return;
      try {
        const inDuration =
          Number.isFinite(incoming.duration) && incoming.duration > 0
            ? incoming.duration
            : outDuration;
        incoming.currentTime = syncTime % inDuration;
      } catch {}
      if (shouldPlay()) safePlay(incoming);
      else incoming.pause();
    };

    if (incoming.readyState >= 1) {
      applySyncAndPlay();
    } else {
      incoming.addEventListener("loadedmetadata", applySyncAndPlay, { once: true });
      if (shouldPlay()) safePlay(incoming);
    }

    switchTimer = window.setTimeout(() => {
      if (currentSeq === switchSeq) outgoing.pause();
    }, 260);
  }

  function play() {
    userPaused = false;
    updateToggleUI();
    syncActivePlayback();
  }

  function pause() {
    userPaused = true;
    updateToggleUI();
    syncActivePlayback();
  }

  function toggle() {
    if (userPaused) play();
    else pause();
  }

  // Manual toggle button
  if (toggleBtn) {
    toggleBtn.addEventListener("click", toggle);
    cleanups.push(() => toggleBtn.removeEventListener("click", toggle));
  }

  // Viewport auto-pause
  if ("IntersectionObserver" in window) {
    observer = new IntersectionObserver(
      (entries) => {
        const entry = entries[0];
        if (!entry) return;
        inViewport = entry.isIntersecting;
        syncActivePlayback();
      },
      { threshold: 0.1 }
    );
    observer.observe(stageEl);
  }

  // Tab visibility auto-pause
  const onVisibility = () => {
    tabVisible = !document.hidden;
    syncActivePlayback();
  };
  document.addEventListener("visibilitychange", onVisibility);
  cleanups.push(() => document.removeEventListener("visibilitychange", onVisibility));

  // OS prefers-reduced-motion reactivity
  if (reducedMotionQuery) {
    const onMotionChange = (e) => {
      userPaused = e.matches;
      updateToggleUI();
      syncActivePlayback();
    };
    if (typeof reducedMotionQuery.addEventListener === "function") {
      reducedMotionQuery.addEventListener("change", onMotionChange);
      cleanups.push(() => reducedMotionQuery.removeEventListener("change", onMotionChange));
    } else if (typeof reducedMotionQuery.addListener === "function") {
      reducedMotionQuery.addListener(onMotionChange);
      cleanups.push(() => reducedMotionQuery.removeListener(onMotionChange));
    }
  }

  // Subtle 14-bar telemetry meter pulse
  if (meterBars.length === 14) {
    const meterLevels = [10, 11, 10, 9, 10, 11, 9, 10];
    let meterIdx = 0;
    meterTimer = window.setInterval(() => {
      if (!shouldPlay()) return;
      meterIdx = (meterIdx + 1) % meterLevels.length;
      const activeCount = meterLevels[meterIdx];
      meterBars.forEach((bar, i) => bar.classList.toggle("is-active", i < activeCount));
    }, 1800);
  }

  // Desktop fine-pointer micro-parallax
  const finePointer =
    window.matchMedia && window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  if (videoWrap && finePointer && MAX_PARALLAX > 0) {
    let targetX = 0, targetY = 0, currentX = 0, currentY = 0;

    const stepParallax = () => {
      currentX += (targetX - currentX) * 0.08;
      currentY += (targetY - currentY) * 0.08;
      if (Math.abs(targetX - currentX) < 0.05 && Math.abs(targetY - currentY) < 0.05) {
        currentX = targetX;
        currentY = targetY;
        videoWrap.style.transform =
          currentX === 0 && currentY === 0
            ? ""
            : `translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;
        rafId = null;
        return;
      }
      videoWrap.style.transform = `translate3d(${currentX.toFixed(2)}px, ${currentY.toFixed(2)}px, 0)`;
      rafId = window.requestAnimationFrame(stepParallax);
    };

    const onMouseMove = (e) => {
      if (!shouldPlay()) return;
      const rect = stageEl.getBoundingClientRect();
      targetX = ((e.clientX - rect.left) / rect.width - 0.5) * (MAX_PARALLAX * 2);
      targetY = ((e.clientY - rect.top) / rect.height - 0.5) * (MAX_PARALLAX * 2);
      if (!rafId) rafId = window.requestAnimationFrame(stepParallax);
    };

    const onMouseLeave = () => {
      targetX = 0;
      targetY = 0;
      if (!rafId) rafId = window.requestAnimationFrame(stepParallax);
    };

    stageEl.addEventListener("mousemove", onMouseMove);
    stageEl.addEventListener("mouseleave", onMouseLeave);
    cleanups.push(() => {
      stageEl.removeEventListener("mousemove", onMouseMove);
      stageEl.removeEventListener("mouseleave", onMouseLeave);
    });
  }

  // Initial mount & entrance
  stageEl.setAttribute("data-theme", activeTheme);
  const activeVideo = videos[activeTheme];
  const inactiveVideo = videos[activeTheme === "light" ? "dark" : "light"];
  if (activeVideo) {
    activeVideo.classList.add("is-active");
    activeVideo.removeAttribute("aria-hidden");
  }
  if (inactiveVideo) {
    inactiveVideo.classList.remove("is-active");
    inactiveVideo.setAttribute("aria-hidden", "true");
    inactiveVideo.pause();
  }

  if (videoWrap && !(reducedMotionQuery && reducedMotionQuery.matches)) {
    videoWrap.classList.add("is-entering");
    window.requestAnimationFrame(() => {
      window.requestAnimationFrame(() => {
        videoWrap.classList.remove("is-entering");
        videoWrap.classList.add("is-entered");
      });
    });
  }

  updateToggleUI();
  syncActivePlayback();

  return {
    setTheme,
    play,
    pause,
    toggle,
    destroy() {
      if (switchTimer) clearTimeout(switchTimer);
      if (meterTimer) clearInterval(meterTimer);
      if (observer) observer.disconnect();
      if (rafId) cancelAnimationFrame(rafId);
      cleanups.forEach((fn) => fn());
      if (darkVideo) darkVideo.pause();
      if (lightVideo) lightVideo.pause();
    },
  };
}
```

---

## 5. Quick Usage Examples

### Plain HTML (`index.html`)

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Floating Cubes Demo</title>
  <link rel="stylesheet" href="./floating-cubes.css" />
  <style>
    body { margin: 0; background: #181818; font-family: system-ui, sans-serif; }
    .demo-bar { padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,.12); }
  </style>
</head>
<body>
  <div class="demo-bar">
    <button id="themeToggle" type="button">Switch Theme</button>
  </div>

  <!-- Paste the HTML block from Section 2 here -->

  <script type="module">
    import { createFloatingCubeStage } from "./floating-cubes.js";

    const stage = document.getElementById("floatingCubeStage");
    const cubes = createFloatingCubeStage(stage, { initialTheme: "dark" });

    let mode = "dark";
    document.getElementById("themeToggle").addEventListener("click", () => {
      mode = mode === "dark" ? "light" : "dark";
      cubes.setTheme(mode);
      document.body.style.background = mode === "light" ? "#ffffff" : "#181818";
    });
  </script>
</body>
</html>
```

### React / Next.js Hook Integration

```jsx
import { useEffect, useRef } from "react";
import { createFloatingCubeStage } from "./floating-cubes";
import "./floating-cubes.css";

export function FloatingCubes({ theme = "dark" }) {
  const stageRef = useRef(null);
  const controllerRef = useRef(null);

  useEffect(() => {
    controllerRef.current = createFloatingCubeStage(stageRef.current, {
      initialTheme: theme,
    });
    return () => controllerRef.current?.destroy();
  }, []);

  useEffect(() => {
    controllerRef.current?.setTheme(theme);
  }, [theme]);

  return (
    <section ref={stageRef} className="fc-stage" data-theme={theme}>
      <div className="fc-video-stack" data-fc-stack>
        <video
          className="fc-video fc-video--dark is-active"
          data-fc-video="dark"
          width={812}
          height={812}
          autoPlay
          loop
          muted
          playsInline
          preload="auto"
          poster="/media/hero-cubes-dark-poster.webp"
          data-poster-fallback="/media/hero-cubes-dark-poster.jpg"
        >
          <source src="/media/hero-cubes-dark.mp4" type="video/mp4" />
          <source src="/media/hero-cubes-dark.webm" type="video/webm" />
        </video>

        <video
          className="fc-video fc-video--light"
          data-fc-video="light"
          width={812}
          height={812}
          loop
          muted
          playsInline
          preload="none"
          poster="/media/hero-cubes-light-poster.webp"
          data-poster-fallback="/media/hero-cubes-light-poster.jpg"
          aria-hidden="true"
        >
          <source data-src="/media/hero-cubes-light.mp4" type="video/mp4" />
          <source data-src="/media/hero-cubes-light.webm" type="video/webm" />
        </video>
      </div>
    </section>
  );
}
```

---

## 6. Regenerating or Re-Coloring the Seamless Videos

If your other project uses different brand colors, cube speed, or dot density, copy the standalone Windows PowerShell + inline C# ray-marched Bayer halftone renderer from [generate-seamless-cube-videos.ps1](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1) and edit these exact lines:

| Customization | Lines in [generate-seamless-cube-videos.ps1](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1) | Default |
| :--- | :--- | :--- |
| Grid density, dot pixel size, duration & FPS | [L3-L6](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1#L3-L6) | `GridSize=116`, `CellPx=7` (`812×812`), `FrameCount=360`, `Framerate=30` (`12s`) |
| Orbit radius & rotation speeds (keep integer multiples of `twoPi` for a seamless loop) | [L257-L278](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1#L257-L278) | `orbitRx=1.56`, `orbitRy=1.46`, `1x`/`2x` spins |
| Dark theme halftone dot RGB color | [L346-L349](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1#L346-L349) | Phosphor lime `#B2F25C` → `#DEFF8A` |
| Light theme halftone dot RGB color | [L351-L354](file:///c:/Users/User/Desktop/c28studios/scripts/generate-seamless-cube-videos.ps1#L351-L354) | Cobalt indigo `#341E9E` → `#1C0A78` |

Run with FFmpeg installed (outputs to `public\media\`):

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\generate-seamless-cube-videos.ps1
```
