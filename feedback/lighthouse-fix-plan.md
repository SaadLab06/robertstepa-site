# Lighthouse Fix Plan — Robert Stepa Theme

Implementation-ready spec reconciling the synthesized plan with adversarial verdicts. Every fix below has been corrected per its verdict. Apply in the order given. Two-copy rules (Robert/ source + wp-theme/ asset) are flagged explicitly; `check-build-drift.mjs` flags single-copy edits.

**Golden rules**
- Never hand-edit generated PHP (`front-page.php`, `page-*.php`, `footer.php`, `header.php`). Edit the `Robert/*.html` source or `build-theme.mjs`, then rebuild.
- `functions.php`, `inc/seo.php`, `README.md` are hand-maintained — edit directly.
- CSS lives in **two** byte-identical copies: `E:/saad/robert/Robert/styles.css` AND `E:/saad/robert/wp-theme/robert-stepa/assets/css/styles.css`. Every CSS edit goes into both.
- `image-slot.js` lives in two byte-identical copies: `E:/saad/robert/Robert/image-slot.js` AND `E:/saad/robert/wp-theme/robert-stepa/assets/js/image-slot.js`.
- After HTML/build/image edits, rebuild via `build-theme.mjs` and re-zip via `release.ps1` (versioned, never overwrite).

---

## 1. Summary table

| ID | Dimension | Priority | Verdict applied | Expected Lighthouse impact |
|---|---|---|---|---|
| perf-fonts-async-swap | Performance | P1 | safe | Removes ~2,370ms render-block (fonts off critical path); FCP/LCP on Slow-4G |
| perf-main-css-unchain | Performance | P1 | needs_change → prerequisite only | ~0ms alone; required pairing for the font async swap |
| perf-dequeue-wp-defaults | Performance | P1 | safe | Removes unused block/global/classic/emoji CSS + emoji JS |
| perf-image-slot-conditional-defer | Performance | P1 | needs_change → gate front-page only | Drops 30.3KB JS on 7 of 8 pages; defers both footer scripts |
| bp-security-headers-theme | Best Practices | P2 | safe | XFO / nosniff / Referrer-Policy / COOP |
| a11y-footer-h4-skip | Accessibility | P3 (opt) | needs_change → edit HTML sources | heading-order |
| a11y-heading-about-h2 | Accessibility | P1 | safe | heading-order (home) |
| perf-img-lcp-eager | Performance | P1 | safe | LCP on 5 service pages |
| console-image-slot-sidecar-404 | Best Practices | P1 | safe | Removes 1 console 404 per page |
| a11y-contrast-faint-token | Accessibility | P1 | safe | color-contrast (sitewide small text) |
| a11y-contrast-audiolang-pl-badge | Accessibility | P1 | safe | color-contrast |
| a11y-contrast-interactive-borders | Accessibility | P2 | needs_change → add .btn-outline, fix numbers | color-contrast (1.4.11 UI) |
| a11y-tap-rotator-dots | Accessibility | P1 | safe | target-size |
| a11y-tap-lang-switch | Accessibility | P2 | needs_change → padding only | target-size |
| a11y-contrast-red-text-on-cream | Accessibility | P3 (opt) | as-is | color-contrast (precautionary) |
| perf-img-resize-recompress | Performance | P1 | needs_change → 5 WebPs only | image-delivery (~48KiB+) |
| perf-img-jpeg-to-webp | Performance | P2 | needs_change → correct source dir | modern-image-formats |
| perf-img-slot-belowfold-decoding | Performance | P3 (opt) | as-is | offscreen-images |
| bp-security-headers-server-htaccess | Best Practices | P3 (server) | needs_change → tighten script-src | has-hsts / csp-xss |
| perf-fonts-selfhost-alt | Performance | P3 (alt) | needs_change → full face set | render-blocking (alternative) |

Stale/no-action verification records (Section 5): `title-tag-stale`, `console-assets-present-stale`, `a11y-cls-aspect-ok-stale`, `a11y-contrast-passing-stale`.

---

## 2. Per-file implementation

### 2.1 `E:/saad/robert/wp-theme/robert-stepa/functions.php`

All five PHP fixes are one hand-edit pass. Keep each as a **distinct named function**; do not merge into one giant callback. Apply in this sub-order.

