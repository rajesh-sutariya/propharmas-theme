# PowPills Storefront — WordPress theme

**Version 4.0.0.** Classic (non-block) WooCommerce theme. The design is ported
from the React / TanStack Start storefront, but **WooCommerce renders the store** —
products, categories, cart, checkout and account pages are all server-rendered
PHP, which is what gives you full SEO.

Runs on ordinary PHP hosting, including a standard Hostinger WordPress plan.
No Node, no build step, no API keys.

---

## Install

1. wp-admin → **Appearance → Themes → Add New → Upload Theme** → choose
   `powpills-v4.0-final.zip` → **Install Now** → **Activate**.
2. Install and activate **WooCommerce** if it isn't already.
3. **Settings → Permalinks** → pick **Post name** → Save. (Do this even if it is
   already selected — it flushes the rewrite rules.)
4. **Settings → Reading** → set a static front page. The theme uses
   `front-page.php` and ignores whatever is in that page's editor, so you can
   point it at any page.
5. **Appearance → Menus** → assign menus to `Primary (category bar)`,
   `Information`, `Customer service` and `My account`. Unassigned locations render
   nothing rather than a fallback list of pages.

### Confirm the new version is live

View source on your homepage and look for:

```
style.css?ver=4.0.0
```

If it still says `ver=3.0.0` or lower, the old copy is active. Delete the
old theme under **Appearance → Themes** and re-upload, then hard-refresh
(Ctrl/Cmd + Shift + R) and clear any caching plugin or Hostinger LiteSpeed cache.

### Fix this before anything else

Every page on the live site currently sends:

```html
<meta name="robots" content="noindex, nofollow"/>
```

Google is being told to ignore the entire site. The theme cannot override it. Fix
both places:

- **Settings → Reading** → untick *Discourage search engines from indexing this site*.
- **Rank Math → Titles & Meta** → set Posts, Pages, Products and Product
  Categories to **Index, Follow**.

### Optional content setup

| Where | What it affects |
| --- | --- |
| **Products → Categories** → Thumbnail | The image in the homepage category tiles. Without one the tile shows a tinted panel with an icon — deliberately, because the grey WooCommerce placeholder looked broken. |
| **Products → All Products** → Featured (star) | Fills the homepage product row and earns the "Best Seller" badge. |
| **Products → Categories** → Description | Becomes the category page intro paragraph and its "About …" section. Currently empty on every category, so those blocks are hidden. |

There is **no Customizer panel**. It was removed in v1.2: registering controls
alongside Elementor and Slider Revolution was producing a white screen on theme
activation. Contact details and hero copy are edited directly in the template
files under `template-parts/home/`.

---

## What changed in 4.0

3.0 fixed the plumbing. 4.0 makes the pages actually look like the React site,
page by page, and adds the four pages that were never ported at all.

### The Compare button, and everything like it

WPC Smart Compare, Smart Wishlist and Smart Quick View attach to WooCommerce's
add-to-cart and shop-loop hooks, not to templates — so overriding templates never
removed them. They are gone three ways now:

- `powpills_clear_injected_product_hooks()` empties the eleven hooks those plugins
  use, on the front end only
- `content-product.php` no longer fires the shop-loop-item hooks at all
- `single-product.php` never fires `woocommerce_single_product_summary`
- a small inline stylesheet hides the handful of buttons that come from shortcodes
  rather than hooks

Filterable if you want any of it back: `powpills_cleared_product_hooks` and
`powpills_hidden_plugin_selectors`.

### Single product page, rebuilt to match

The layout now follows `product.$slug.tsx` section by section: `›` breadcrumb,
square image with dots, ingredient pill, title, stars with count, overview, the
four spec rows plus Categories; then the price / pack-size / quantity card; the
four-item assurance strip with React's own wording; **all seven tabs, always**
(Overview, How It Works, Dosage, Side Effects, Precautions, Reviews, FAQs);
Product Details beside Customer Reviews; the FAQ accordion; "You May Also Like" as
a five-across row of compact cards; and the sticky add-to-cart bar.

