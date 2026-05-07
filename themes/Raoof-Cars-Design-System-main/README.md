# Raoof Cars — Design System

> **شركة Raoof Cars** — Luxury Arabic-first chauffeur and self-drive car rental, operating across Europe. Premium 5-star concierge experience, Arabic RTL throughout, marketing to Gulf and wider Arabic-speaking travelers visiting Europe.

---

## Project context

Raoof Cars is a small but premium chauffeur + car rental operator based in St. Pölten, Austria, serving Arabic-speaking tourists across Europe. The brand voice is **Arabic-first, luxury, trustworthy**, like a 5-star hotel concierge. The visual language is **deep black + rich gold + warm cream** — restrained, architectural, never flashy.

**Contact (real, on-brand):**
- Address — Pernerstorferstraße 22, 3100 St. Pölten, Austria
- Phone / WhatsApp — +43 660 843 3874

**Surfaces in scope:**
- Marketing website (RTL Arabic) — Homepage, Fleet, Services. Built as a high-fidelity click-thru UI kit in `ui_kits/website/`.

**Sources & references:**
- No codebase, Figma, or slide decks were attached. The brand brief was the sole source of truth.
- Reference inspirations cited in the brief: `raoofcars.com` (existing site to improve) and `shuttleservice.at` (clean European chauffeur layout). These were used as conceptual references only — no assets imported.
- Imagery in mocks uses Unsplash placeholders (luxury cars, European roads, airports). Replace with licensed shoots before production.

> ⚠️ **Substitutions flagged**
> - **Fonts:** No font files were provided. We use **Tajawal** + **Cairo** + **Cormorant Garamond** from Google Fonts. Tajawal is the closest premium Arabic sans to a luxury wordmark; Cairo handles big display headlines; Cormorant Garamond carries the latin "Raoof Cars" wordmark.
> - **Icons:** No custom icon set was provided. We use **Lucide** via CDN for UI iconography (consistent 1.75px stroke, geometric, fits luxury feel) and **Simple Icons** via CDN for brand marks (WhatsApp, Instagram, Snapchat, TikTok). If you have a custom icon set, drop SVGs into `assets/icons/` and we'll swap.
> - **Logo:** Wordmark-only logo synthesized from the name (`assets/logo-gold.svg` and `assets/logo-cream.svg`). Replace with real logo when available.

---

## Index — what's in this folder

```
.
├── README.md                  ← you are here
├── SKILL.md                   ← Agent Skill manifest (for Claude Code reuse)
├── colors_and_type.css        ← All design tokens as CSS vars + semantic classes
├── assets/                    ← Logos, icon notes, hero imagery (URLs)
│   ├── logo-gold.svg
│   ├── logo-cream.svg
│   ├── logo-black.svg
│   └── ICONS.md
├── preview/                   ← Design System tab cards (one HTML per concept)
│   ├── type-display.html      Brand wordmark + display headlines
│   ├── type-arabic-scale.html Arabic type scale
│   ├── type-body.html         Body / lead / caption
│   ├── colors-brand.html      Black + gold + cream
│   ├── colors-neutrals.html   Cream surfaces + lines + text
│   ├── colors-semantic.html   WhatsApp, success, danger
│   ├── spacing-scale.html     4px-base spacing tokens
│   ├── radii-shadows.html     Radii + shadow ladder
│   ├── components-buttons.html
│   ├── components-form.html
│   ├── components-card.html
│   ├── components-navbar.html
│   ├── components-service-strip.html
│   ├── components-stats.html
│   ├── components-whatsapp-fab.html
│   ├── brand-logo.html
│   ├── brand-iconography.html
│   └── brand-imagery.html
└── ui_kits/
    └── website/
        ├── README.md
        ├── index.html         ← Click-thru: Home → Fleet → Services
        ├── Navbar.jsx
        ├── Hero.jsx
        ├── ServiceStrip.jsx
        ├── FeatureCards.jsx
        ├── USPSection.jsx
        ├── BookingForm.jsx
        ├── StatsCounter.jsx
        ├── FleetCards.jsx
        ├── ServicePanel.jsx
        ├── WhatsAppFab.jsx
        ├── Footer.jsx
        └── pages.jsx          ← Home / Fleet / Services page compositions
```