#### (a) perf-fonts-async-swap + perf-main-css-unchain — coupled, do together

**Step 1 — unchain (perf-main-css-unchain).** On L73, change the `robert-stepa-main` dependency:

```php
// before
array('robert-stepa-fonts')
// after
array()
```

> Verdict note: this is a **safe, harmless PREREQUISITE, not a standalone perf win**. In the current code both the font CSS and `styles.css` are plain blocking `<link>`s that already load in parallel (WP deps affect print order, not network parallelism). On its own this edit yields ~0ms. Its only value is keeping `styles.css` out of the async lane once the font tag goes async below. Ship it **only** together with Step 2. Keep `styles.css` a normal blocking `<link>`: do NOT async-swap it, do NOT preload it, do NOT inline critical CSS.

**Step 2 — async-swap the font tag (perf-fonts-async-swap).** Add a named filter on `style_loader_tag` (priority 10, 2 args). For handle `robert-stepa-fonts`, rewrite `media='all'` to `media='print' onload="this.media='all'"` and append a `<noscript>` fallback:

```php
add_filter( 'style_loader_tag', 'robert_stepa_async_font_css', 10, 2 );
function robert_stepa_async_font_css( $tag, $handle ) {
	if ( 'robert-stepa-fonts' !== $handle ) {
		return $tag;
	}
	$async = str_replace(
		" media='all'",
		" media='print' onload=\"this.media='all'\"",
		$tag
	);
	return $async . '<noscript>' . $tag . '</noscript>';
}
```

- WordPress core emits the link with **single-quoted** `media='all'`, so the `str_replace` target matches.
- The font URL (L64) already contains `&display=swap`, so text paints in fallback then swaps (FOUT, expected; no FOIT).
- Preconnect hints (L41-53) stay untouched.
- **breaks_if:** confirm the rendered `<link>` still contains `media='all'` (single quotes) before the swap; confirm no caching/minify plugin on the live site re-rewrites font tags.

#### (b) perf-dequeue-wp-defaults — independent region

Add a callback on `wp_enqueue_scripts` priority 100 (runs after `robert_stepa_assets` at default 10), plus emoji removals. Front end is 100% hardcoded markup, zero Gutenberg blocks (grep found no `wp-block-*`/`has-`/`is-layout-*`), no comments form, jQuery not enqueued.

```php
add_action( 'wp_enqueue_scripts', 'robert_stepa_dequeue_defaults', 100 );
function robert_stepa_dequeue_defaults() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}

// Emoji removals
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );
```

