# Safaie Imperial (`safaie-imperial`)

A standalone WordPress Full-Site Editing (Block) theme (`theme.json` v3) built for [safaie.io](https://safaie.io), styled around the Imperial College London and `MoCV.cls` colour palettes with self-hosted **Plus Jakarta Sans**, **Inter**, and **JetBrains Mono** typography and a persistent **Obsidian & Imperial Turquoise** dark mode.

## Features

- **Authoritative `theme.json` (v3):** Locks the 13-colour Imperial + `MoCV.cls` palette, 4 Imperial gradients, fluid type scale (`x-small`–`xx-large`), spacing tokens (`10`–`60`), layout widths (`780px` reading / `1080px` wide), and native defaults for headings (`h1`–`h6`), links, buttons, quotes, pullquotes, code blocks, tables, search bars, and post metadata—matching identically in both the Block Editor and live site.
- **Self-Hosted Variable Fonts (`assets/fonts/`):** Bundled `.woff2` variable fonts (`Plus Jakarta Sans`, `Inter` regular/italic, `JetBrains Mono`) covering `latin` and `latin-ext` with zero external CDN dependency.
- **Persistent Site-Wide Dark Mode:** Single top-right header toggle (`parts/header.html`) inherited by every template, using `localStorage` (`ms-theme`) and an early `wp_head` script (`functions.php`) for zero-flash navigation, Back/Forward cache sync, colour-faithful paper matting behind scientific PNG figures, and a dark-adapted GitHub chart.
- **Complete Block Template Coverage:** `front-page`, `page`, `page-no-title`, `wp-custom-template-research-topics`, `single`, `home`, `archive`, `search`, `404`, and `index`, plus shared `header`, `footer`, and `post-meta` parts.

## Repository Layout

```text
.
├── theme.json                 # Design tokens, self-hosted fontFace declarations, element & block styles
├── style.css                  # Theme header, light/dark CSS variables, components & mobile nav overlay
├── functions.php              # Editor style parity & zero-flash dark-mode persistence
├── readme.txt                 # Standard WordPress theme readme
├── screenshot.png             # Appearance → Themes preview card (1200×900)
├── assets/fonts/              # Self-hosted .woff2 variable fonts (OFL 1.1)
├── parts/                     # header.html, footer.html, post-meta.html
├── templates/                 # All 10 FSE block templates
├── scripts/build-zip.sh       # Packages an upload-ready dist/safaie-imperial.zip
└── .github/workflows/         # Auto-attaches safaie-imperial.zip on v* GitHub releases
```

## Importing into WordPress

### Option 1 — Upload Theme ZIP (WordPress Admin)
1. Clone this repository and build a clean installable ZIP locally:
   ```bash
   git clone https://github.com/AtMostafa/safaie-wordpress-theme.git
   cd safaie-wordpress-theme
   ./scripts/build-zip.sh
   ```
   This creates `dist/safaie-imperial.zip` with the exact `safaie-imperial/` theme folder (excluding repo/dev files).  
   *(Alternatively, download `safaie-imperial.zip` directly from the latest [GitHub Release](https://github.com/AtMostafa/safaie-wordpress-theme/releases).)*
2. In WordPress Admin, go to **Appearance → Themes → Add New Theme → Upload Theme**, upload `safaie-imperial.zip`, and click **Activate** (or **Replace current with uploaded** to update in place).

### Option 2 — WordPress.com GitHub Deployments (Auto-Deploy from `main`)
Because the theme files live directly at the repository root, you can connect this repository directly in WordPress.com (**Settings → Hosting → GitHub Deployments**):
- **Branch:** `main`
- **Destination directory:** `/wp-content/themes/safaie-imperial`

Every push to `main` automatically updates the theme on your site.

## Editing & Releasing

1. Edit `theme.json`, `style.css`, `functions.php`, `parts/*.html`, or `templates/*.html`.
2. Bump `Version:` in `style.css` so browsers and edge caches pick up the new stylesheet automatically.
3. Run `./scripts/build-zip.sh` to generate a fresh `dist/safaie-imperial.zip`, or push a Git tag (e.g. `git tag v1.1.2 && git push --tags`) to build and publish a GitHub Release with `safaie-imperial.zip` attached.

> **Note for fresh WordPress installs:** `parts/header.html` and `parts/footer.html` reference `wp_navigation` ID `4` (`"ref":4`) and `templates/wp-custom-template-research-topics.html` / `templates/home.html` reference media URLs hosted on `safaie.io`. Replace those in the Site Editor if reusing the theme on another site.

## Licence

- Theme code & templates: [GNU General Public License v2.0 or later](LICENSE).
- Bundled fonts (`Plus Jakarta Sans`, `Inter`, `JetBrains Mono`): SIL Open Font License (OFL 1.1).
