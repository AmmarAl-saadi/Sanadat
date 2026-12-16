# SANADAT MASTER THEME — ONE FILE ("Burgundy & Cream")

Give THIS single file to the AI agent and say:
"Apply this master theme to the entire website. Read the whole file, copy the CSS from the last section into the project as master-theme.css, include it in every page, and follow every rule in this file."

Contents: rules (1), color tokens (2), typography (3), layout (4), components (5), architecture (6), acceptance checklist (7), bilingual Arabic/English standard (8), and the complete ready-to-use CSS file at the end.

Reference implementation: Sanadat `resources/views/partials/theme.blade.php` and `resources/css/app.css`.

---
## Prompt to give the agent

You are applying our master brand theme to this website. Follow this spec exactly. Do not invent colors, do not add decorative elements, and do not change any behavior or markup structure beyond what styling and the rules below require.

### 1. Hard rules (non-negotiable)

- **No emojis** anywhere: UI text, headings, buttons, alerts, placeholders, emails, seed data, comments.
- **No decorative icons** — no icon fonts, no decorative SVGs, no emoji-as-icon. Use text labels only. Plain typographic characters (`←` for back links, `×` for close/remove, `✓` in checkbox columns) are allowed only when they replace a standard control.
- **No gradient text and no gradient backgrounds.**
- **No hover effects or hover highlights** — no `:hover` rules that change color, background, border, shadow, or transform. Remove existing ones. Use the cursor and focus states for affordance instead.
- **Flat, plain, professional.** No playful styling, no ribbon badges, no pulsing animations, no decorative shapes.
- **Keyboard focus is required** — keep visible focus: `outline: 2px solid #66001F; outline-offset: 2px;` or brand-colored border on inputs. Functional motion is allowed only for: input border focus, a loading spinner, and a toggle-switch knob.

### 2. Color tokens (define once in `:root`, use variables everywhere)

```css
:root {
  /* Brand — Burgundy */
  --brand-900: #3D0012;
  --brand-800: #52001A;
  --brand-700: #66001F;   /* primary */
  --brand-600: #7F0A2B;
  --brand-500: #9A1B3D;
  --brand-100: #F5D9E0;
  --brand-50:  #FBEFF2;

  /* Neutrals — Cream */
  --bg:        #FEFCEF;   /* page background */
  --surface:   #FFFFFF;   /* cards, inputs, tables */
  --surface-2: #F8F3E2;   /* subtle fills: readonly, alt rows */
  --surface-3: #E9E0CE;   /* borders / dividers */
  --ink:       #2B1B21;   /* body text */
  --muted:     #6E5A60;   /* secondary text */
  --light:     #7D6B71;   /* hints, timestamps */
  --border:    #E9E0CE;
  --border-dark: #D8CBB4;

  /* Semantic — clearly separate from brand */
  --success:    #1B7F5B;  --success-bg: #E3F5EC;
  --warning:    #B26A00;  --warning-bg: #FDF1D8;
  --danger:     #C0392B;  --danger-bg:  #FDECEA;
  --info:       #2F5D8A;  --info-bg:    #E7F0F8;

  /* Shape */
  --radius: 10px;  --radius-lg: 14px;  --radius-xl: 18px;
  --shadow:    0 2px 16px rgba(61, 0, 18, 0.08);
  --shadow-lg: 0 4px 24px rgba(61, 0, 18, 0.12);
}
```

Usage rules:
- Burgundy (`#66001F`) is for: nav bar, headings, primary buttons, links, active states, table header text. **Never use burgundy for body paragraphs.**
- Body text is `--ink` `#2B1B21`.
- Cream `#FEFCEF` is the page background; cards and inputs stay white.
- Destructive actions use `--danger` `#C0392B` (or danger-tinted button), never burgundy, so "delete" never looks like a primary brand action.
- Contrast: body text must be at least 4.5:1 on its background.

### 3. Typography — same dual-font system as the Accounting/Watheeq project

Source of truth: `C:\Users\user\Documents\MY WEBSITES\Accounting before freebuff update\Accounting\watheeq` (`resources/views/layouts/app.blade.php` + `public/css/fonts.css`).