---

## CONTENT FUNDAMENTALS

**Language.** Arabic (Modern Standard / MSA, slight Khaleeji warmth) is the primary and default. English appears only in:
- The "Raoof Cars" wordmark (always Latin, italicized serif).
- Address & phone numbers (Latin numerals are standard for international dialing).
- Vehicle model names (BMW, Mercedes-Benz, etc).

**Voice & vibe.** Concierge, not salesman. Confident, calm, hospitable — the way a five-star hotel doorman speaks. Sentences are short and crisp; copy never begs.

**Pronouns.** Use the formal/respectful Arabic plural (نقدم لكم — "we offer you" / لكم vs لك). Address the customer as a guest, not a user. Avoid first-person singular.

**Casing & punctuation.** Arabic has no case. Latin words inside Arabic flow keep their natural casing — "Raoof Cars" is always Title Case italic. Use Arabic question marks `؟` and Arabic commas `،` (not Latin).

**Numbers.** Latin (Arabic-Indic numerals like ١٢٣ are used in some Gulf markets but Latin reads more international and matches the European-fleet positioning). Phone format: `+43 660 843 3874`.

**Emoji.** **Never.** Emoji reads as casual / consumer-tech. Use Lucide icons or no icon at all.

**Tone examples — actual on-site copy:**

| Surface | Copy |
|---|---|
| Hero headline | شركة **Raoof Cars** للأرشاد السياحي وتأجير السيارات مع سائق وبدون في جميع أنحاء أوروبا |
| Hero CTA primary | احجز الآن |
| Hero CTA secondary | شاهد الأسطول |
| Section title | ماذا نقدم لكم؟ |
| Feature title | تأجير يومي أو أسبوعي |
| Service strip | خدمة تأجير السيارات مع سائق |
| Trust statement | راحتكم وسلامتكم تأتي أولاً |
| WhatsApp CTA | تواصل معنا عبر واتساب |

**Things to avoid in copy.**
- ❌ Exclamation marks beyond the occasional headline.
- ❌ Hype words ("ثوري", "مذهل", "حصري" used carelessly).
- ❌ Direct translations from English marketing speak.
- ❌ Mixing Arabic and English mid-sentence except for the brand mark.

---

## VISUAL FOUNDATIONS

### Color
Three pillars + supporting neutrals:
1. **Deep black `#111111`** — Navigation, hero, footers, dark sections. Anchors the whole brand.
2. **Rich amber gold `#D4A017`** — Accents only: headlines, CTA fills, icon strokes, hairlines, the wordmark. Never used as a flat full-bleed background larger than a button or a small panel — gold on gold is loud.
3. **Cream `#F5F0E8`** — All long-form content sections. The warmth balances the black; pure white feels clinical and breaks the luxury read.

Rules:
- Never use gold for body text — fails on cream.
- Never use cream + white together; pick one.
- Hover = brightened gold (`#E5B82E`); pressed = deeper gold (`#B8881A`).
- Imagery on dark sections gets a 35–55% black overlay so headlines stay readable.

### Typography
- **Display Arabic:** Cairo, Bold/Black, tight tracking. Used for hero headlines and section titles ≥36px.
- **Body Arabic:** Tajawal, Regular/Medium, line-height 1.75 minimum (Arabic glyphs need air below the baseline).
- **Latin wordmark:** Cormorant Garamond, Bold Italic. Only ever for "Raoof Cars".
- Body never goes below 16px; mobile minimum 16px.

### Spacing
4px base. Sections breathe — vertical rhythm between major sections is **96–128px** desktop, **48–64px** mobile. Tight, dense layouts read as budget; generous space reads as luxury.

