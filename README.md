# Visual Builder for TastyIgniter v4+

Elementor-style live drag-and-drop Visual UI, Page & Theme Builder extension for TastyIgniter `^4.0`.

## Features
- **Live Visual Studio**: Full-screen 2-pane editor with real storefront `<iframe>` preview and Desktop / Tablet / Mobile viewport switcher.
- **Drag & Drop + Inline Editing**: 9 column presets, drag-and-drop widgets across sections/columns, reorder controls, and double-click inline editing.
- **36 Widgets**: Basic elements, Restaurant & Marketing blocks (including **3D WebGL Hero** powered by Three.js, **Parallax & Scroll Reveal Showcase**, and **Kinetic Marquee Ribbon**), Navigation/Logo/Social parts, and live TastyIgniter widgets (`local-header`, `local-search`, `featured-items`, `slider`, `categories`, `menu-item-list`, `cart-box`, `fulfillment`, `checkout`, `location-list`, `reviews`, `booking`, `contact`, `newsletter-subscribe-form`).
- **20 Starter Templates**: Pre-built templates for Home (including Three.js Atelier 3D & Kinetic Glass themes), Menu, Reservation, Cart, Locations, Contact, Landing pages, Header (Atelier Luxury Masthead & Frosted Glass Navbar), and Footer (with replace or append modes).
- **Global Theme Styler**: Site-wide color palette, Google Fonts typography, border radii, button styles, and custom CSS compatible with Bootstrap and Tailwind TastyIgniter themes.
- **Header & Footer Builder**: Visually replace the active theme's header and footer without editing theme files, with 1-click restore to the original template.
- **Multilingual UI & Per-Locale Layouts**: English (`en`, default) and Italian (`it`) Studio/Admin interface switcher, plus per-locale layout overrides (`*` global fallback + specific storefront locales).
- **Revisions & JSON Export/Import**: Automatic publish snapshots with 1-click restore and portable JSON import/export.

## Requirements
- PHP `^8.2`
- TastyIgniter `^4.0`

## Installation via Composer (Recommended)
```bash
composer require rossinipaolo/ti-ext-visualbuilder
php artisan igniter:up
```

## Manual Installation
1. Clone or extract this repository to `extensions/rossinipaolo/visualbuilder`.
2. Run migrations / enable in **System > Extensions** (or run `php artisan igniter:extension-install rossinipaolo.visualbuilder`).
3. Open **Design > Visual Builder** in TastyIgniter Admin.
