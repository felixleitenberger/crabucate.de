# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A static website at `crabucate.de`, hosted on IONOS webhosting. There is no build step, no framework, and no dependencies — 40 hand-written HTML pages plus the forty generated ones under `/bestiary/` (see below).

## Deployment

Pushing to `main` triggers `.github/workflows/deploy.yml`, which mirrors the repository to the webspace over SFTP using `lftp`. The document root is `/public`.

Credentials live in GitHub repository secrets: `IONOS_SFTP_HOST`, `IONOS_SFTP_USER`, `IONOS_SFTP_PASSWORD`.

The workflow mirrors with `--delete`, so files removed here are removed on the server. Repository-only files (`CLAUDE.md`, `app.md`, `notes/`, `og-image.html`, `.github/`, `.claude/`) are excluded — extend that list when adding files that must not be published. `notes/` holds the per-app working documents (App-Store-Checklisten, Textentwürfe, Datenschutz-Quelltexte) that must never reach the webspace — including `notes/bestiary/`, the source of the forty `/bestiary/` pages.

`.htaccess` handles what GitHub Pages used to do implicitly: HTTPS enforcement, `www` → apex redirect, compression, cache headers, and `ErrorDocument 404 /404.html`. It also redirects `/platzwahl/support` (the support URL App Store Connect stores for Platzwahl) to `/platzwahl.html#support`.

PNGs are cached for a year. When an app icon is replaced under the same path, append a version query to every reference (`icon.png?v=2`) so returning visitors get the new one; the Ruhe generator carries the same suffix in `ICON_V`.

## Structure

German pages live at the root, English mirrors under `/en/`. SEO guide pages sit in `/guides/` (14) and `/en/guides/` (9). The three newest — `arbeitszeiterfassung-lehrer`, `jahresarbeitszeit-lehrer-berechnen`, `ueberstunden-lehrer` — belong to the Lehrer Arbeitszeit Tracker and are German-only like the app page itself; so is `muendliche-pruefung-ki`, which belongs to Abfrage. `classroom-management` ties Platzwahl, Team Zufall and Ruhe into one lesson workflow and is the one guide that exists in all nineteen Ruhe languages — see below.

### `/bestiary/` — Daily Bestiary in ten languages

The app ships in the ten languages the App Store entry is localised for, so the
page does too. It is the one section with its own URL shape, and the shape is
not negotiable: App Store Connect stores `crabucate.de/bestiary`,
`/bestiary/privacy`, `/bestiary/support` and `/bestiary/terms`, the app's
settings link to two of them, and every RevenueCat paywall carries the other
two in its footer. Those four addresses are **English** — the review clicks
them and the store's base territory is the USA. The other nine languages sit
beneath: `/bestiary/de/`, `/bestiary/fr/`, `/bestiary/es/`, `/bestiary/it/`,
`/bestiary/pt-br/`, `/bestiary/ja/`, `/bestiary/ko/`, `/bestiary/zh-hans/`,
`/bestiary/zh-hant/`, each with its own `privacy/`, `terms/` and `support/`.
Extensionless URLs come from directories with an `index.html`, not from a
rewrite rule.

Forty near-identical files are not maintainable by hand, so they are generated:

```
python3 notes/bestiary/build.py     # schreibt bestiary/** und den Bestiary-Block in sitemap.xml
```

The texts live one file per language in `notes/bestiary/i18n/<code>.json`, the
markup and the CSS in `notes/bestiary/build.py`. **Edit those, never the
generated HTML** — the next run overwrites it. Both stay under `notes/` and
therefore off the webspace; the generated pages are committed and shipped, so
the site still has no build step. Adding a language means one JSON file plus
one row in `LANGS`; the language switcher, the `hreflang` block and the sitemap
follow from there. The screenshots are the store's own, one set per language,
under `images/bestiary/screenshots/<code>/`.

### `/ruhe/` — Ruhe in the app's further languages