- **breaks_if:** a plugin later emits block markup relying on `wp-block-library`; the `global-styles` handle name must match the running WP version (stable on WP 5.9+). Note: savings skew CSS/render-blocking, not 21KiB of JS (jQuery isn't loaded here).

#### (c) perf-image-slot-conditional-defer — CORRECTED gate

> Verdict: the enqueue gate was over-broad. The literal `<image-slot>` element appears ONLY on the home page (2 hits in `front-page.php` / `Accueil.html`) and ZERO times in all five `page-*.php` service templates and service source HTML. The legal-page "hits" were `<script src="image-slot.js">` tags, not the element. Gate to **`is_front_page()` only**.

**Conditional enqueue (corrected).** Wrap the image-slot enqueue (L90-96):

```php
if ( is_front_page() ) {
	wp_enqueue_script( 'robert-stepa-image-slot', /* ...existing args, in footer (true)... */ );
}
```

**Defer filter (keep as-is, separate named function from the font filter).** New `script_loader_tag` filter (priority 10, 2 args) appending `defer` to both footer scripts:

```php
add_filter( 'script_loader_tag', 'robert_stepa_defer_scripts', 10, 2 );
function robert_stepa_defer_scripts( $tag, $handle ) {
	if ( in_array( $handle, array( 'robert-stepa-app', 'robert-stepa-image-slot' ), true ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
```

- Defer is safe: `image-slot.js` self-registers via `customElements.define('image-slot', ...)` (L641) and renders its `src` in `connectedCallback` → `_render()`.
- **breaks_if / risk (corrected):** none for non-front pages — none use the component. Only the front page needs the script.

#### (d) bp-security-headers-theme — independent

Add a `send_headers` callback, front-end only (early return on `is_admin()`):

```php
add_action( 'send_headers', 'robert_stepa_security_headers' );
function robert_stepa_security_headers() {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Cross-Origin-Opener-Policy: same-origin' );
}
```

- Do NOT ship enforced CSP or Trusted-Types in-theme; do NOT set HSTS from PHP (see Section 3).
- All external links are plain `target="_blank" rel="noopener"` anchors (not script-opened popups), so COOP `same-origin` does not break them. No `<iframe>` anywhere, so XFO `SAMEORIGIN` is safe.
- **breaks_if:** confirm the site is not iframed by a partner before XFO; no cross-origin popup auth before COOP.

---

### 2.2 `E:/saad/robert/wp-theme/build-theme.mjs`

**No edit required for any active fix.**

- `perf-img-lcp-eager`, `a11y-heading-about-h2`, `a11y-footer-h4-skip`, `perf-img-jpeg-to-webp`: `build-theme.mjs` reads `Robert/*.html`, runs `extractMain` + `rewriteLinks/rewriteAssets/rewriteBareAnchors` (path-prefix rewrites only, extension-agnostic, never strips `loading`/`fetchpriority`/`decoding`). Editing the HTML source and rebuilding flows through automatically.
- **a11y-footer-h4-skip correction:** the footer markup is NOT in the `footerPhp` template literal (it only contains `${footerBlock}`, sliced verbatim from `Robert/Accueil.html`). Do NOT edit `build-theme.mjs` for the footer heading change — edit the HTML source (Section 2.4) instead.

---

### 2.3 Both `styles.css` copies (Robert + wp-theme) — apply identically to BOTH

`E:/saad/robert/Robert/styles.css` AND `E:/saad/robert/wp-theme/robert-stepa/assets/css/styles.css`. Verified byte-identical on all selectors below. Apply in this order.

#### a11y-contrast-faint-token (L14, token-level, do first)

```css
/* :root */
--faint: #8B93A5;   /* before — 3.08:1 white / 2.88:1 cream = FAIL */
--faint: #677087;   /* after  — 4.95:1 white / 4.62:1 cream = PASS AA-normal */
```

`--faint` is text-only (never a background); darkening only raises contrast. **breaks_if:** `.lang-switch button.active` uses `background:var(--navy);color:#fff` and does NOT reference `--faint` — confirmed.

#### a11y-contrast-audiolang-pl-badge (~L284, scoped override — NOT the token)

```css
.audio-lang.pl {
	background: var(--red-soft);
	color: #B91C32;   /* was var(--red); #DC143C on #FCE9ED = 4.28:1 FAIL → #B91C32 = 5.50:1 PASS */
}
```

Leave `.audio-lang.fr` (navy on navy-soft, 11.71:1) unchanged. Do NOT touch the global `--red` token or the `.pl` play-button/waveform (white fg, decorative). **breaks_if:** badge text color only.

#### a11y-contrast-interactive-borders — CORRECTED (add `.btn-outline`; fix after-numbers)

> Verdict: the after-contrast numbers were wrong (correct = **3.99:1 white / 3.72:1 cream**, both PASS the 3:1 UI threshold) and `.btn-outline` was missed — its rest state sits at 1.30:1 = FAIL (only `:hover` switches to navy).

Replace `var(--line)` border with `#82806F` on interactive controls only, in BOTH stylesheets:

- `.contact-form input/select/textarea` (~L483-491)
- `.lang-switch` (~L147) — coordinate with the tap fix below in one pass
- `.nav-toggle` (~L172)
- **`.btn-outline` default border (L625):** `border-color: var(--line)` → `border-color: #82806F`. Leave the L626 `:hover` navy state as-is.

Keep decorative/surface borders on `--line`: `.service-card`, `.audio-card`, `.target-card`, `.testi-card`, `.social-card`, `.phase-card`, `.drop-menu`. Do NOT change the global `--line` token. Focus state (navy border + ring) is unaffected. **breaks_if:** do not darken the global `--line` token; scope to the four interactive selectors only.

#### a11y-tap-rotator-dots (~L767-769)

Keep the visual dot; add an invisible hit area:

```css
.rotator-dots button { position: relative; /* keep width:9px; height:9px; padding:0; */ }
.rotator-dots button::before { content: ''; position: absolute; inset: -8px; }
```

9 + 8 + 8 = 25px tap target. Keep `.rotator-dots gap:9px`. No `overflow:hidden` on `.rotator-dots`/`.about-rotator`/`.rotator-viewport`, so `::before` is not clipped. The pseudo-element is part of the button's hit region and does not divert pointer events. **breaks_if:** would only break if `.rotator-dots` had `overflow:hidden` — it does not.

#### a11y-tap-lang-switch — CORRECTED (padding only; drop min-block-size)

> Verdict: under global `box-sizing:border-box` + inherited `line-height:1.6`, the proposed `min-block-size:24px` is a no-op (content already exceeds it). Padding alone clears the threshold. Drop the dead property.

```css
.lang-switch button {
	/* font-size: 13px; (unchanged) */
	padding: 7px 12px;   /* was 4px 11px → raises rendered height ~29px → ~35px, clears 24px */
}
```

`display:inline-flex; align-items:center` are optional (parent `.lang-switch` already has them) — keep for robustness if desired, but **do NOT add `min-block-size:24px`**. Parent `.lang-switch padding:3px` (L149) and header-inner `min-height:68px` (L88) unchanged; the taller pill fits the row (nav-toggle is 44px). **Apply the border edit (above) and this padding edit to the same `.lang-switch` rules in one coordinated pass** so neither clobbers the other.

#### a11y-contrast-red-text-on-cream — OPTIONAL (P3, as-is)

Where `--red #DC143C` is used as small **text** on cream (currently 4.66:1, passes but thin), prefer `#B91C32` (5.99:1 on cream). No change where `--red` is a button/icon **fill** on white or a decorative border (`.icon-red`, `.audio-play`, rotator active dot — white fg, already pass). **Skip entirely if no red text actually renders on cream** in the built pages. **breaks_if:** do not touch `--red` where it is a background fill.

#### a11y-footer-h4-skip CSS half — OPTIONAL (P3), paired with HTML change in 2.4

Rename selector `.footer-col h4` → `.footer-col h3` at ~L536 (rule block L536-543: color/font-size/text-transform/letter-spacing/margin-bottom/font-weight stays identical) in BOTH stylesheets. Visual unchanged because the only rule targeting these headings is renamed in lockstep. **breaks_if:** CSS selector not renamed alongside the HTML tag change → footer heading styling drops.

---

### 2.4 `Robert/*.html` source files (edit source, then rebuild)

#### a11y-heading-about-h2 — `Robert/Accueil.html` L151 (home only)

```html
<!-- before -->  <h3 class="about-title">…</h3>
<!-- after  -->  <h2 class="about-title">…</h2>
```

Leave the four rotator-slide `<h3>` (L162/166/170) as `h3` — they now nest under the new `h2`. No CSS compensation: `.about-title` is class-scoped (clamp 26-34px /700) and as an `h2` also matches `.section h2` (byte-identical clamp/weight). `#a-propos` is `section.tinted` (not `.section-navy`), so no `color:#fff` applies. Rebuild regenerates `front-page.php`. **breaks_if:** a bare `h2{}` or `section.tinted h3{}` rule were added — none exists today.

#### perf-img-lcp-eager — 5 service pages, hero `<img class="svc-hero-img">` at L83

Files: `salons-professionnels.html`, `visites-usines.html`, `recherche-partenaires.html`, `transport-logistique.html`, `transactions-franco-polonaises.html`.

```html
<!-- before -->
<img class="svc-hero-img" src="images/…webp" alt="…" loading="lazy" width="1000" height="800">
<!-- after -->
<img class="svc-hero-img" src="images/…webp" alt="…" fetchpriority="high" decoding="async" width="1000" height="800">
```

Remove `loading="lazy"`, add `fetchpriority="high" decoding="async"`, **keep width/height (CLS)**. It is the only raster `<img>` on each page (header/icons are inline SVG) and the first content block in `<main>` — the legitimate LCP element. The home page has NO hero image (LCP = H1 text, fixed by the font async swap) — no `fetchpriority` there. Rebuild regenerates `page-*.php`. **breaks_if:** verify `build-theme.mjs` regenerates `page-*.php` (it passes these attributes through unchanged).

#### perf-img-jpeg-to-webp markup half — CORRECTED source dir

> Verdict: the JPEGs are referenced via `src="../images/…"`, which resolves to `E:/saad/robert/images/` (confirmed), NOT `Robert/images/`. Also `Accueil-print.html` was missed.

Update `.jpeg` → `.webp` in the `<image-slot src>` attributes:

- `Robert/Accueil.html` L182 `image2.jpeg` → `image2.webp`; L401 `video-image.jpeg` → `video-image.webp`
- `Robert/Accueil-print.html` L184 `image2.jpeg` → `image2.webp`; L341 `video-image.jpeg` → `video-image.webp`

Do NOT edit `build-theme.mjs` (its `rewriteAssets` regex is extension-agnostic; the `.webp` src flows through to the generated `front-page.php`). `image-slot.js` needs no change — `src` is author-controlled passthrough rendered via `<img>` for any format. See Section 2.6 for the binary conversion. **breaks_if:** keep original `.jpeg` files until the next build is verified; do NOT convert `og-image.jpg`.

#### a11y-footer-h4-skip HTML half — OPTIONAL (P3), CORRECTED locations

> Verdict: the `<h4>` tags live in the HTML sources, not the build literal. Only `Accueil.html` feeds the WP build, but the 7 sibling standalone pages + `Accueil-print.html` each carry an independent copy and would diverge (still flag heading-order) if not updated.

Change the two footer headings `<h4>Services</h4>` (L477) and `<h4>Contact</h4>` (L487) to `<h3>` in:

- `Robert/Accueil.html` (feeds `footer.php` via the build — rebuild regenerates it; do NOT hand-edit `footer.php` or `build-theme.mjs`)
- For consistency: `visites-usines.html`, `mentions-legales.html`, `politique-confidentialite.html`, `transactions-franco-polonaises.html`, `recherche-partenaires.html`, `transport-logistique.html`, `salons-professionnels.html`, `Accueil-print.html`

Pair with the CSS selector rename in Section 2.3. **breaks_if:** editing only `build-theme.mjs` has zero effect; CSS selector not renamed → styling drops.

---

### 2.5 Both `image-slot.js` copies (Robert + wp-theme) — apply identically to BOTH

`E:/saad/robert/Robert/image-slot.js` AND `E:/saad/robert/wp-theme/robert-stepa/assets/js/image-slot.js` (byte-identical — keep them so).

#### console-image-slot-sidecar-404 (P1)

Gate the sidecar fetch behind `window.omelette`. At the top of `load()` (~L76), early-return when `window.omelette.writeFile` is absent so no `.image-slots.state.json` request is issued. Critical: assign `loadP` to a resolved promise and set `loaded=true` **before** notifying subscribers, so the `if (loadP) return loadP` guard and the `load().then(save)` chain still behave:

```js
load() {
	if (this.loadP) return this.loadP;
	if (!(window.omelette && window.omelette.writeFile)) {
		this.loaded = true;
		this.loadP = Promise.resolve();
		this._notify();              // notify subs as the normal path would
		return this.loadP;
	}
	// …existing fetch(STATE_FILE) logic…
}
```

Keep the edit-gating at L596 (`const editable = !!(window.omelette && window.omelette.writeFile)`) untouched — rendering still works, only persistence is gated. Author `src` images still render. **breaks_if:** in the omelette authoring env `writeFile` exists so the fetch still runs (intended). Confirm front-page and service pages still show fallback `src` images.

#### perf-img-slot-belowfold-decoding — OPTIONAL (P3)

In `_render()` (~L621) where `this._img.src = url` is set, also:

```js
this._img.decoding = 'async';
this._img.loading = 'lazy';
```

All instances are below the fold and the browser already defers offscreen decode — low priority. Best done in the same pass as the 404 fix. **breaks_if:** only one of the two `image-slot.js` copies edited.

---

### 2.6 Images (binary) — CORRECTED scope

**Tooling:** `sharp` is NOT installed and `cwebp` is NOT on PATH (Node v24 is present). Install first: `npm i sharp` (run in background) or install libwebp. **Safe fallback** if neither installs: keep dimensions, recompress at q0.78-0.82.

#### perf-img-resize-recompress — 5 service hero WebPs ONLY (P1)

> Verdict: DROP `image2.jpeg`/`video-image.jpeg` from this fix — handled separately in the JPEG→WebP conversion; they do not exist in `Robert/images/`.

Re-encode the 5 service hero WebPs from intrinsic **1254×1254** down to **920×736** (exactly 5:4, ~2× retina for the rendered box) at **q≈0.80**. Write each to **BOTH** `E:/saad/robert/Robert/images/` AND `E:/saad/robert/wp-theme/robert-stepa/assets/images/` (both copies exist for these 5):

| File | Before | Target |
|---|---|---|
| `audit-usine.webp` | 129.9KB (biggest win) | ~45KB |
| `transport-logistique.webp` | 83.5KB | ~40-50KB |
| `recherche-partenaire.webp` | 59.4KB | ~40-50KB |
| `transaction.webp` | 58.1KB | ~40-50KB |
| `salon-pro.webp` | 56.9KB | ~40-50KB |

Keep declared markup `width=1000 height=800` (5:4, matches CSS `aspect-ratio: 5/4` → preserves CLS). Source is 1:1 square cropped vertically by `object-fit:cover` — verify focal point after re-export. **breaks_if:** files not copied to both locations (WP/static diverge, `release.ps1` may zip stale images); re-crop shifts the visible subject; preserve the CSS aspect-ratio rules.

#### perf-img-jpeg-to-webp binary half — CORRECTED source dir (P2)

> Verdict: source JPEGs are in `E:/saad/robert/images/` (confirmed — `Robert/images/` does not contain them).

Convert at q≈0.80 and write the new `.webp` files to **BOTH**:

- `E:/saad/robert/images/image2.webp` and `E:/saad/robert/images/video-image.webp` (the real source dir that `../images/` resolves to)
- `E:/saad/robert/wp-theme/robert-stepa/assets/images/image2.webp` and `video-image.webp`

Source files: `E:/saad/robert/images/image2.jpeg` (62.3KB), `E:/saad/robert/images/video-image.jpeg` (65.4KB). Update the markup per Section 2.4. Keep `og-image.jpg` as JPG (social scrapers). Keep originals until the next build is verified, then optionally remove. **breaks_if:** an old `.jpeg` referenced anywhere else after rename; do NOT convert `og-image.jpg`.

---

## 3. Server-level notes (security headers)

### bp-security-headers-server-htaccess — CORRECTED (tighten script-src)

Document in `E:/saad/robert/wp-theme/robert-stepa/README.md`. Docs only, no theme code. The ONLY external origins are Google Fonts (`fonts.googleapis.com`, `fonts.gstatic.com`). No analytics/GTM/third-party scripts.

> Verdict corrections: (1) **script-src tightened to `'self'`** — there are NO executable inline `<script>` blocks; the only inline script is `type="application/ld+json"` at `seo.php:245`, which CSP `script-src` does not gate. (2) `style-src 'unsafe-inline'` is required by inline `style=` attributes in markup (e.g. `header.php:51`) and the WP admin bar — NOT by JSON-LD.

Add **above** the WordPress block in the root `.htaccess` (mod_headers). Deploy CSP as **Report-Only first**; ship HSTS **only after** site-wide HTTPS is confirmed stable.

```apache
<IfModule mod_headers.c>
    # Edge security headers (host-level — NOT a theme edit)

    # HSTS: HTTPS-only. Ship ONLY after HTTPS is verified stable site-wide.
    # No includeSubDomains / preload until separately verified. Never set from PHP.
    Header always set Strict-Transport-Security "max-age=15552000"

    # CSP: deploy Report-Only first; promote to enforcing only after the report log is clean.
    Header always set Content-Security-Policy-Report-Only "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; script-src 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'"
</IfModule>
```

Trusted-Types omitted (breaks WP core). **breaks_if:** confirm `robertstepa.fr` serves valid HTTPS site-wide before HSTS (HSTS is sticky — if HTTPS breaks, browsers refuse HTTP for the max-age); test CSP Report-Only before enforcing.

### perf-fonts-selfhost-alt — ALTERNATIVE (P3), CORRECTED face set. Do NOT do this AND the async-swap.

> Verdict: the original face list was incomplete and would drop quotes/testimonials to fallback. Corrected full set below.

Higher-effort alternative to `perf-fonts-async-swap`. Self-host woff2 with **latin + latin-ext** subsets (latin-ext required for Polish diacritics) for ALL used faces:

- **Hanken Grotesk** normal **400 / 500 / 600 / 700** (500 in nav/reassure, 600 in buttons/links/labels — all four needed or faux-bold synthesis occurs)
- **Source Serif 4** **ITALIC 400 / 500** — used italic-only (`.quote`, `.testi-card blockquote`); declare `font-style: italic` or it falls back to Georgia italic

Steps:
1. Create `assets/fonts/` (does not exist yet); place all faces (≈6 faces × 2 subsets ≈ up to 12 files).
2. Add byte-identical `@font-face` blocks (each `font-display: swap`) to BOTH `Robert/styles.css` AND the wp-theme copy; Source Serif 4 faces `font-style: italic`.
3. In `functions.php`: remove the `robert-stepa-fonts` enqueue AND the `robert_stepa_resource_hints` preconnect filter, AND remove `'robert-stepa-fonts'` from the `robert-stepa-main` dependency array (L73 → `array()`).
4. Strip the two preconnect links and the Google fonts `<link>` from the static `Robert/*.html` heads (Accueil.html L8-10 — the build source).
5. Preload ONLY the 1-2 above-fold Hanken weights (400 + 700, latin subset) via a `wp_head` function in `functions.php` (`rel=preload as=font type=font/woff2 crossorigin`). Keep all 6 faces self-hosted even though only 400/700 are preloaded.

**breaks_if:** missing latin-ext breaks Polish glyphs; missing Source Serif 4 italic drops quotes to Georgia; preloading unused weights wastes bandwidth.

---

## 4. Build & release

After all HTML/build/image edits: rebuild via `build-theme.mjs` to regenerate `front-page.php`, `page-*.php`, `header.php`, `footer.php`; then re-zip via `release.ps1` (versioned `releases/`, never overwrite). Run `check-build-drift.mjs` to confirm the two CSS copies and two `image-slot.js` copies are in sync.

---

## 5. Dropped / stale findings (verification records — NO ACTION)

These are kept so the implementer does NOT "re-fix" already-solved items.

### title-tag-stale (collapsed from 3 duplicate findings)
The "Document doesn't have a `<title>`" finding (perf-title-stale + a11y-title-stale + seo-title-tag-stale) is already fixed locally; it only appears because the LIVE site runs an older build. **Action = redeploy the current build only.** Keep all three mechanisms: `functions.php:25 add_theme_support('title-tag')`; `inc/seo.php:104-108 robert_stepa_document_title` on `pre_get_document_title` prio 99; Yoast frontend suppression (`seo.php:21`). Verify post-deploy: `curl robertstepa.fr | grep '<title>'`.

### console-assets-present-stale
All favicon/OG/icon assets exist on disk at correct dimensions (favicon.ico, favicon.svg, apple-touch-icon.png 180×180, og-image.jpg 1200×630, icon-512.png 512×512). No 404s from these — the only real console 404 is the image-slot sidecar (handled by `console-image-slot-sidecar-404`). Keep `assets/images` in the release zip.

### a11y-cls-aspect-ok-stale
CLS already 0.003. CSS declares `aspect-ratio` on every image container (`.svc-hero-photo` 5/4, `.section-photo` 16/7, `.video-card` 16/9, `.svc-split-photo` 4/4.5, `.photo-strip` 4/3, `.hero-photo` 4/4.4) plus width/height on light-DOM imgs (styles.css L250/627/641/691/732/774/785/801). **PRESERVE these when re-exporting images** (Section 2.6) — removing aspect-ratio or width/height reintroduces CLS.

### a11y-contrast-passing-stale
These pairs PASS — do NOT darken them: `--muted #5A6478` (5.95:1 white / 5.56:1 cream), `--prose #3C4458` (9.72:1 / 9.08:1), `--navy #122E52` (13.65:1 white / 11.71:1 navy-soft), footer `#8FA0BF` on navy-deep `#0B1E38` (6.32:1), `.footer-col #C6D2E6` (10.95:1), `.reassure #AFC4E4` on navy (7.70:1). Extra darkening shifts the design unnecessarily.
