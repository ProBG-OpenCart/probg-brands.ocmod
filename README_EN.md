# ProBG Brands for OpenCart 3

A standalone OpenCart 3 module that displays offered brands/manufacturers as logos linked directly to the standard manufacturer pages.

The module is intended primarily for the home page, but it can be assigned to any OpenCart layout through the standard **Design → Layouts** system.

## Version

Current development version: **0.1.0**

## Features

- uses standard OpenCart manufacturers without duplicating brand data;
- links every logo to `product/manufacturer/info`;
- **Selected brands** mode with autocomplete search;
- manual ordering for selected brands;
- **All brands** mode;
- all-brand sorting by manufacturer `sort_order` or name;
- optional filtering to manufacturers with active products in the current store;
- optional hiding of manufacturers without a logo;
- optional brand name below the logo;
- multilingual module title;
- optional title display;
- configurable logo width and height;
- optional brand limit;
- separate desktop, tablet and mobile column counts;
- **Grid** and **Carousel** frontend modes;
- carousel autoplay, interval and loop settings;
- image lazy loading and `decoding="async"`;
- responsive frontend without a Bootstrap JavaScript dependency;
- `prefers-reduced-motion` support;
- no additional database tables — configuration is stored through the standard OpenCart module storage.

## Installation

1. Build `probg-brands.ocmod.zip` with the `upload/` directory at the ZIP root.
2. Upload it from **Extensions → Installer**.
3. Open **Extensions → Extensions → Modules**.
4. Install **ProBG Brands**.
5. Create and save a module instance.
6. Add it to **Design → Layouts → Home**, for example in `Content Top` or `Content Bottom`.

## Brand source

**Selected brands** lets the administrator add specific manufacturers using autocomplete. The list order is preserved on the storefront.

**All brands** automatically loads manufacturers available to the current store and can sort them by OpenCart `sort_order` or by name.

## Active product filtering

When enabled, a manufacturer is shown only when it has at least one product that meets all of the following conditions:

- `status = 1`;
- `date_available <= NOW()`;
- assigned to the current `store_id`.

## Logos

The module uses the standard `manufacturer.image` field. If **Hide brands without logo** is disabled, OpenCart's standard `no_image.png` placeholder is used.

## Grid mode

Grid mode uses CSS Grid with independent desktop, tablet and mobile column settings.

## Carousel mode

Carousel mode uses vanilla JavaScript and supports previous/next controls, autoplay, configurable interval, loop, responsive recalculation, hover/focus pause and reduced-motion preferences.

## Database

The module creates no custom tables. Module instances and settings are stored using OpenCart's standard `setting/module` mechanism.

## Compatibility

The architecture targets **OpenCart 3.x**. A real installation/upgrade test on the exact supported versions is required before a stable release.

## License

Copyright © ProBG.