**Pack sizes are a real button grid.** WooCommerce needs its own `<select>` to
price and validate a variable product, so the select stays in the form and
`navigation.js` builds the React grid from its options and drives it. The cart
still receives a valid variation, and with JavaScript off the select is still there
and the product is still buyable.

Three tabs that used to vanish now stay put and say what heading to add, because a
tab strip that changes shape from product to product looks broken.

### Four pages that did not exist

`cart`, `checkout`, `order received` and `my account` had no templates, so they
rendered in whatever WooCommerce's defaults looked like. All four are now built to
the React layout while keeping every hook, nonce and field name WooCommerce
expects — the test suite asserts each of those individually, because that is what
breaks when a theme re-skins checkout.

Checkout keeps WooCommerce's real fields and gateways rather than copying React's
form, which only supported bank transfer. That is a deliberate deviation: the React
version was the weaker one.

### Shop and category are now two different pages

They are two different routes in React (`shop.tsx` and `category.$slug.tsx`) and
3.0 used the category layout for both, so `/shop` rendered a tinted category hero
that does not exist in the React design.

### Homepage: two missing sections, and the right order

`PromoBanner` and `GuidesTeaser` were never ported. Both exist now, and
`front-page.php` renders all thirteen sections in `index.tsx`'s order, with the
"Popular Products" tab strip and the two named product rows.

### Blog

Both blog templates were approximations. The index now has the Health Guides pill,
"Advice you can actually act on", the full-width lead card and the three-across
grid; the article has the tinted header band, the meta row, the two-column body and
the sticky sidebar with related categories, more guides and the support card.

### Numbers that were invented

Kept from 3.0's approach, extended to the new pages. React computed
`mrp = unitPrice * 1.5`, so every product claimed a 33% saving against a price that
never existed; MRP and "You save" now appear only when there is a real sale price.
The free-shipping figure is read from your WooCommerce shipping zones — React
hard-coded $199 on the product page while its own cart used $50. The hero's
"Rated 4.8 / 5 by 10,000+ customers" badge is built from real review data and hidden
until there is some. The review-score bars count actual reviews.

---

## What changed in 3.0

Everything here came from reading the rendered HTML of the live propharmas.com
pages. Each item is a real defect that was visible on the site, not a
speculative improvement.

### The category grid was rendering two themes at once

`content-product.php` calls `do_action( 'woocommerce_before_shop_loop_item' )` and
`do_action( 'woocommerce_after_shop_loop_item' )` so wishlist and quick-view
plugins still have somewhere to inject. But WooCommerce's own defaults on those
hooks are an **opening `<a>` tag** and its matching `</a>` — they wrapped the
entire card, putting the title link, the image link and the "View Pack Sizes"
link inside another anchor. Nested anchors are invalid, so browsers closed the
outer one early and scattered the rest of the card outside it. On top of that,
`woocommerce_template_loop_add_to_cart` added a second, differently-styled green
"Select options" button under every card.

Fixed by removing those three defaults in `powpills_unhook_woocommerce_defaults()`.
The hooks themselves stay, so plugins are unaffected.

### The old theme's CSS was still loading on every page

`templatemela-core` and `templatemela-plugin-healthmart` are companion plugins
for the previous HealthMart theme. They enqueue that theme's grid, header and
product-block CSS on every request regardless of which theme is active, and those
rules were landing on top of this theme's — old fonts, old container widths, old
button colours.

`powpills_dequeue_legacy_assets()` now dequeues any asset whose URL contains
`templatemela`. Elementor and Slider Revolution CSS is dequeued **only** on pages
this theme renders end to end (front page, blog index, shop, product categories,
single products), so a page you genuinely built in Elementor keeps its styles.
Nothing is *deregistered*, only dequeued, so dependent handles never break.

Both lists are filterable:

```php
add_filter( 'powpills_legacy_asset_needles',  fn( $n ) => array_merge( $n, [ 'some-plugin' ] ) );
add_filter( 'powpills_builder_asset_needles', '__return_empty_array' );
```

