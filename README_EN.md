# ProBG Brands for OpenCart 3

A standalone OpenCart 3 module that displays offered brands/manufacturers as logos linked directly to the standard manufacturer pages.

The module is intended primarily for the home page, but it can be assigned to any OpenCart layout through the standard **Design → Layouts** system.

## Version

Current development version: **0.1.0**

## Installation package

The ready-to-install package for **Extensions → Installer** is:

`probg-brands.ocmod.zip`

The archive contains the `upload/` directory at its root and is generated automatically from the current module source files.

## Features

- uses standard OpenCart manufacturers without duplicating brand data;
- links every logo to `product/manufacturer/info`;
- **Selected brands** mode with autocomplete search;
- automatically shows all manufacturers when no brands are selected;
- manual ordering for selected brands;
- **All brands** mode;
- all-brand sorting by manufacturer `sort_order` or name;
- optional filtering to manufacturers with active products in the current store;
- optional hiding of manufacturers without a logo;
- optional brand name below the logo;
- multilingual module title and description;
- optional title display;
- description is displayed only when populated for the current language;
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

1. Download `probg-brands.ocmod.zip` from the repository.
2. Upload it from **Extensions → Installer**.
3. Open **Extensions → Extensions → Modules**.
4. Install **ProBG Brands**.
5. Create and save a module instance.
6. Add it to **Design → Layouts → Home**, for example in `Content Top` or `Content Bottom`.

## Title and description

Each active language can have its own **Title** and **Description**. The title can be disabled with the **Show title** setting. The description is rendered below the title only when text is available for the current language.

The description is stored as plain text and is safely escaped by Twig without HTML interpretation.

## Brand source

**Selected brands** lets the administrator add specific manufacturers using autocomplete. The list order is preserved on the storefront.

If **Selected brands** is active but the list is empty, the module automatically falls back to all manufacturers available in the current store. An empty selection therefore never produces an empty storefront block.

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

A code-level compatibility review has been completed against the official **OpenCart 3.0.3.7** and **OpenCart 3.0.3.9** source code.

The following interfaces used by the module were verified:

- `setting/module` module instance storage;
- admin and catalog `catalog/manufacturer` models;
- `user/user_group::addPermission()`;
- `Document::addStyle()` and `Document::addScript()`;
- Twig 2.x templates and the standard OpenCart autocomplete implementation;
- Extension Installer directories used by the package.

The module does not rely on APIs or structures introduced only in OpenCart 3.0.3.9, so the current implementation is architecturally compatible with **OpenCart 3.0.3.7**.

A real installation and storefront test on each officially supported version is still required before a stable release.

## Support development

If this module is useful to you and you would like to support its development:

[![Buy me a coffee](https://img.shields.io/badge/Buy%20me%20a%20coffee-Revolut-0075EB?style=for-the-badge&logo=revolut&logoColor=white)](https://revolut.me/vtotev)

## License

Copyright © ProBG.
