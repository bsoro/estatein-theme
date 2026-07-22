# Estatein — Custom WordPress Theme

Dark-theme real estate WordPress theme converted from the [Estatein Figma UI template](https://www.figma.com/design/c3dzEUDCe7jgqCRn7tGOXs/). Fully custom — no page builders, no plugin dependencies. Object-oriented PHP 8.3, Vite-powered assets, ITCSS/BEM SCSS.

> Full design/architecture analysis: [`../docs/ANALYSIS.md`](../docs/ANALYSIS.md)

## Requirements

- PHP **8.3+**
- WordPress **6.5+**
- Node **20+** and Composer **2** (development only)

## Installation

1. Copy (or symlink) the `estatein/` folder into `wp-content/themes/`.
2. For production, ship the folder **with** `dist/` built (`npm run build`) — `vendor/` and `node_modules/` are not needed at runtime (the theme has a built-in PSR-4 autoloader fallback).
3. Activate **Estatein** in *Appearance → Themes*.

## Local Development

```bash
composer install   # PHP dev tooling (PHPCS, PHPStan)
npm install        # Front-end tooling (Vite, Sass, linters)

npm run dev        # Vite dev server + HMR (writes dist/hot; PHP auto-detects it)
npm run build      # Production build → dist/ (hashed assets + manifest)
```

While `npm run dev` runs, the theme loads assets from the Vite dev server with hot module replacement. Stop the server (or delete `dist/hot`) to serve the production build.

### Quality tooling

```bash
composer lint      # PHPCS (WordPress Coding Standards)
composer lint:fix  # PHPCBF auto-fix
composer analyse   # PHPStan (level 6, WordPress stubs)
npm run lint       # ESLint + Stylelint
npm run format     # Prettier
```

A Husky pre-commit hook runs `lint-staged` (ESLint/Stylelint/Prettier on staged files).

## Architecture

```
estatein/
├── app/                    # PSR-4 PHP (namespace Estatein\)
│   ├── Core/               # Container, ServiceProvider base, Vite resolver
│   ├── Providers/          # Boot-time service providers (setup, assets, …)
│   ├── PostTypes/          # Custom post types      (Phase 3+)
│   ├── Taxonomies/         # Custom taxonomies      (Phase 3+)
│   ├── Services/           # Business logic         (Phase 3+)
│   └── Theme.php           # Kernel: registers all providers
├── resources/
│   ├── scss/               # ITCSS: settings → tools → generic → elements
│   │                       #        → objects → components → utilities → pages
│   ├── js/                 # ES modules; per-component, code-split via Vite
│   ├── fonts/              # Self-hosted Urbanist variable font
│   └── images|icons/       # Source assets
├── template-parts/         # Reusable render partials (components/, layout/)
├── page-templates/         # Custom page templates
├── dist/                   # Vite build output (git-ignored)
├── theme.json              # Editor design tokens (palette, type, layout)
├── functions.php           # Bootstrap only — no logic
└── vite.config.js
```

**Principles**

- Templates render; all logic lives in `app/` classes wired through a small DI container.
- Every design token from Figma is a CSS custom property (`resources/scss/settings/_tokens.scss`) and mirrored in `theme.json`.
- BEM classes with ITCSS namespaces: `.o-` objects, `.c-` components, `.u-` utilities, `.is-/.has-` states.
- Mobile-first; fluid `clamp()` type/spacing between the 390 / 1440 / 1920 design keyframes.

## Design tokens

| Token group | Source |
|---|---|
| Colors | Figma variables (`Purple/60 #703BF7`, `Grey/08–60`, `White`) |
| Typography | Urbanist variable font, fluid scale 14→18px body, 30→60px H1 |
| Layout | 1596px container, fluid gutters 16→80px |
| Radii | 10px buttons/inputs, 12px cards, pill badges |

## Roadmap / status

- [x] **Phase 0** — Scaffold: OOP bootstrap, Vite, ITCSS tokens, linting, fonts
- [ ] Phase 1 — Design system components (buttons, forms, cards, icons)
- [ ] Phase 2 — Global shell (banner, header, footer, CTA, options)
- [ ] Phase 3 — Home + `property`/`testimonial`/`faq` CPTs
- [ ] Phase 4 — Properties archive + filters
- [ ] Phase 5 — Property single
- [ ] Phase 6 — About
- [ ] Phase 7 — Services
- [ ] Phase 8 — Contact
- [ ] Phase 9 — Blog/search/404, SEO, a11y & performance audit