Ruhe is localised into 21 languages; the site covers 19 of them (Spanish and
Portuguese once each, as `es` and `pt-br`). German and English stay
**hand-written** at `ruhe.html`, `ruhe-privacy.html` and their `/en/`
counterparts — App Store Connect stores those addresses. The other seventeen
are generated to `/ruhe/<code>/` and `/ruhe/<code>/privacy/`:

```
python3 notes/ruhe/build.py     # schreibt ruhe/**, Sprachwähler + hreflang der sechs DE/EN-Seiten, Ruhe-Block in sitemap.xml
```

The same script also writes the Classroom-Management guide for those seventeen
languages to `/ruhe/<code>/classroom-management/` (texts under the `guide` key of
each JSON file) and a guide card on every Ruhe page. Its German and English
versions are hand-written at `guides/classroom-management.html` and
`en/guides/classroom-management.html`; the generator takes the guide CSS from the
German one and keeps the language menu and `hreflang` of both in sync. Platzwahl
exists only in DE/EN, so the generated guides link to its English page. Team
Zufall is named and linked per language: the generator takes the app's name from
`notes/team-zufall/i18n/<code>.json` and links `/team-zufall/<code>/`; for `cs`
and `zh-hant`, which the app does not speak, it uses "Team Draw" and the English
page. The Ruhe JSON files keep writing "Team Zufall" — the script swaps it.

Texts live in `notes/ruhe/i18n/<code>.json`. The generator takes the inline
CSS and the feature icons **from `ruhe.html` / `ruhe-privacy.html`**, so a
design change is made there and then the script is re-run. It also rewrites the
language menu and the `hreflang` block of the four hand-written pages, so a new
language is one JSON file plus one row in `LANGS`. Edit the JSON, never the
generated HTML.

### `/team-zufall/` — Team Zufall in the app's further languages

