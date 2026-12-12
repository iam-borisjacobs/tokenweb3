# Strata Landing Page Continuation

Extend the existing Strata hero into a complete, scrolling cryptocurrency landing page by reverse-engineering all four sections from your reference layout and re-skinning them in Strata's obsidian/alabaster, electric violet, and luminous teal visual system. Every card, chart node, CTA, and modal will be interactive across both Dark and Light views, finishing with a sleek minimal footer.

## User Review & Critical Decisions

> [!IMPORTANT]
> The decisions below were confirmed during our alignment step and guide the entire layout, color mapping, and interaction design. Review and approve to begin building.

- **Confirmed Decision 1 — Copy & Brand Voice**: Write polished cryptocurrency and digital-asset copy tailored specifically to **Strata** (removing the reference image's placeholder Polkadot/Binance text and typos while keeping the exact editorial structure and cadence).
- **Confirmed Decision 2 — Theme Color Remapping**: Replace the reference image's bright neon lime highlights with Strata's **electric violet gradient** (`#4d19b1` to `#6f5adc`) for elevated featured cards and primary buttons, paired with **luminous cyan-teal** (`#9ff0ec` / `#bdf7ee` in Dark View; `#0d8a84` / `#0b7d78` in Light View) for headline keyword accents, data wave highlights, and icon medallions.
- **Confirmed Decision 3 — Interactivity & Page Ending**: Make the pillar cards, portfolio onboarding steps, and spline chart token nodes interactive, wire all CTAs (`Learn More`, `Ask question`, `Sign In`) to working glass modals with form validation, and close the page with a sleek minimal footer.

---

## 1. Overview & Core Concept

- **What It Does**: Transforms the standalone above-the-fold Strata hero into a cohesive, full-length digital asset platform landing page. Scrolling past the hero and partner logo strip reveals four structured storytelling bands—Trust Pillars, Global Platform & Live Asset Wave, Portfolio Onboarding Steps, and Mobile App Highlights—followed by a restrained footer.
- **Target Audience / Persona**: Retail and institutional cryptocurrency investors, treasury teams, and security-conscious traders evaluating Strata for custody, recurring purchases, and multi-asset portfolio management.
- **Key Value**: Preserves the exact spatial balance, asymmetrical emphasis, and visual punch of your reference design while seamlessly extending the hero's architectural grid, floating micro-bubbles, glassmorphism, and dual-theme polish down the entire page.

---

## 2. User Experience & Visual Design

### Key User Flows
1. **Seamless Scroll Continuity**: Visitors start on the unchanged hero (top navigation, scrolling market ticker, Aquarium/Orbitron headline, 3D slab artwork, floating USDT & Bitcoin glass coins, and partner logos) and scroll smoothly into the new sections over the same fixed drafting grid, subtle violet-teal ambient glow, and fast-rising tiny background bubbles.
2. **Interactive Partner Pillars (`01`–`03`)**: By default, card `02. Industry best practices.` rises higher in the signature electric-violet gradient just like the reference. Clicking `01.` or `03.` smoothly elevates that card into the active electric-violet spotlight and reveals its full details and `Learn More` button; clicking `Learn More` opens a detailed briefing modal.
3. **Interactive Market Wave & Platform Proof**: Visitors can click or hover the glowing `BTC`, `ETH`, and `USDT` nodes along the left-hand spline wave to inspect live-styled snapshot metrics in the floating frosted cards and mini area chart (`Average Rate` + percentage growth). Clicking `Learn More` or `Ask question ?` on the right opens the corresponding detail or validated question-submission modal.
4. **Portfolio Onboarding Steps**: Visitors explore the three-step progression (`Fund your account`, `Verify your identity`, `Start trading`). The middle card starts elevated in electric violet with a contrasting glass `Learn More` button; selecting any step highlights it and opens a step-specific onboarding modal.
5. **Mobile Showcase & Sign-In**: Visitors review `Advanced Security` and `Recurring Buys` alongside the angled dual-smartphone showcase, and can click `Sign In` directly on the phone screen preview to launch the Strata sign-in modal.

### Visual Identity & Theme
- **Aesthetic Direction**: Architectural dark-glass fintech with luminous violet-teal accents (matching the existing hero slabs and 3D coins), paired with a calibrated alabaster Light View (`html[data-theme="light"]`).
- **Color Palette & Mood (60-30-10 Discipline)**:
  - *60% Dominant Canvas*: Deep obsidian `#0d0c11` (Dark View) and soft alabaster `#f6f6fa` (Light View) with the existing faint square architectural grid and subtle ambient radial glow.
  - *30% Structural Surfaces*: Frosted glass cards (`rgba(255, 255, 255, 0.025)` with `1px solid rgba(255, 255, 255, 0.13)` hairline borders in Dark View; crisp `rgba(255, 255, 255, 0.82)` cards with soft slate borders and subtle elevation in Light View).
  - *10% Focused Accents*: Electric violet gradient (`#4d19b1` → `#6f5adc`) for the elevated center cards, primary CTA pills, and phone sign-in action; luminous cyan-teal (`#9ff0ec` dark / `#0d8a84` light) for emphasized headline words (`trusted`, `platform`, `crypto`, `new`), spline glow nodes, positive rate deltas, and icon ring accents.
- **Typography & Hierarchy**:
  - Preserves the hero's existing self-hosted font stack (`DM Sans` display headings + `Inter` clean body copy + tabular numerals `font-variant-numeric: tabular-nums` on every dollar figure, BTC count, and percentage rate).
  - Section headings use crisp two-tone styling mirroring the reference: bright primary ink + luminous teal/violet highlight word + muted silver-grey secondary phrasing, with `text-wrap: balance` to prevent single-word orphans.
- **Component Styling & Spatial Rhythm**:
  - Desktop content container centered at `max-width: 1180px` (harmonizing with the `1440px` desktop baseline and the hero's horizontal margins), generous vertical section spacing (`120px–148px`), consistent corner radii (`20px–24px` outer cards, `999px` pill CTAs), and single-level card elevation.
  - Full responsive reflow below `960px`: split headers stack cleanly, 3-card decks stack into balanced vertical cards, the spline/chart visual scales proportionally without clipping, and the angled dual smartphones stay cleanly framed on mobile screens.

### Interactive Feedback & Motion
- **Scroll-Triggered Reveals**: Subtle IntersectionObserver fade-and-lift transitions (`transform` + `opacity` only, zero layout shift) as sections enter the viewport, completely bypassed when `prefers-reduced-motion: reduce` is enabled so all content is immediately visible.
- **Micro-Interactions**: Card selection transitions, button hover lifts, spline node pulse/focus highlights, and arrow nudges settle within `180ms–220ms` using `cubic-bezier(0.16, 1, 0.3, 1)`.
- **Dual-Theme Light View Parity**: Every new surface—featured violet cards, dark glass cards, spline SVG gradients, floating mini-chart, angled matte-dark smartphones, and footer—receives explicit Dark/Light token pairings with WCAG AA contrast (at least 4.5:1 on body text and crisp white text on electric violet gradients).

---

## 3. Key Product Decisions & Trade-Offs

- **Decision 1 — Custom Vector Graphics & Precision CSS Hardware Mockup vs. Raster Images**
  - *Chosen Approach*: Build the Section 2 flowing token wave, mini area chart, Section 3 double-ring icon medallions, and Section 4 angled dual-smartphone showcase using crisp inline SVG and layered CSS glass/hardware geometry.
  - *Why*: Guarantees instant zero-latency rendering, razor-sharp edges on Retina displays, interactive clickable token nodes and a working `Sign In` button inside the phone screen, and seamless Dark/Light theme adaptation without mismatched raster backgrounds.
  - *Alternatives Considered*: Static generated raster images for the chart and phones would prevent clicking individual coins on the wave or the `Sign In` button on the phone screen and would look boxed-in under Light View.

- **Decision 2 — Interactive Selectable Highlight Cards vs. Static Center Cards**
  - *Chosen Approach*: Default the center card (`02. Industry best practices.` and `Verify your identity`) to the elevated electric-violet highlight state to match the reference silhouette on arrival, while allowing users to click any of the three cards in either row to shift the highlight spotlight.
  - *Why*: Faithful to the exact visual composition of the reference image at first glance, while turning every card into a meaningful, responsive control with zero dead clicks.
  - *Alternatives Considered*: Leaving the flanking cards non-interactive would feel static and limit users from exploring `01.`, `03.`, `Fund your account`, or `Start trading`.

- **Decision 3 — Preserving Light View Hero Blending While Adding Vertical Scroll**
  - *Chosen Approach*: Keep the existing desktop hero inside its full-viewport top stage without introducing an isolating stacking context, and render the new four-section landing flow and footer directly beneath it over the shared fixed grid, ambient light, and rising micro-bubbles.
  - *Why*: Ensures the Light View optical `mix-blend-mode: multiply` compositing on the 3D slab artwork remains completely intact while allowing smooth vertical scrolling through the full page.

---

## 4. Technical Architecture & Data Strategy *(Technical Reference)*

### Architecture & Component Diagram
```
┌─────────────────────────────────────────────────────────────────────────────┐
│ Fixed Ambient Backdrop Layer (Grid + Violet/Teal Glow + Fast Micro-Bubbles) │
└─────────────────────────────────────────────────────────────────────────────┘
                                      │
        ┌─────────────────────────────┴─────────────────────────────┐
        ▼                                                           ▼
┌───────────────────────────────┐                         ┌───────────────────┐
│ Existing Hero Stage (Top)     │                         │ Shared Glass      │
│ • Header + Light/Dark Toggle  │◄────── Triggers ───────►│ Modal Controller  │
│ • Scrolling Market Ticker     │                         │ • Pillar Briefs   │
│ • Headline + 3D Slabs + Coins │                         │ • Step Guides     │
│ • Partner Logo Row            │                         │ • Ask a Question  │
└───────────────┬───────────────┘                         │ • Sign In / Trial │
                │ Scroll Flow                             └─────────▲─────────┘
                ▼                                                   │
┌───────────────────────────────────────────────────────────────────┼─────────┐
│ Main Landing Sections Container (max-width: 1180px, Responsive)   │         │
│                                                                   │         │
│  ┌─────────────────────────────────────────────────────────────┐  │         │
│  │ 1. Partner Pillars Deck ("Your trusted partner...")         ├──┤         │
│  │    • Split Editorial Header                                 │  │         │
│  │    • Interactive 3-Card Row (01 / [02 Active Violet] / 03)  │  │         │
│  └─────────────────────────────────────────────────────────────┘  │         │
│  ┌─────────────────────────────────────────────────────────────┐  │         │
│  │ 2. Platform & Asset Wave ("Trusted platform anytime...")    ├──┤         │
│  │    • Left: Interactive SVG Spline (BTC/ETH/USDT) + 3 Cards  │  │         │
│  │    • Right: Headline + 5-Star Proof + Copy + CTAs           │  │         │
│  └─────────────────────────────────────────────────────────────┘  │         │
│  ┌─────────────────────────────────────────────────────────────┐  │         │
│  │ 3. Portfolio Onboarding ("Build your crypto portfolio")     ├──┤         │
│  │    • Centered Header + Subtitle                             │  │         │
│  │    • Interactive 3-Step Triad (Fund / [Verify] / Trade)     │  │         │
│  └─────────────────────────────────────────────────────────────┘  │         │
│  ┌─────────────────────────────────────────────────────────────┐  │         │
│  │ 4. New Features & Mobile ("What's new we provide...")       ├──┤         │
│  │    • Left: Headline + Intro + Security & Recurring Buys     │  │         │
│  │    • Right: Angled Dual Smartphones + Interactive Sign In   │  │         │
│  └─────────────────────────────────────────────────────────────┘  │         │
│  ┌─────────────────────────────────────────────────────────────┐  │         │
│  │ 5. Sleek Minimal Footer                                     ├──┘         │
│  │    • Strata Brand Lockup + Section/Modal Links + Copyright  │            │
│  └─────────────────────────────────────────────────────────────┘            │
└─────────────────────────────────────────────────────────────────────────────┘
```

### Data Model & State
- **Theme State**: Single source of truth on `document.documentElement[data-theme]` persisted in `localStorage` (`strata-theme`), automatically updating all CSS custom properties across both the hero and new sections.
- **Interactive Section State (Client Memory)**:
  - `activePillarIndex` (`0 | 1 | 2`, default `1` for `02. Industry best practices.`).
  - `activePortfolioStep` (`0 | 1 | 2`, default `1` for `Verify your identity`).
  - `activeWaveToken` (`'btc' | 'eth' | 'usdt'`, default `'btc'`), storing each asset's formatted average rate, 30-day delta, benchmark date, institutional reserve figure, and short SVG sparkline curve points.
- **Modal Registry**: Extends the existing `MODAL_CONTENT` lookup table with rich entries for each pillar (`pillar-01`, `pillar-02`, `pillar-03`), platform overview (`platform-overview`), question intake form (`ask-question` with email + question field validation), portfolio steps (`step-fund`, `step-verify`, `step-trade`), and feature deep-dives (`feature-security`, `feature-recurring`).

### Interactive Component & State Mapping
- **Pillar Cards (`01`, `02`, `03`)**: Click or keyboard Enter/Space updates `activePillarIndex`, toggles `.is-featured` elevation and `aria-pressed`, and focuses the revealed `Learn More` action; clicking `Learn More` calls `openModal(key)`.
- **Spline Token Nodes (`BTC`, `ETH`, `USDT`)**: Click or keyboard selection updates `activeWaveToken`, smoothly swaps the floating metric values, percentage gain badge, and mini area chart path while updating `aria-pressed` state on each token button.
- **Portfolio Onboarding Cards**: Click toggles the active electric-violet card and exposes its `Learn More` trigger, which opens the corresponding step guide modal.
- **Ask Question & Sign In Flows**: Clicking `Ask question ?` opens the glass modal with validated email + optional message input and clear confirmation feedback; clicking `Sign In` on the foreground smartphone screen triggers the existing Strata sign-in modal.
- **Footer Links**: Smoothly scroll to `#pillars`, `#platform`, `#portfolio`, and `#mobile-features`, or open the matching detail modals without dead links.
