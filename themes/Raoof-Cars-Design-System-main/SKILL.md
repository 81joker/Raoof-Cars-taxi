---
name: raoof-cars-design
description: Use this skill to generate well-branded interfaces and assets for Raoof Cars — a luxury Arabic-RTL chauffeur and car-rental brand operating across Europe — for production code or for throwaway prototypes, mocks, slides, and marketing material. Contains the full color, type, fonts, iconography, and component system.
user-invocable: true
---

Read the `README.md` in this skill first, then explore the other files:

- `colors_and_type.css` — all design tokens (CSS vars + semantic classes). Import this in any HTML you produce.
- `assets/` — logos (gold, cream, black) and social-icon SVGs (WhatsApp, Instagram, Snapchat, TikTok). Copy out what you need.
- `assets/ICONS.md` — canonical icon usages (Lucide, 1.75px stroke, gold).
- `preview/` — visual specimens for every concept (type, colors, spacing, components, brand). Read these to understand intended look.
- `ui_kits/website/` — full React UI kit (Navbar, Hero, ServiceStrip, FeatureCards, USPSection, BookingForm, StatsCounter, FleetCards, ServicePanel, WhatsAppFab, Footer + page compositions). Lift JSX components directly when building new screens.

If creating visual artifacts (slides, mocks, throwaway prototypes), copy assets out and produce static HTML files for the user to view. If working on production code, read the rules here and apply them — Tajawal + Cairo for Arabic, Cormorant Garamond italic for the Latin "Raoof Cars" wordmark only, deep black + rich gold + warm cream as the entire palette, generous spacing, no emoji, photographic imagery with a 35–55% black gradient overlay, RTL throughout.

If the user invokes this skill without other guidance, ask what they want to build (landing page section, ad creative, new page, brochure, etc), ask 4–6 clarifying questions about audience and surface, then produce HTML artifacts or production code as appropriate.
