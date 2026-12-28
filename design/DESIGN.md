---
name: "Universitas Islam Nusantara"
description: "Modern, academic, and elegant Islamic university portal design system anchored in deep emerald green, warm gold, and crisp light surfaces."
---

## Overview

The **Universitas Islam Nusantara** design system balances academic authority with serene, modern Islamic elegance. Built for prospective students, current scholars, faculty, and the broader community, the interface feels trustworthy, welcoming, and dignified.

We pair a **Corporate / Modern** structural clarity with **Minimalist** breathing room: generous whitespace, crisp typographic hierarchy in Plus Jakarta Sans, deep emerald green (`#065F46`) for institutional identity, warm gold (`#D97706`) for high-priority academic calls to action, and clean light slate surfaces (`#F8FAFC` and `#FFFFFF`) for effortless reading.

## Colors

The palette pairs deep emerald green (`#065F46`) as the primary institutional anchor with warm gold (`#D97706`) as a focused accent for key calls to action and spiritual/academic highlights. Neutral surfaces use pure white and cool light slate (`#F8FAFC`) to keep long-form academic content legible.

- **Emerald Brand (`#065F46`)**: Used for primary navigation accents, institutional headers, primary buttons, and the full-bleed footer.
- **Warm Gold (`#D97706`)**: Reserved for primary hero CTAs, category highlights, and key status accents. Paired with dark ink (`#181C1A`) or deep bronze (`#2F1500`) when used as a button fill to guarantee crisp WCAG AA contrast.
- **Surfaces**: Pure white (`#FFFFFF`) for cards and elevated blocks over a light slate canvas (`#F8FAFC`).

```yaml
colors:
  emerald-brand: "#065F46"
  on-emerald-brand: "#FFFFFF"
  warm-gold: "#D97706"
  on-warm-gold: "#181C1A"
  warm-gold-soft: "#FEF3C7"
  on-warm-gold-soft: "#78350F"
  success: "#047857"
  on-success: "#FFFFFF"
  success-container: "#D1FAE5"
  on-success-container: "#064E3B"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  light:
    primary: "#065F46"
    on-primary: "#FFFFFF"
    primary-container: "#D1FAE5"
    on-primary-container: "#064E3B"
    secondary: "#904D00"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFEDE3"
    on-secondary-container: "#4D2600"
    background: "#F8FAFC"
    on-background: "#0F172A"
    surface: "#FFFFFF"
    on-surface: "#0F172A"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
  dark:
    primary: "#8BD6B6"
    on-primary: "#003828"
    primary-container: "#065F46"
    on-primary-container: "#D1FAE5"
    secondary: "#FFB77D"
    on-secondary: "#4D2600"
    secondary-container: "#904D00"
    on-secondary-container: "#FFEDE3"
    background: "#0F172A"
    on-background: "#F1F5F9"
    surface: "#1E293B"
    on-surface: "#F8FAFC"
    surface-container-low: "#1E293B"
    surface-container: "#334155"
    surface-container-high: "#475569"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
```

## Typography

All display, headline, and body text uses **Plus Jakarta Sans** for geometric warmth, crisp Indonesian diacritic clarity, and strong academic legibility. Technical metadata and timestamps can pair with **Fragment Mono** where tabular precision is helpful.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.4px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.2px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 27px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Fragment Mono"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

The portal uses a **Fixed-Max-Width Grid** on desktop (`max-w-7xl` / 1280px centered inside 1366px viewports) and a **Fluid Single-Column Grid** on mobile (360px–390px) with 16px horizontal page margins. All spacing follows a strict 4px/8px base rhythm, keeping internal component padding distinct from section-level vertical rhythm.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **Tonal Layers** and **Low-Contrast Outlines** rather than heavy drop shadows. Primary cards sit on pure white (`surface`) against a light slate section background (`surface-container-low`), framed by subtle 1px borders (`outline-variant`). Interactive cards lift gently on hover with a soft ambient tint, while sticky navigation uses a crisp solid white surface with a bottom hairline border.

## Shapes

Corners are softly rounded to feel approachable and modern without losing academic rigor. Badges and status pills use `full`, buttons and inputs use `DEFAULT` or `md`, and content cards use `lg` or `xl`.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are calm, purposeful, and restrained. Hover states and button presses respond within 150ms using `ease-out`, while card lifts and drawer panels decelerate smoothly over 250ms. No decorative looping animations are used, and `prefers-reduced-motion` is respected.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice**: Authoritative, warm, and scholarly in formal **Bahasa Indonesia** (*sopan, akademis, dan mengayomi*). Avoid slang or overly casual phrasing.
- **Capitalisation**: Title case for navigation items, section headings, and proper academic names; sentence case for body copy and descriptions.
- **Action labels**: Clear verb-first Indonesian CTAs (`Lihat Agenda Kajian`, `Pelajari Program`, `Lihat Semua Agenda`, `Login Admin`).
- **Dates & numbers**: Indonesian standard date format (`15 Januari 2026`, `09.00 – 11.30 WIB`) with `tabular-nums` for schedules and academic announcements.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