The app ships in 19 languages and has a **different name in each** (Team Draw,
Team Tirage, チーム抽選, Жребий Команд …, from the app's `InfoPlist.xcstrings`).
In English it is **Team Draw** — every page under `/en/` says so; only the
German pages say Team Zufall. File names and URLs (`team-zufall.html`,
`images/team-zufall/`) stay as they are, App Store Connect stores
`en/team-zufall.html`.

German and English stay **hand-written** (`team-zufall.html`,
`en/team-zufall.html`). The other seventeen are generated to `/team-zufall/<code>/`:

```
python3 notes/team-zufall/build.py     # schreibt team-zufall/**, Sprachwähler + hreflang der zwei DE/EN-Seiten, Team-Zufall-Block in sitemap.xml
```

Texts live in `notes/team-zufall/i18n/<code>.json`, `{n}` stands for the app's
name in that language. Taglines and screenshot alt texts are the store
screenshots' headlines (`ASO/screenshots-editor/pipeline/project.py` in the app
repo). CSS and feature icons come **from `team-zufall.html`**. Privacy policy and
terms exist only in DE/EN (`privacy.html`, `terms.html` are Team Zufall's); the
generated pages link the English ones. The website's own privacy page is `datenschutz.html` /
`en/datenschutz.html`; the start pages, the Impressum, the guides and `404.html` link it in
their footer, app pages keep their app's own. Where Ruhe has the Classroom-Management
guide in that language, the page links it. After re-running `notes/ruhe/build.py`
nothing here changes, but after adding a Team Zufall language re-run the Ruhe
script so its guides pick up the new name and link.

`lehrer-arbeitszeit.html` and `lehrer-arbeitszeit-privacy.html` are **deliberately German-only** and have no `/en/` counterpart: the app ships the Ferien- and Feiertagstermine of the sixteen German states and is useless elsewhere. Their `hreflang` therefore names only `de`, and the English start page lists three apps where the German one lists four. Do not "fix" that asymmetry by machine-translating the pages.

`abfrage.html`, `abfrage-privacy.html` and `abfrage-terms.html` are German-only for the same kind of reason: the app is sold only in Germany, Austria and Switzerland, speaks only German and grades by the KMK scale. App Store Connect stores `abfrage.html`, `abfrage-privacy.html` and `crabucate.de/abfrage/support` (`.htaccess` sends it to `abfrage.html#support`). The page carries two inline demos, the scoring card (`#ausprobieren`, KMK thresholds in its script, same rounding to half BE as the app) and the projector (`#beamer`, the sample cell figure as an SVG `<symbol>`, ported from `SampleContent.cellFigure()` in the app). The prices in `#preise` are copied from `AppStore/Metadata.md` in the app repo; change them there and here together.

Images are grouped per app: `images/<app>/icons/{light,dark}/icon.png` and
`images/<app>/screenshots/{light,dark}/`. App icons from Icon Composer are exported with
`ictool <App>.icon --export-image --platform iOS --rendition Default|Dark --width 256 --height 256 --scale 2`
and run through `pngquant`. Daily Bestiary is the exception on
both counts: Icon Composer exports one icon for both themes, so it is a plain
`images/bestiary/icon.png` with no `<picture>` around it, and its screenshots
are split by language rather than by theme
(`images/bestiary/screenshots/<code>/`). Ruhe keeps the usual `icons/{light,dark}/` but likewise
splits its screenshots by language (`images/ruhe/screenshots/<code>/`, all 19): they are the store's
marketing images with the headline burned in, resized to 552 px and run through `pngquant`.
Platzwahl's App-Store set (version 1.4, iPad portrait, four images) sits under
`images/platzwahl/screenshots/{de,en}/01.png`–`04.png`, 552 px, `pngquant`; `screenshots/light/` keeps
the older landscape captures the guides still show.
Team Zufall splits its store screenshots by language too (`images/team-zufall/screenshots/<code>/`,
all 19, `01.png`–`06.png`, the iPhone set from `~/Developer/Team Zufall/AppStore Screenshots Remake/`,
552 px, `pngquant`); `screenshots/light/` only keeps what the guides still use.
Assets all apps share — the crab logo, the two App Store badges — sit directly in `images/`. The nav shows `images/crabucate-96.jpg`; `crabucateSquare.jpg` (1024 px) is only the JSON-LD logo and the source for `favicon.ico` and `apple-touch-icon.png` in the root, which every page links in its `<head>` (absolute paths, like `404.html`). Only
files the site actually references are kept; App Store deliverables and raw simulator captures were
removed and are recoverable from git history if a submission needs them.

### Hero scenes

Every app page (and every start-page tile) opens with a rendered scene: the real screenshots in
CSS-drawn iPad/iPhone frames, overlapping, on a transparent background. They are generated:

```
python3 notes/heroes/build.py            # alle Szenen
python3 notes/heroes/build.py ruhe       # nur eine: ruhe, bestiary, platzwahl, team-zufall, tracker, abfrage
```

The script renders each scene with headless Chrome at 2× (2560×1800) and packs it as WebP with
alpha, so the shadow lives in the alpha channel and the image works on light and dark grounds. The
sources are **not** in this repo but in the app projects next to it (`~/Developer/Ruhe/…`,
`~/Developer/Wildcards/fastlane/screenshots/…`, `~/Developer/Platzwahl/appstore_screenshots/v14/{ipad,iphone}/raw/`,
`~/Developer/Lehrer Arbeitszeit/Screenshots/`, `~/Developer/Abfrage/AppStore/Screenshots/raw/`). Team Zufall is the exception: its scene is the
TV-plus-iPhone composite the app's own screenshot pipeline renders for the projector slide
(`~/Developer/Team Zufall/ASO/screenshots-editor/public/screenshots/apple/ipad/<locale>/tv.png`,
2400×1960), which the script only converts to WebP, one per language. It shows the live projector
mode on purpose, the feature the page leads with. Outputs: `images/ruhe/hero/<code>.webp` (19),
`images/bestiary/hero/<code>.webp` (10), `images/platzwahl/hero/{de,en}.webp`,
`images/team-zufall/hero/<code>.webp` (19), `images/abfrage/hero/de.webp` and `images/lehrer-arbeitszeit/hero/{light,dark}/hero.webp` — the
last one sits in `light/`/`dark/` folders because `theme.js` recognises the dark source by that
path segment.

Every scene also exists as `<name>-1280.webp` (1280 px wide, written by the same script). Pages name
both in `srcset` with `sizes="(max-width: 860px) 100vw, 60vw"`, so phones load the small one; the
three generators write that markup themselves. `notes/og/build.py` ignores the `-1280` files.

### Link previews (og:image)

Every app page, its guides and the generated language pages carry an `og:image` of their app in
their language, plus `twitter:card`. The images are generated from the hero scenes:

```
python3 notes/og/build.py            # alle
python3 notes/og/build.py platzwahl  # nur eine App
```

Output: `images/og/<app>/<code>.jpg`, 1200×630. Re-run it after a hero changes. The three
generators write the tags themselves; the start pages keep `og-image.png`.

When checking which images are still in use, read `src`/`srcset`/`url()` **attribute values**, not
a free-text pattern. Filenames have contained spaces, quotes and parentheses, and a naive pattern
silently misses them.

There is still no build step. Shared code lives in `/assets/`, page-specific code stays inline:

| Where | What |
|-------|------|
| `assets/base.css` | Design tokens, dark mode, reset, nav/footer/toggle chrome — everything that was byte-identical across pages |
| `assets/theme.js` | The theme toggle, loaded with `defer` |
| `assets/lang.js` | The language switcher's outside-click and Escape handling, loaded with `defer` |
| `assets/groups.css`, `assets/groups.js` | The random group generator in the browser, embedded at `#generator` in `guides/zufallsgruppen-generator.html` and `en/guides/random-group-generator.html`. Texts are `data-*` attributes on `<section class="gg">`, so one script serves both languages. Nothing is sent or stored; keep it that way, the pages promise it |
| `assets/app.css` | Layout of the app-page family: nav, hero stage, screenshot strip, features, steps, guide links, FAQ accordion, closing, footer. Loaded after `base.css` on the hand-written app pages (Ruhe, Tracker, Platzwahl, Team Zufall, DE/EN) and by both generators for the Ruhe and Bestiary index pages. Each page sets only `--app`/`--app-text`/`--app-dim` as `var()` references in its inline `:root` |
| inline `<style>` | Everything specific to one page or page family (layout, hero, guide article styles) |
| inline `<script>` in `<head>` | Only the 150-byte anti-flash snippet, see below |

Link `/assets/` with **relative** paths — `assets/…` at the root, `../assets/…` under `/en/` and
`/guides/`, `../../assets/…` under `/en/guides/`. Absolute paths look fine on the server but break
when a page is opened straight from disk, which silently drops all styling and leaves default blue
links. `404.html` is the one exception and must stay absolute: Apache serves it for a request at
any depth, and the browser resolves relative URLs against the requested URL, not the error page's
location.

Load order matters: `base.css` comes before the inline `<style>`, so a page can override any shared rule simply by declaring it. That is how pages with a different `nav`, `footer`, `body` or `.nav-logo` keep their own version — those genuinely differ and were deliberately left inline.

When adding a rule, ask whether it is identical everywhere. If yes it belongs in `base.css`; if not, keep it inline. Do not move `nav`, `footer`, `.nav-logo` or `body` into `base.css` without checking all 39 pages — they have several legitimate variants.

The font stack is system-native (`-apple-system, BlinkMacSystemFont, …`), no webfonts.

DE and EN counterparts reference each other via `hreflang` and each carry a `canonical` link — keep both in sync when adding pages, and add new URLs to `sitemap.xml`.

## Reach: app banner and IndexNow

App pages, their guides and all generated pages carry `<meta name="apple-itunes-app" content="app-id=…">`,
Safari's native install banner on iPhone and iPad. The three generators write it themselves; a new
hand-written page for an app needs the line by hand.

`<key>.txt` in the root is the IndexNow key. After a deploy, `python3 notes/indexnow.py` reports all
sitemap URLs (or only the paths given) to Bing, Yandex and the other IndexNow engines. Google does not
take part; for Google, resubmit the sitemap in the Search Console.

## The language switcher

Top right in the nav, between the back link and the theme toggle, on all 72
pages that exist in more than one language. It is a `<details class="lang-menu">`
— opening and closing is the element's own doing, so it works with JavaScript
switched off; `assets/lang.js` only adds closing on a click elsewhere and on
Escape, and stores an explicit DE/EN choice in `localStorage.lang` (which is
what the start page's inline redirect reads). The eight further languages exist
only under `/bestiary/` and would steer nothing, so they are not stored.

Every language of a page stands as a real link in its markup, the current one
as a `<span class="lang-item--active">`. The links point at the **same page** in
the other language, never at its start page. Under `/bestiary/` `build.py`
writes them; everywhere else they are in the file. There is no shared include —
this site has no build step — so a new translated page needs its entry adding on
both sides, exactly as `hreflang` does.

The six deliberately German-only pages (`lehrer-arbeitszeit.html`, its privacy
page, the three Arbeitszeit guides, `sitzplan-grundschule.html`) get **no**
switcher: a menu with one entry is a dead control. `404.html` has none either.

The styles sit in `base.css` because they are identical everywhere. One rule
there is load-bearing: `.lang-item { border-bottom: 0 }`. Eight legal pages
colour and underline every `a` in their own inline `<style>`, which is loaded
after `base.css` — a class beats a type selector regardless of order, which is
the only reason the switcher does not turn orange and underlined there.

## Design tokens (CSS custom properties)

All defined once in `assets/base.css`:

| Variable     | Light                  | Dark                   | Usage                  |
|--------------|------------------------|------------------------|------------------------|
| `--bg`       | `#FBF6EF`              | `#17120E`              | Page background        |
| `--fg`       | `#241F1A`              | `#F3ECE3`              | Body text              |
| `--accent`   | `#B04D1C`              | `#E98544`              | Highlights, links      |
| `--muted`    | `#6B6358`              | `#A3998B`              | Secondary text         |
| `--line`     | `rgba(176,77,28,0.15)` | `rgba(233,133,68,0.22)`| Dividers               |
| `--card-bg`  | `#FFFFFF`              | `#211A15`              | Cards                  |
| `--nav-bg`   | `rgba(251,246,239,0.85)`| `rgba(23,18,14,0.85)` | Sticky nav backdrop    |
| `--prose`    | `#4A443C`              | `#CAC0B2`              | Guide body copy        |
| `--tz`       | `#F07D4A`              | unchanged              | Team Zufall accent     |
| `--tz-text`  | `#B8481A`              | `#F2925E`              | Team Zufall text       |
| `--pw`       | `#F5923A`              | unchanged              | Platzwahl accent       |
| `--pw-text`  | `#9C570D`              | `#F0A65B`              | Platzwahl text         |
| `--la`       | `#F79D39`              | unchanged              | Lehrer-Arbeitszeit accent |
| `--la-text`  | `#8F4F0E`              | `#F5B06A`              | Lehrer-Arbeitszeit text |
| `--db`       | `#E8622C`              | unchanged              | Daily Bestiary accent  |
| `--db-text`  | `#A8421A`              | `#F08A50`              | Daily Bestiary text    |
| `--ru`       | `#FF9300`              | unchanged              | Ruhe accent            |
| `--ru-text`  | `#9E5600`              | `#FFB04D`              | Ruhe text              |
| `--abf`      | `#FF8A1F`              | unchanged              | Abfrage accent         |
| `--abf-text` | `#A04E00`              | `#FFA552`              | Abfrage text           |

`lehrer-arbeitszeit.html` declares five further tokens in its own inline `:root` — `--frame-a/-b/-c`
and `--frame-rim` for the CSS iPhone mockup, plus `--soll`, `--ist` and `--over` for the
Jahresarbeitszeit calculator. They are page-local on purpose (nothing else uses them) but repeat the
dual-block pattern from `base.css`: media query first, `:root[data-theme="dark"]` second. The
calculator reads `--ist`/`--over` back out via `getComputedStyle` to build the two-tone bar, so those
two must stay resolvable custom properties — inlining the colours in the JS would break the toggle.

That page also renders its screenshot strip without a bezel image: the frame is pure CSS on `.phone`, and
the pill over the status bar (`.phone-island`) is positioned in percent so it scales with the
mockup. The screenshots themselves are raw simulator captures at 828 px (iPhone) width, run through
`pngquant`.

Guide pages add three aliases in their own inline `:root`, pointing at whichever app that guide
belongs to — `--app: var(--pw); --app-text: var(--pw-text); --app-dim: var(--pw-dim);` (or the
`--tz` trio). They must stay `var()` references, never literal colours: the dark overrides apply to
`--pw-text`, so a hardcoded `--app-text` would silently keep its light value in dark mode.

## Dark mode

Follows the OS by default; the nav toggle has two states, light and dark, and persists the
choice in `localStorage.theme` (no entry means: follow the OS). All of it lives in `assets/base.css`
and `assets/theme.js` — a new page needs nothing beyond the `<link>`, the `<script>`, the head
snippet and the button markup. The button's label comes from `TEXTS` in `theme.js`, keyed by
`<html lang>`; it carries all ten languages of `/bestiary/` and falls back to German for anything
else.

`base.css` carries the dark tokens twice on purpose:

```css
@media (prefers-color-scheme: dark) { :root:not([data-theme="light"]) { …tokens… } }
:root[data-theme="dark"] { …tokens… }
```

The media query serves the automatic case, the attribute selector the manual one. Both have
specificity (0,2,0), so source order decides and the manual block must stay second.

The `<html>` element gets `data-theme` from a blocking inline script in `<head>`. That snippet
stays inline deliberately: an external file would only run after a round-trip and the page would
flash the wrong theme until then. It also sets `class="js"`, which is what reveals the button —
without JavaScript it stays hidden and the media query alone still gives automatic dark mode.

A click always switches to the opposite of what is currently visible (stored choice, otherwise the
system), so the first click always changes something. There is no way back to "follow the OS" from
the button; that was dropped on purpose. The icon shows the visible state (sun or moon); the
`ico-auto` SVG is still in every page's markup but hidden by `base.css`.

`theme.js` recognises the dark source by the `/dark/` segment of its path, so icon files must stay
inside their `light/` and `dark/` folders — renaming those folders breaks the toggle silently.

The app icons carry their own rounded corners with transparent outside, and their curve is rounder
than the `border-radius` the CSS clips them with — so never put a `background` behind an icon
element. It shows up as a coloured crescent along the edge, which is what `.tile-icon--tz` and the
Team Zufall `.hero-icon` used to do. Icon elements get no background and no glow, on either app.

Three things do not come from tokens. The app icons swap via `<picture>` + `<source media="(prefers-color-scheme: dark)">`
(`images/<app>/icons/light/icon.png` / `.../dark/icon.png`), the black Apple badge is flipped to the white one with
`img[src*="App_Store_Badge"] { filter: invert(1); }`, and both of those plus the `theme-color`
metas are media-query driven — so the toggle script rewrites their `media` attributes to
`all` / `not all` when a manual choice is active. A new `<picture>` or `theme-color` needs no
extra wiring; the script finds them by selector.

From 1 December to 6 January `theme.js` puts the class `xmas` on `<html>`; `base.css` then lets snow fall behind the content (`body::after`, `html::after`, colour `--snow`, off with reduced motion) and puts a hat on the nav logo. Nothing has to be removed after the holidays.

Box-shadows keep their light values on purpose — at 5–16 % alpha they simply fade out on dark,
where `--card-bg` and `--line` carry the elevation instead.

Headless Chrome cannot emulate `prefers-color-scheme` (`--force-prefers-color-scheme` is a no-op).
To screenshot dark mode, copy the site and swap `light` ↔ `dark` in the media queries.