- **English / Latin text: `Plus Jakarta Sans`. Arabic text: `Cairo`.** They are two different fonts used together in one stack — plus Jakarta Sans has no Arabic glyphs, so the browser falls through to Cairo for Arabic characters.
- Universal font stack (apply to `body` and every heading, paragraph, link, button, input, select, textarea, table cell):
  `font-family: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;`
- Weights for both fonts: 400, 500, 600, 700, 800. Weight usage: 400 body, 500/600 labels and secondary, 700 buttons/table headers, 800 page titles and brand.
- Load via Google Fonts once in `<head>`:
  `https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&display=swap`
  (Preferred for private/government deployments: self-host the `.woff2` files with `@font-face` like Watheeq's `public/css/fonts.css`.)
- Keep `letter-spacing: normal; word-spacing: normal;` — do not add tracking to Arabic.
- Tabular numbers (tables, money, counters): keep the same stack with `font-variant-numeric: tabular-nums; font-feature-settings: "tnum" 1;`.
- Arabic sites: `direction: rtl`, `lang="ar"`; English-only sites: keep the same stack, `dir="ltr"`. Bilingual sites (see section 8) set `lang` and `dir` dynamically from the active locale: Arabic → `lang="ar" dir="rtl"`, English → `lang="en" dir="ltr"`. Both locales keep the same dual-font stack so mixed user data always renders with the right font.
- Page title: `1.9rem`, weight 800, brand color. Page subtitle: `0.9rem`, muted. Card title: `1.1rem`, weight 700, brand, bottom border `1px solid var(--border)` and `padding-bottom: 12px`.
- Spacing scale: 4 / 8 / 12 / 16 / 24 / 32 / 48. Mobile breakpoints at `768px` and `600px`.
- Print/thermal receipts in Watheeq use `Almarai` only for the 80mm thermal POS host; keep PDF/print templates on their own fonts unless asked.

### 4. Layout

- **Top nav**: sticky, height `64px`, background `#66001F`, horizontal padding `32px`, brand name on the start side (`1.4rem`, weight 800, cream text), links in a row (`0.9rem`, weight 600, cream at 70% opacity), active link gets `rgba(254,252,239,.12)` background and full cream text. User name + logout button on the end side. Logout: `rgba(239,68,68,.15)` background, `#fca5a5` text, radius 8px.
- **Main container**: centered, `max-width: 900px–1100px`, padding `32px 24px 60px`.
- **Cards**: white, `--radius-xl` (18px), `--shadow`, padding `30px` (20px on mobile), `margin-bottom: 24px`.
- **Mobile (`<= 768px`)**: nav switches to a centered wrapping row layout (`flex-direction: row; flex-wrap: wrap; height: auto; padding: 10px 14px; gap: 8px 10px`): brand on its own full-width line, links wrap and center, user/lang row wraps and centers. Form grids collapse to one column, card/main padding reduces, page titles shrink to `1.5rem`, stats rows use 2–3 compact columns, search/filter rows wrap (search full width, select+date half width each, clear button full width), tables scroll horizontally instead of overflowing the page, and inputs use `font-size: 16px` on small screens to prevent iOS Safari zoom.

### 5. Components

- **Forms**: label `0.85rem` weight 600 muted; inputs/selects/textareas white, `2px solid var(--border)`, radius 10px, padding `10px 14px`, shared font stack (Plus Jakarta Sans + Cairo), color `--ink`. Focus: `border-color: #66001F; outline: none`. Readonly/disabled: `background: var(--bg); color: var(--light)`. Grid rows: two columns desktop, one column mobile, `gap: 18px`.
- **Primary button**: background `#66001F`, color `#FEFCEF`, radius 10px, padding `12px 26px`, weight 700, shared font stack. Focus outline brand. No hover.
- **Secondary/add button**: white background, brand text, `2px dashed var(--border-dark)`, radius 10px. No hover.
- **Tables**: wrapper allows horizontal scroll on mobile; header background cream `#FEFCEF`, brand text, `0.83rem` weight 700, `border-bottom: 2px solid var(--border)`; rows white with `1px solid var(--border)` dividers. Action links: transparent background, `0.85rem`, weight 600, muted color, radius 7px, no hover.
- **Badges**: pill (`border-radius: 20px`), `0.76rem` weight 700, padding `3px 12px`. Done: success bg/text. Pending: warning bg `#FDF1D8` with `#92400e`. Types: visit `#fef3c7/#92400e`, delivery `#d1fae5/#065f46`, receive `#dbeafe/#1e40af`, inspection `#ede9fe/#5b21b6`.
- **Alerts**: radius 10px, padding `12px 16px`, weight 600, `margin-bottom: 20px`. Success: bg `#E3F5EC`, border `1px solid #6ee7b7`, text `#047857`. Error: bg `#FDECEA`, border `1px solid #fecaca`, text `#b91c1c`.
- **Toggle switch**: track `var(--border)` when off, `var(--success)` when on, white 16px knob, `transition: transform .18s ease` only. No hover styles.
- **Spinner overlay**: fixed full-screen `rgba(254,252,239,.95)`, 56px circle, `5px solid var(--border)` with `border-top-color: #66001F`.
- **Autocomplete dropdowns**: white panel, `1.5px solid var(--border)`, radius 12px, `--shadow-lg`, items with bottom border, active item background cream. No hover rule (active/keyboard state only).

### 6. Architecture requirements

- Put all tokens and shared component CSS in **one shared file** (e.g. `resources/css/theme.css` or a Blade partial `partials/theme.blade.php`) and include it on every page. Do not duplicate colors inline per page.
- If converting an existing Tailwind project, also mirror the tokens in `@theme` in `app.css`.
- Never hardcode hex values in page-specific styles when a token exists; page-specific CSS should only cover layout unique to that page.
- Do not restyle print/PDF templates (invoice/voucher/receipt PDFs) — they keep their separate print styles unless explicitly asked.
- Preserve existing functionality, routes, validation, auth, and JavaScript behavior. Only visual styling changes.

### 7. Acceptance checklist (run before finishing)

- [ ] Search the templates/CSS for `:hover` — zero matches outside the allowed functional exceptions.
- [ ] Search for `linear-gradient`, `radial-gradient`, `background-clip: text` — zero matches.
- [ ] Search for emojis and icon classes/`<svg>` icons — zero decorative matches.
- [ ] Search for old brand colors / hardcoded blues — none remain; everything uses the tokens.
- [ ] Primary buttons/links/logo are `#66001F`; page background is `#FEFCEF`; cards white.
- [ ] Font stack is `'Plus Jakarta Sans', 'Cairo', ...` everywhere (Latin uses Plus Jakarta Sans, Arabic falls through to Cairo), weights 400–800 loaded.
- [ ] Every page loads without errors (smoke-test all main routes while logged in).
- [ ] Keyboard focus is visible on links, buttons, inputs.
- [ ] Mobile width (320–390px, AR and EN) has no page-level horizontal overflow; the nav wraps cleanly, tables scroll inside their card, and forms/auth cards fit the viewport.
- [ ] Bilingual sites: the language switcher is present on every page (including login/register), switching keeps the user on the same page, `lang`/`dir` match the active locale, English pages contain no untranslated Arabic UI labels, and PDF/print output stays Arabic.

### 8. Bilingual standard (Arabic + English)

Source implementation: Sanadat `app/Support/Ui.php`, `app/Support/helpers.php`, `lang/en/ui.php`, `app/Http/Controllers/LocaleController.php`, `app/Http/Middleware/SetLocaleMiddleware.php`, `resources/views/partials/locale-switcher.blade.php`. Copy this architecture for every future bilingual website. It is the same Arabic-source / English-catalogue pattern used by Watheeq.

**Model**
- **Arabic is the source language** written directly in Blade and controllers. Every user-facing Arabic phrase is wrapped with `t('النص العربي')`; `lang/en/ui.php` maps each Arabic phrase to English (`'النص العربي' => 'English text'`). Missing keys fall back to the Arabic source (never print raw keys).
- `App\Support\Ui::t($text, $replace = [])` returns the Arabic source when locale is `ar`, or the dictionary value when locale is `en`, then replaces `:placeholder` tokens (e.g. `t('سندات :name', ['name' => $user->name])`).
- Global helper `t()` is defined in `app/Support/helpers.php`, loaded via `composer.json` `autoload.files` (and required in `AppServiceProvider::register` as a safety net). `brand()` returns the localized site name (`Sanadat` / `سنداتي`).
- Supported locales: `ar` (default) and `en`. Locale is stored in the session under `locale`. Never use URL-prefix locales unless explicitly asked; keep plain routes.

**Request flow**
1. `GET /language/{locale}` → `LocaleController@switch` (route name `locale.switch`, `abort_unless` supported list). Saves `session('locale')`, sets `app()->setLocale($locale)`, then `redirect()->back(fallback: route('voucher.index'))` so the user stays on the same screen. Works for guests and logged-in users.
2. `SetLocaleMiddleware` is appended to the `web` group in `bootstrap/app.php`. It reads `session('locale', 'ar')`, validates it against `['ar','en']`, and calls `app()->setLocale()` before controllers/views render.
3. Every page sets the document language and direction dynamically:
   `<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">`
4. Language switcher partial `partials/locale-switcher.blade.php` is included in the shared nav (`partials/nav.blade.php`) and on auth cards (`auth/login`, `auth/register`) with `['light' => true]` in a fixed top corner (`.auth-lang`). It renders two plain text links — `العربية` and `English` — with the active locale marked by `.active` (cream tint on burgundy; `--plum` on `--milk-dark` for light variant). No hover effects, no flags, no globe icons.

**Translation rules**
- Wrap **all** UI text: headings, labels, placeholders, buttons, table headers, badges, status text, empty states, titles, `aria-label`, `title` attributes, `confirm()` messages, alert messages, flash/error/validation messages from controllers, and JS strings.
- In Blade use `{{ t('...') }}`; in attributes `placeholder="{{ t('...') }}"`; in `onsubmit`/`onclick` `confirm('{{ e(t('...')) }}')`; in JavaScript `@json(t('...'))` (or `@json(t('...')).replace(':name', value)` for placeholders) so quotes/Unicode are safe.
- In controllers wrap flash/error strings at creation time: `->with('success', t('...'))`; `back()->withErrors(['email' => t('...')])`.
- Voucher types are stored in the DB as keys (`visit`, `delivery`, `receive`, `inspection`); translate them to labels at display time (`match` + `t(...)` or controller `$voucherTypes`), never translate stored keys.
- Keep data values (customer names, descriptions, item names, emails, phone numbers) as entered; they are user data and are not translated.
- Keep placeholders like `example@domain.com`, `05XXXXXXXX`, `••••••••` and the `العربية` switcher label untranslated.
- **PDF/print templates stay Arabic** (`resources/views/voucher/pdf.blade.php` and the `$voucherTypes` labels inside `renderPdf()`): do not wrap them in `t()`.
- Add new phrases in both places at once: `t('النص العربي')` where used, and `'النص العربي' => 'English'` in `lang/en/ui.php`. Run a scan for Arabic characters outside `t('...')` (excluding `voucher/pdf.blade.php`, comments, and user data) before finishing.

**RTL / LTR layout**
- Use logical CSS properties instead of physical left/right: `text-align: start`, `margin-inline-start: auto`, `margin-block: 0 28px; margin-inline: 0 auto`, `inset-inline-end` / `inset-inline-start` (e.g. close buttons, checkbox corners, clear buttons, auth switcher). They flip automatically with `dir`.
- For directional transforms (e.g. toggle-switch knob) add an explicit override: `html[dir="ltr"] .switch.on::after { transform: translateX(16px); }`.
- Never hardcode `direction: ltr` on whole containers; only on inherently LTR fields like email/phone/numbers when needed. Phone/email inputs can keep `direction:ltr;text-align:right` (or `start` in LTR).

**Acceptance checks**
- [ ] `GET /language/en` redirects back to the previous page; session persists across all routes; `GET /language/xx` returns 404.
- [ ] Every page returns 200 in both locales with matching `lang`/`dir` (`ar/rtl`, `en/ltr`).
- [ ] English pages show English captions everywhere (nav, forms, tables, badges, confirms, alerts, flash messages); only the switcher label `العربية` and user data remain Arabic.
- [ ] Arabic pages are byte-for-byte equivalent in meaning to before (same RTL layout, same text).
- [ ] Login and register pages show the switcher for guests and translation works before login.
- [ ] Voucher PDF generation still outputs Arabic and succeeds in either locale.
- [ ] Services/caches cleared after adding the route or middleware (`php artisan route:clear`, `view:clear`, `config:clear`).

---

## Complete CSS file (copy this into the project as master-theme.css)

```css
/* ==========================================================================
   MASTER THEME — "Burgundy & Cream"
   Fonts: Plus Jakarta Sans (English / Latin) + Cairo (Arabic)

   HOW TO USE THIS FILE (instructions for the AI agent):
   1. Copy this file into the project (for example public/css/master-theme.css
      or resources/css/master-theme.css).
   2. Include it in <head> of EVERY page, AFTER any reset/framework CSS:
        <link rel="stylesheet" href="/css/master-theme.css">
      This file already imports the Google Fonts (Plus Jakarta Sans + Cairo,
      weights 400-800). For private/offline networks, self-host the .woff2
      files with @font-face instead of the @import line.
   3. Arabic sites: <html lang="ar" dir="rtl">. English sites: lang="en" dir="ltr".
   4. Use the CSS variables from :root for every page-specific style. Never
      hardcode a different brand color or a different font family.
   5. NON-NEGOTIABLE RULES:
      - NO emojis anywhere (UI text, headings, buttons, alerts, placeholders).
      - NO decorative icons (no icon fonts, no decorative SVG, no emoji icons).
        Text labels only. Plain characters (←, ×, ✓) only for standard controls.
      - NO gradient text and NO gradient backgrounds.
      - NO hover effects or hover highlights. Remove any :hover rules from
        framework CSS or existing pages that change color/background/border/
        shadow/transform. Keep focus states for keyboard accessibility.
      - Flat, plain, professional styling only.
   6. Apply the font stack and colors to all existing elements, forms, tables,
      buttons and modals. Preserve all functionality and JavaScript behavior.
   7. Do NOT restyle PDF/print/receipt templates; keep their separate styles.
   8. File names for utility/component classes are only helpers — if the site
      already has its own class names, map them to these same values/tokens.

   Reference implementation: Sanadat resources/views/partials/theme.blade.php
   Detailed spec: THEME.md (same folder as Sanadat project root)
   ========================================================================== */

@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&display=swap');

:root {
    /* ── Brand — Burgundy ── */
    --brand-900: #3D0012;
    --brand-800: #52001A;
    --brand-700: #66001F;   /* primary */
    --brand-600: #7F0A2B;
    --brand-500: #9A1B3D;
    --brand-100: #F5D9E0;
    --brand-50:  #FBEFF2;

    /* Legacy aliases (kept so older markup keeps working) */
    --plum: var(--brand-700);
    --plum-light: var(--brand-600);
    --plum-lighter: var(--brand-500);
    --plum-hover: var(--brand-800);
    --plum-bg: var(--brand-900);

    /* ── Neutral — Cream ── */
    --bg:           #FEFCEF;   /* page background */
    --surface:      #FFFFFF;   /* cards, inputs, tables */
    --surface-2:    #F8F3E2;   /* subtle fills: readonly, alt rows */
    --milk:         #FEFCEF;
    --milk-dark:    #F8F3E2;
    --milk-darker:  #E9E0CE;

    --ink:          #2B1B21;   /* body text */
    --text:         #2B1B21;
    --muted:        #6E5A60;   /* secondary text */
    --text-muted:   #6E5A60;
    --light:        #7D6B71;   /* hints, timestamps */
    --text-light:   #7D6B71;

    --border:       #E9E0CE;
    --border-dark:  #D8CBB4;

    /* ── Semantic (kept separate from brand) ── */
    --success:      #1B7F5B;
    --success-bg:   #E3F5EC;
    --warning:      #B26A00;
    --warning-bg:   #FDF1D8;
    --danger:       #C0392B;
    --danger-bg:    #FDECEA;
    --info:         #2F5D8A;
    --info-bg:      #E7F0F8;

    /* ── Shape ── */
    --radius:       10px;
    --radius-lg:    14px;
    --radius-xl:    18px;
    --shadow:       0 2px 16px rgba(61, 0, 18, 0.08);
    --shadow-lg:    0 4px 24px rgba(61, 0, 18, 0.12);

    /* ── Fonts ── */
    --font-main: 'Plus Jakarta Sans', 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

/* ── BASE / RESET ── */
*, *::before, *::after { box-sizing: border-box; }

html {
    -webkit-text-size-adjust: 100%;
    letter-spacing: normal;
    word-spacing: normal;
}

body,
h1, h2, h3, h4, h5, h6,
p, span, a, label, div, li,
button, input, select, textarea, optgroup, option,
table, th, td, tr, thead, tbody, aside, header, nav, main, footer {
    font-family: var(--font-main) !important;
    letter-spacing: normal !important;
    word-spacing: normal !important;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--ink);
    font-size: 16px;
    line-height: 1.6;
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
}

h1, h2, h3, h4, h5, h6 {
    margin: 0 0 0.5em;
    color: var(--brand-700);
    font-weight: 700;
    line-height: 1.3;
}

p { margin: 0 0 1em; }

a { color: var(--brand-700); text-decoration: none; }

img { max-width: 100%; display: block; }

button, input, select, textarea { font: inherit; color: inherit; }

:focus-visible {
    outline: 2px solid var(--brand-700);
    outline-offset: 2px;
}

/* ── NAVIGATION ── */
.site-nav {
    background: var(--brand-700);
    padding: 0 32px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    box-shadow: var(--shadow);
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-brand {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--bg);
    white-space: nowrap;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.nav-links a {
    color: rgba(254, 252, 239, 0.7);
    font-weight: 600;
    font-size: 0.9rem;
    padding: 6px 14px;
    border-radius: 8px;
    white-space: nowrap;
}

.nav-links a.active {
    color: var(--bg) !important;
    background: rgba(254, 252, 239, 0.12) !important;
}

.nav-user {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-user span {
    color: rgba(254, 252, 239, 0.8);
    font-weight: 600;
    font-size: 0.9rem;
}

.btn-logout {
    background: rgba(239, 68, 68, 0.15);
    color: #fca5a5;
    border: none;
    border-radius: 8px;
    padding: 6px 14px;
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    white-space: nowrap;
}

/* ── LANGUAGE SWITCHER (Arabic / English) ── */
.lang-switch {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.lang-switch a {
    color: rgba(254, 252, 239, 0.7);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.82rem;
    padding: 4px 10px;
    border-radius: 7px;
    white-space: nowrap;
}

.lang-switch a.active {
    color: var(--bg);
    background: rgba(255, 255, 255, 0.12);
}

.lang-switch a:focus-visible {
    outline: 2px solid var(--bg);
    outline-offset: 2px;
}

.lang-switch-light a {
    color: var(--muted);
}

.lang-switch-light a.active {
    color: var(--brand-700);
    background: var(--surface-2);
}

.lang-switch-light a:focus-visible {
    outline: 2px solid var(--brand-700);
    outline-offset: 2px;
}

/* Auth pages: switcher fixed in the top end corner */
.auth-lang {
    position: fixed;
    top: 18px;
    inset-inline-end: 20px;
    z-index: 10;
}

/* LTR override for toggle-switch knob (RTL slides negative) */
html[dir="ltr"] .switch.on::after {
    transform: translateX(16px);
}

/* ── LAYOUT ── */
.main {
    max-width: 1100px;
    margin: 0 auto;
    padding: 32px 24px 60px;
}

.page-title {
    font-size: 1.9rem;
    font-weight: 800;
    color: var(--brand-700);
    margin: 0 0 6px;
}

.page-subtitle {
    color: var(--muted);
    font-size: 0.9rem;
    margin: 0 0 24px;
}

.card {
    background: var(--surface);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow);
    padding: 30px;
    margin-bottom: 24px;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--brand-700);
    margin: 0 0 22px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--brand-700);
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

/* ── FORMS ── */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

.form-row.three  { grid-template-columns: 1fr 1fr 1fr; }
.form-row.full   { grid-template-columns: 1fr; }

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 18px;
}

.form-row .form-group { margin-bottom: 0; }

.form-group label,
label {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--muted);
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"],
input[type="number"],
input[type="date"],
input[type="search"],
input[type="url"],
select,
textarea,
.form-control,
.form-select {
    width: 100%;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--radius);
    color: var(--ink);
    font-size: 0.95rem;
    padding: 10px 14px;
    outline: none;
    transition: border-color 0.2s;
}

input:focus,
select:focus,
textarea:focus,
.form-control:focus,
.form-select:focus {
    border-color: var(--brand-700);
    outline: none;
    box-shadow: none;
}

input[readonly],
input:disabled,
select:disabled,
textarea:disabled {
    background: var(--bg);
    color: var(--light);
}

textarea {
    resize: vertical;
    min-height: 80px;
}

input[type="checkbox"],
input[type="radio"] {
    accent-color: var(--brand-700);
}

/* ── BUTTONS ── */
.btn,
button,
input[type="submit"],
input[type="button"] {
    font-family: var(--font-main);
    font-weight: 700;
    font-size: 0.95rem;
    border: none;
    border-radius: var(--radius);
    padding: 10px 22px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    line-height: 1.4;
}

.btn-primary,
.btn-submit {
    background: var(--brand-700);
    color: var(--bg);
    padding: 12px 26px;
}

.btn-submit {
    width: 100%;
    font-size: 1.05rem;
    padding: 15px;
}

.btn-secondary {
    background: var(--surface);
    color: var(--brand-700);
    border: 2px solid var(--border-dark);
}

.btn-add {
    background: var(--surface);
    color: var(--brand-700);
    border: 2px dashed var(--border-dark);
    margin-top: 12px;
}

.btn-danger {
    background: var(--danger-bg);
    color: var(--danger);
}

.btn-success {
    background: var(--success-bg);
    color: var(--success);
}

/* ── TABLES ── */
.table-card {
    background: var(--surface);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 24px;
}

.table-card table,
table.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}

.table-card thead th,
table.data-table thead th {
    background: var(--bg);
    color: var(--brand-700);
    font-size: 0.83rem;
    font-weight: 700;
    padding: 12px 16px;
    text-align: start;
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}

.table-card tbody td,
table.data-table tbody td {
    padding: 13px 16px;
    border-bottom: 1px solid var(--border);
    color: var(--ink);
    vertical-align: top;
}

.table-card tbody tr:last-child td,
table.data-table tbody tr:last-child td {
    border-bottom: none;
}

.table-card tbody tr.done { background: var(--success-bg); }

.actions {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}

.action-link,
.action-btn {
    background: none;
    border: none;
    padding: 6px 9px;
    border-radius: 7px;
    font-weight: 600;
    font-size: 0.85rem;
    color: var(--muted);
    text-decoration: none;
    cursor: pointer;
}

.action-danger { color: var(--light); }

/* Tabular numbers for money / counters / codes */
.tabular,
.font-mono,
td.font-mono,
span.font-mono {
    font-family: var(--font-main) !important;
    font-variant-numeric: tabular-nums;
    font-feature-settings: "tnum" 1;
}

/* ── BADGES ── */
.badge {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.76rem;
    font-weight: 700;
    white-space: nowrap;
}

.badge-done,
.badge-success { background: var(--success-bg); color: var(--success); }
.badge-pending,
.badge-warning { background: var(--warning-bg); color: #92400e; }
.badge-overdue,
.badge-danger  { background: var(--danger-bg);  color: var(--danger); }
.badge-info    { background: var(--info-bg);    color: var(--info); }

/* Optional Sanadat voucher-type tints */
.badge-visit      { background: #fef3c7; color: #92400e; }
.badge-delivery   { background: #d1fae5; color: #065f46; }
.badge-receive    { background: #dbeafe; color: #1e40af; }
.badge-inspection { background: #ede9fe; color: #5b21b6; }

/* ── ALERTS ── */
.alert-success,
.alert-error,
.alert-warning,
.alert-info {
    border-radius: var(--radius);
    padding: 12px 16px;
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.alert-success { background: var(--success-bg); border: 1px solid #6ee7b7; color: #047857; }
.alert-error   { background: var(--danger-bg);  border: 1px solid #fecaca; color: #b91c1c; }
.alert-warning { background: var(--warning-bg); border: 1px solid #f6d58e; color: #92400e; }
.alert-info    { background: var(--info-bg);    border: 1px solid #bfd7ec; color: var(--info); }

/* ── EMPTY STATE ── */
.empty-state {
    text-align: center;
    padding: 48px 24px;
    color: var(--light);
}

/* ── TOGGLE SWITCH ── */
.switch {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 22px;
    padding: 0;
    background: var(--border);
    border: none;
    border-radius: 999px;
    cursor: pointer;
    transition: background 0.18s ease;
}

.switch::after {
    content: "";
    position: absolute;
    top: 3px;
    right: 3px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
    transition: transform 0.18s ease;
}

.switch.on { background: var(--success); }
.switch.on::after { transform: translateX(-16px); }
.switch:focus-visible { outline: 2px solid var(--brand-700); outline-offset: 2px; }

/* ── SPINNER / LOADING OVERLAY ── */
.spinner-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(254, 252, 239, 0.95);
    z-index: 999;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 16px;
}

.spinner-overlay.active { display: flex; }

.spinner {
    width: 56px;
    height: 56px;
    border: 5px solid var(--border);
    border-top-color: var(--brand-700);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin { to { transform: rotate(360deg); } }

.spinner-text { color: var(--ink); font-size: 1rem; }

/* ── AUTOCOMPLETE DROPDOWN ── */
.autocomplete {
    position: relative;
}

.autocomplete-panel {
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    left: 0;
    z-index: 60;
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: 12px;
    box-shadow: var(--shadow-lg);
    max-height: 264px;
    overflow-y: auto;
    display: none;
}

.autocomplete-panel.open { display: block; }

.autocomplete-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    text-align: start;
    background: var(--surface);
    border: none;
    border-bottom: 1px solid var(--border);
    padding: 11px 14px;
    font-weight: 600;
    font-size: 0.92rem;
    color: var(--ink);
    cursor: pointer;
}

.autocomplete-item:last-child { border-bottom: none; }
.autocomplete-item.active     { background: var(--bg); }

.autocomplete-empty {
    padding: 14px;
    text-align: center;
    font-size: 0.85rem;
    color: var(--light);
}

/* ── UTILITIES ── */
.text-brand   { color: var(--brand-700); }
.text-muted   { color: var(--muted); }
.text-light   { color: var(--light); }
.text-danger  { color: var(--danger); }
.text-success { color: var(--success); }
.bg-brand     { background: var(--brand-700); color: var(--bg); }
.bg-cream     { background: var(--bg); }
.bg-surface   { background: var(--surface); }
.w-100        { width: 100%; }

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .site-nav {
        flex-direction: row;
        flex-wrap: wrap;
        height: auto;
        padding: 10px 14px;
        gap: 8px 10px;
        justify-content: center;
    }

    .nav-brand {
        flex: 1 1 100%;
        text-align: center;
        font-size: 1.15rem;
    }

    .nav-links {
        flex: 1 1 100%;
        flex-wrap: wrap;
        justify-content: center;
        gap: 4px 6px;
    }

    .nav-links a {
        font-size: 0.82rem;
        padding: 5px 10px;
    }

    .nav-user {
        flex: 1 1 100%;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px 10px;
    }

    .nav-user > span { font-size: 0.82rem; }
    .btn-logout { padding: 5px 12px; font-size: 0.82rem; }
    .lang-switch a { padding: 3px 8px; font-size: 0.78rem; }

    .main {
        padding: 18px 14px 36px;
    }

    .card {
        padding: 18px 14px;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .form-row,
    .form-row.three {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .stats-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-card { padding: 12px 10px; }
    .stat-num { font-size: 1.45rem; }
    .stat-label { font-size: 0.74rem; }

    .search-bar {
        max-width: 100%;
        padding: 12px;
        margin-bottom: 20px;
    }

    .search-row {
        flex-wrap: wrap;
        align-items: stretch;
        gap: 8px;
    }

    .search-row .cust-wrap { flex: 1 1 100%; min-width: 0; }
    .search-row .filter-label { display: none; }
    .search-row .search-select,
    .search-row .search-date { flex: 1 1 calc(50% - 4px); min-width: 0; width: 100%; }
    .search-row .btn-clear { flex: 1 1 100%; }

    .type-label { padding: 12px 10px; font-size: 0.88rem; }
    .images-grid { grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; }

    /* Prevent iOS Safari from zooming when an input receives focus */
    input, select, textarea { font-size: 16px !important; }
}

@media (max-width: 600px) {
    .type-selector .type-label { min-width: 0; flex: 1 1 45%; }
    .btn { padding: 11px 18px; font-size: 0.95rem; }
    .btn-submit { font-size: 1rem; padding: 14px; }
}

@media (max-width: 480px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}

```