### Product descriptions were rendering nowhere

The React build derived every product tab by splitting the long description on
`<h2>` and the FAQ on `<h3>`. The live products have neither: the whole
description is a single `<table class="bordered">` of specifications. With
nothing to split on, every tab came out empty — and the description, the only
real content on the page, was never printed at all.

- A fallback **Description** tab now renders the long description as-is whenever
  none of the structured tabs could be parsed.
- It uses `wpautop( do_shortcode() )`, *not* `apply_filters( 'the_content' )`.
  The full `the_content` chain is where plugins bolt on related-product rows and
  share buttons; running it would inject exactly the borrowed-looking furniture
  this release removes.
- `style.css` now styles `table.bordered` (and any table in prose): rounded
  container, brand-coloured `<th colspan>` section headers, tinted label column,
  horizontal scroll on narrow screens.

### The spec table was being read from the wrong place

The React build read the Active Ingredient / Manufacturer / Packaging / Strength
/ Delivery Time table from the **short** description. On the live site it is in
the **long** description; the short description holds a promo box. The parser now
searches both, so Product Details is populated instead of showing em dashes.

### "SKU: N/A"

`get_sku()` is empty on the live products while the spec table carries
`SKU | Avanafil 200 Mg`. The SKU now falls back to the table value.

### Every product card read "Why Choose Us! Genuine medicines 100% secure payment…"

The card printed the short description, and the short description is the same
site-wide promo block on all 22 products — so the grid repeated identical text
22 times. `powpills_card_excerpt()` now detects that the short description is
block markup rather than a sentence, falls back to the first real paragraph of
the long description, and prints nothing if there isn't one. The same detection
stops the promo text being used as the product page's intro paragraph; the promo
box itself is rendered lower down, in the Description tab, so no content is lost.

### The breadcrumb skipped the section

`get_the_terms()` returns categories alphabetically, so a product in
*Erectile Dysfunction → Avanafil* came back as `[Avanafil, Erectile Dysfunction]`.
Taking element `0` as the primary category produced *Home / Shop / Avanafil*.
`powpills_product_terms()` now sorts by depth: `powpills_primary_term()` gives the
top-level section (breadcrumb, "View more in …") and `powpills_specific_term()`
gives the ingredient sub-category (the pill link).

### Per-unit pricing always said "tablet"

`powpills_unit_label()` read `WC_Product_Attribute::get_options()`. For a
**global** attribute — which `pa_pack-size` is on the live site — that returns
term *IDs*, not labels, so the sniffer was searching a string of numbers and
always fell through to the default. It now resolves taxonomy attributes through
`get_terms()`.

### Earlier releases

- **v2.1** — homepage no longer printed `the_content()`, which had been dumping
  the old Elementor page (Slider Revolution, Skin Therapy / Vitamin B12 / Women
  Care banners) underneath the new sections.
- **v2.0** — added the `woocommerce/` template overrides. Restyling WooCommerce's
  default markup was not enough to match the React design.
- **v1.3** — capped the logo height.
- **v1.2** — removed the Customizer (crash on activation).
- **v1.1** — `require __DIR__` instead of `get_template_directory()`. During a
  Customizer theme preview a *different* theme is still active, so
  `get_template_directory()` resolved elsewhere and the require fatalled. That was
  the original white screen.

---

## React component → PHP template map