### Backgrounds & imagery
- Full-bleed photography on hero + fleet showcases. Always with a black-to-transparent gradient overlay (35–55%) so text is legible.
- Image color palette: warm, golden-hour-leaning, cinematic. Avoid cool blue tones, avoid stock-photo-bright. B&W is acceptable for atmospheric secondary imagery.
- Cream sections have **no** patterns, gradients, or textures. Stillness is the texture.
- The only repeating motif is a thin gold hairline (`1px solid #D4A017`) used to separate or accent.

### Animation
Quiet. Things ease, never bounce.
- Default duration: 220ms; slow: 400ms; fast: 140ms.
- Easing: `cubic-bezier(0.22, 0.61, 0.36, 1)` — calm exit curve.
- Page sections fade + translate up 12–16px on enter (once, not on every scroll).
- No parallax. No flying icons. No looping background videos longer than 8s.
- Hover transitions on buttons/cards are color + subtle elevation only.

### States
- **Hover (buttons):** background brightens to `#E5B82E`, no scale.
- **Hover (cards):** elevation lifts (`shadow-md` → `shadow-lg`), 220ms.
- **Press:** background → `#B8881A`, 1px translate-down, no scale.
- **Focus:** 2px gold outline, 2px offset.
- **Disabled:** 40% opacity, no shadow.

### Borders, radii, shadows
- Radii are **restrained**: `2 / 4 / 8 / 12px`. Pill (`999px`) only for tags and the WhatsApp FAB. Cars and brand visuals are sharp; the UI matches.
- Borders are mostly hairlines. `1px solid var(--raoof-line)` on cream; `1px solid rgba(255,255,255,0.12)` on dark.
- Shadow ladder is soft and warm — see `colors_and_type.css`. Never harsh black shadows; the `y` offset is always larger than the blur is small.

### Transparency & blur
Used in two places only:
1. The sticky navbar gets a `rgba(17,17,17,0.85)` + `backdrop-filter: blur(12px)` once you scroll past the hero.
2. The 3-column services strip overlapping the hero uses `rgba(17,17,17,0.72)` with subtle blur.

Anywhere else, use a solid color.

### Layout rules
- Sticky navbar top, full width, black.
- Floating WhatsApp button: bottom-**left** (because RTL — primary FAB is mirrored from the LTR convention).
- Max content width 1200px, with `--container-wide` (1440px) for hero/fleet imagery.
- 12-col implicit grid, but compositions favor 2-up and 3-up symmetric layouts. 4-up only for the fleet panel grid.
- All text aligns to the **right** (`text-align: start` in RTL = right). Headlines occasionally center-align for ceremony.

---

## ICONOGRAPHY

Raoof Cars has no proprietary icon set. We use:
- **Lucide** ([lucide.dev](https://lucide.dev)) for all UI iconography — chevrons, clock, calendar, map-pin, phone, mail, check, car, plane, users, briefcase, star. Stroke 1.75px, no fill, currentColor. Loaded via CDN in `ui_kits/website/index.html`.
- **Simple Icons** ([simpleicons.org](https://simpleicons.org)) for brand marks (WhatsApp, Instagram, Snapchat, TikTok) in the navbar/footer. Used as inline SVG copied to `assets/icons/social/`.
- **No emoji.** Anywhere.
- **No unicode glyphs as icons** (e.g. `✓` `★`) except: the cream USP checklist uses a real Lucide `<Check>` rendered in gold, never a unicode tick.
- See `assets/ICONS.md` for the canonical list of icon usages.

If you commission a custom icon set later: same stroke weight (1.75px), same gold-on-cream / gold-on-black palette, geometric construction. Replace the Lucide CDN reference and drop SVGs into `assets/icons/`.

---

## How to use this system

1. **Tokens & semantic classes:** import `colors_and_type.css`, then use `var(--raoof-gold)`, `.t-display`, `.t-body`, etc.
2. **Components:** copy the JSX in `ui_kits/website/` directly. Components are intentionally small and dependency-light — React + Lucide CDN + your CSS, that's it.
3. **Don't reinvent.** When you need a new screen, compose the existing components. If a new pattern is needed, add it here first so the system stays single-source-of-truth.
