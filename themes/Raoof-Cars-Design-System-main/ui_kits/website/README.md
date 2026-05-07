# Raoof Cars — Website UI Kit

A high-fidelity click-thru recreation of the Raoof Cars marketing site (Arabic RTL).

**Pages:** Homepage (الرئيسية) → Fleet (اسطول السيارات) → Services (خدماتنا).

**Stack:** React 18 (CDN) + Babel standalone + Lucide icons (CDN). No build step.

**To preview:** open `index.html` directly. Use the navbar to click between pages.

## Components

| File | Purpose |
|---|---|
| `Navbar.jsx` | Sticky black RTL nav: wordmark right, links center, social icons left. |
| `Hero.jsx` | Full-bleed photo hero with dark overlay + Arabic headline + dual CTA. |
| `ServiceStrip.jsx` | 3-column dark-translucent strip overlapping bottom of hero. |
| `FeatureCards.jsx` | 3 feature cards on cream — "ماذا نقدم لكم؟" section. |
| `USPSection.jsx` | Gold/cream split with checklist of benefits. |
| `BookingForm.jsx` | Pickup, destination, date, service type, name, phone. |
| `StatsCounter.jsx` | Cars / cities / years / support stats on black. |
| `FleetCards.jsx` | Two large cards: with-driver vs without-driver. |
| `ServicePanel.jsx` | Half-photo / half-text panel used in 4-up grid. |
| `WhatsAppFab.jsx` | Floating WhatsApp button (bottom-left, RTL). |
| `Footer.jsx` | Black footer: logo, contact, address, social. |
| `pages.jsx` | `<HomePage>`, `<FleetPage>`, `<ServicesPage>` compositions. |
| `index.html` | Mounts everything; tracks current page in state. |