| React source | PHP template |
| --- | --- |
| `src/styles.css` | `style.css` §1 (tokens, `oklch()` preserved) |
| `components/site/Header.tsx` + `Logo.tsx` | `header.php` |
| `components/site/Footer.tsx` | `footer.php` |
| `routes/index.tsx` | `front-page.php` |
| `components/home/Hero.tsx` | `template-parts/home/hero.php` |
| `HomeSections.tsx` → `AssuranceStrip` | `template-parts/home/assurances.php` |
| `HomeSections.tsx` → `CategoryTiles` | `template-parts/home/category-tiles.php` |
| `HomeSections.tsx` → `PromoCards` | `template-parts/home/promo-cards.php` |
| `HomeSections.tsx` → `TrustStats` | `template-parts/home/trust-stats.php` |
| `HomeSections.tsx` → `HowItWorks` | `template-parts/home/how-it-works.php` |
| `HomeSections.tsx` → `SupportBanner` | `template-parts/home/support-banner.php` |
| `HomeSections.tsx` → `Testimonials` | `template-parts/home/testimonials.php` |
| `HomeSections.tsx` → `Faq` | `template-parts/home/faq.php` |
| `ProductShowcase.tsx` | `template-parts/home/products.php` |
| `routes/product.$slug.tsx` | `woocommerce/single-product.php` |
| `routes/category.$slug.tsx` | `woocommerce/archive-product.php` |
| `components/store/ProductCard.tsx` | `woocommerce/content-product.php` |
| `components/store/Stars.tsx` | `powpills_the_stars()` |
| `routes/blog.index.tsx` | `index.php` |
| `routes/blog.$slug.tsx` | `single.php` |
| `routes/about`, `contact`, `privacy-policy`, `drug-policy` | `page.php` — copy moves into the editor |
| `routes/__root.tsx` → `NotFoundComponent` | `404.php` |
| `lucide-react` icons | `powpills_icon()` in `functions.php`, 40 inline SVGs |
| `components/ui/accordion.tsx` | native `<details>` / `<summary>` |
| `lib/woo.server.ts` parsers | `inc/product-data.php` |
| `lib/cart.tsx` | **deleted** — WooCommerce session cart |
| `lib/wp.server.ts`, `store-connection.server.ts` | **deleted** — no API layer |
| `lib/orders.server.ts`, `orders.functions.ts` | **deleted** — native checkout |
| `data/catalog.ts` (25 seeded products) | **deleted** — real WooCommerce products |
| `routes/cart.tsx`, `checkout.tsx`, `account.tsx` | WooCommerce pages, styled via `style.css` §18 |
| `routes/sitemap[.]xml.ts` | Rank Math, or WordPress core sitemaps |

The add-to-cart form is WooCommerce's own
(`woocommerce_template_single_add_to_cart()`), not a hand-built pack-size grid.
Variable products need WooCommerce's variation JS to price and validate
correctly, and a picker that looks right but adds the wrong variation to the cart
is worse than one that looks slightly different and works.

---

## Bugs from the React build that no longer exist

Real defects found reading `src/`. They're gone because the code that caused them
is gone:

- **Unit price wrong on 2 products.** `unitsInPack()` turned `"1 Bottle (60 ml)"`
  into `160` units, so Tugain displayed **$0.10 per bottle** instead of $16, and
  Retino-A **$0.12 per tube**.
- **Free-shipping threshold contradicted itself** — copy said $199, code used
  `subtotal >= 50`. Now one value, in WooCommerce → Shipping.
- **"You save" was always 33%** — `mrp = unitPrice * 1.5`, invented. Now real
  sale prices.
- **New categories 404'd.** The nav read a hardcoded array; `listCategories` was
  never called. Categories are live taxonomy terms now.
- **Dead `/account` login** — a `preventDefault()` stub. Now real WooCommerce accounts.
- **Bank transfer only** (`bacs`, `set_paid: false`). Now any WooCommerce gateway.
- **Invented testimonials and "10,000+ customers".** `testimonials.php` pulls
  real approved reviews (rating ≥ 4) and hides itself when there are none.
- **Broken sitemap** — `BASE_URL = ""` emitted relative `<loc>` values.

---

## What is verified, and what is not

**Verified — 392 automated checks across seven suites, all passing.** Templates are
*executed* against a WordPress/WooCommerce stub layer, not merely parsed, so
runtime faults surface. Notices are promoted to exceptions so nothing passes
silently.

| Suite | Checks | Covers |
| --- | --- | --- |
| `run-tests-safe.php` (WooCommerce on) | 39 | every template renders; heading anchors; JSON-LD; escaping |
| `run-tests-safe.php` (WooCommerce off) | 22 | store sections hide themselves instead of crashing |
| `test-woocommerce.php` | 49 | parsers against well-structured product HTML; the three overrides |
| `test-live-product.php` | 45 | the **actual** HTML of a live propharmas.com product |
| `test-asset-cleanup.php` | 17 | which stylesheets are dropped and which survive |
| `test-pages.php` | 73 | cart, checkout, order received, login, shop, blog, article — and the WooCommerce plumbing inside each |
| `test-react-parity.php` | 147 | React copy, section order, route→template map, plugin removal, CSS and icon coverage |

`test-react-parity.php` is the one that keeps this honest. It reads the React source
and the theme as text and checks that every piece of user-visible copy, all thirteen
homepage sections in order, every route's template, all 417 `pp-` classes and all 31
icons line up. A heading that drifts from "How It Works" to "How it works" fails it.

Also checked: every PHP file passes `php -l` on PHP 8.4; `navigation.js` passes
`node --check`; CSS braces balance (938/938) with no unterminated declarations;
assembled pages have matching open/close tag counts.

`test-live-product.php` is the one that matters most for this release. It models
the live product exactly — spec table in the long description, promo box in the
short one, empty `get_sku()`, `pa_pack-size` as a taxonomy attribute returning
term IDs, and the product filed under both a child and a parent category. Every
assertion in it failed before 3.0.

**Not verified — the build sandbox has no WordPress, MySQL or outbound network:**

- **Visual fidelity in a browser.** The tokens are a faithful port and the markup
  is asserted, but nobody has looked at the rendered result. Expect spacing
  adjustments.
- **Your specific plugin set.** WPC Smart Compare / Quick View / Wishlist inject
  buttons into the product cards; `style.css` §23 pulls them into the card's
  rhythm, but other plugins will need CSS as you meet them.
- **Payment gateway and variation-swatch markup** from third-party plugins.
- **The newsletter form posts nowhere.** Wire it to a plugin or your provider.
- Behaviour on your specific Hostinger PHP version.

Install on a **staging site first**, never straight to production.

---

## Tabs that will still be empty, and how to fill them

The product page shows **Overview** and **Description**. *How It Works*,
*Dosage*, *Side Effects*, *Precautions* and *FAQs* stay hidden because nothing in
your product descriptions maps to them — a hidden tab is correct behaviour, not a
bug.

To turn them on, add these to a product's **Description** field (Products → edit
product → Description, not the short description):

```html
<h2>What is Avana 200 Mg?</h2>
<p>One or two paragraphs of plain description.</p>

<h2>How does Avana 200 Mg work?</h2>
<ul><li>One point per bullet.</li><li>Another point.</li></ul>

<h2>Dosage</h2>
<ul><li>Take one tablet with water.</li></ul>

<h2>Side Effects</h2>
<ul><li>Headache</li><li>Flushing</li></ul>

<h2>Precautions</h2>
<ul><li>Avoid nitrates.</li></ul>

<h3>Q. How fast does it work?</h3>
<p>Usually within an hour.</p>
```

Keep the existing `<table class="bordered">` — it still styles correctly. As soon
as any `<h2>` section is recognised the fallback Description tab steps aside and
the structured tabs take over. Heading matching is on substrings, so "How does X
work", "How it works" and "How is it used" all resolve to the same tab.

---

## Before you launch

Your catalogue includes prescription-only and controlled products, and the React
build had **no prescription verification anywhere** — checkout collected an
address and created the order. Going native WooCommerce doesn't add that step; it
just puts you where the plugins live.

If you're selling prescription medicines you need a prescription/Rx verification
step in the checkout flow, and confirmation that your setup is lawful in each
market you ship to. That's a question for a pharmacy-compliance professional, not
something a theme solves.

---

## Licence

GPL-2.0-or-later, matching WordPress.
