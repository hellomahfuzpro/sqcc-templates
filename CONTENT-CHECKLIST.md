# SQCC Page Templates — content checklist

Everything below needs a human decision or a piece of content that wasn't
in the supplied material (docx / PDFs / Drive / mockup). Work through this
before publishing any of the generated pages.

## Draft slugs

Every generated page lands at `/draft-...` (e.g. `/draft-phuket-9`, not
`/phuket-9`) so Generate/Regenerate can never collide with or overwrite a
real page already at the final address. Once a page is reviewed and ready,
rename its slug from Pages → Quick Edit to the real URL — regenerating
afterwards won't touch it, since matching is by the `/draft-...` slug in
the plugin's registry, not by page title or ID. Internal links between the
generated pages (e.g. Home's "Explore Phuket 9" button) already point at
the **final** slugs (`/phuket-9`, not `/draft-phuket-9`) so they start
working on their own once you rename each page — no need to edit them.

## Phuket 9 redesign (v0.1.7)

Per the client's direct feedback ("we liked that design better"), the
Phuket 9 page's project pricing is now a **tabbed pill-nav interface**
(`sqcc_project_tabs` widget) matching phuket9.png exactly, instead of the
5 stacked full-page pricing sections from earlier versions — one project
visible at a time, switched by clicking Rawayana/Phenomenon/Wekata 3/
Wekaron/Hightone. Same underlying per-project data either way. The hero
also switched to a left-aligned-over-photo layout (`sqcc_hero`'s new
`left` layout option) instead of centered, and "Pick your return"/
"Exactly what you pay" now use a new tan/khaki background variant
(`--sqcc-tan`, sampled directly from phuket9.png), matching the
reference's section-by-section color rhythm more closely than the
previous cream-everywhere approach.

Also fixed in the same release, both reported directly by the client:
- **Full-width sections** — the `calc(50% - 50vw)` full-bleed CSS rule
  now carries `!important` and an explicit `width: 100vw`, closing the
  gap where it could lose a specificity/cascade fight and silently not
  apply.
- **Font weight/size mismatch** — added `!important` to every SQCC
  heading/body font rule. This is a known, documented Elementor
  behaviour (not a bug on either side): the active Elementor kit's own
  typography CSS applies at the same specificity as this plugin's
  widget CSS, and whichever stylesheet happens to load *last* wins a
  tie — so without `!important`, load order (which this plugin doesn't
  control) decided whether the kit's fonts or SQCC's fonts actually
  rendered.

## Regenerate every page after updating to v0.1.6+

A bug in `generate_page()` (fixed in v0.1.6) meant every page generated
before that version was copied from the template library with a missing
`wp_slash()` call. WordPress's `update_post_meta()` always un-slashes its
input before storing (the "expected_slashed" convention) — skipping the
slash step meant that internal un-slash stripped real `\"` sequences out
of any HTML embedded in the JSON (e.g. a widget's body containing
`href="#anchor"` or `class="num"`), corrupting the copy stored on the
page. This is the same data Elementor's own renderer reads, so it's not
just a "Download JSON" problem — **regenerate every page you'd already
created**, even ones that looked fine, before trusting them.

## Before you touch anything

1. Install **Elementor** and **Elementor Pro** on the site if not already active.
2. Install this plugin (Plugins → Add New → Upload → the release zip), activate it.
   Activation seeds the 5 Phuket 9 project posts — check **Phuket 9 Projects**
   in the admin menu to confirm. Insights is **not** seeded — it's just the
   site's ordinary Posts/Categories (v0.2.1+; see below), so articles go in
   through **Posts → Add New** like any WordPress blog post, no separate menu.
3. Go to **SQCC Templates** in the admin menu and Generate each of the 6 pages.
   Each lands as a **draft** — review in the Elementor editor before publishing.

## [load-bearing] — the page will look broken without these

- **Known Elementor/WordPress editor bug on this site.** The site runs
  WordPress 6.9.1 with Elementor 4.1.4 + Pro Elements 3.35.0. That exact
  combination hits an open, Elementor-acknowledged bug
  ([elementor/elementor#34617](https://github.com/elementor/elementor/issues/34617),
  [#34628](https://github.com/elementor/elementor/issues/34628)) where
  WordPress 6.9.1's stricter script-dependency checks break Elementor's
  Editor V2 script registration — the editor canvas loads blank for *any*
  page, not just ones from this plugin. No fix has shipped upstream yet.
  Workarounds: downgrade WordPress below 6.9.1, downgrade Elementor/Pro
  Elements below 3.35.0, or wait for a patch. **In the meantime, use
  `MANUAL-BUILD-GUIDE.md`** — every SQCC widget renders fine once the
  editor actually loads; it's the editor's own bootstrap that's broken,
  not this plugin's data.
- **Elementor Form widget fields**: the field schema in
  `templates-source/insights.php` and `templates-source/contact.php` (Name /
  Email / Which market / Message) was written against Elementor's
  documented form-field structure but **not verified against your installed
  version** (Elementor 4.1.4 + Pro Elements 3.35.0) — there was no live
  WordPress site available while building this. Open both forms in the
  editor after generating; if fields don't show up correctly, delete and
  rebuild them in the editor (2 minutes) rather than debugging the JSON.
- **`email_to` on both forms** is set to `sunil@sqccproperties.com` as a
  placeholder. Confirm the real inbox or CRM endpoint before launch — this
  was flagged as unresolved in the Insights mockup's own pre-launch notes too.
- **Full-width sections**: `_wp_page_template = elementor_header_footer` is
  set on every generated page (the standard Elementor slug for "keep the
  theme's header/footer, go full width"), and a CSS-level full-bleed rule
  now backs it up unconditionally (`assets/css/tokens.css`) so section
  backgrounds reach the browser edges even if the page-template route is
  affected by something this plugin can't see from outside a live site
  (theme cooperation, Pro Elements, etc). If any section still looks
  "boxed" (the *entire* colored band sits in a narrow column, not just the
  text inside it) after regenerating, that's now a real bug worth
  reporting back — check the F12 inspector for what's constraining the
  `<section class="sqcc ...">` element's width.

## [verify] — reconciled data that should get a second pair of eyes

- **Phuket 9 pricing/fees are reconciled against the Drive PDFs, not the
  docx.** Every number differs meaningfully from `phuket9.png` / the docx in
  at least one of: registration fee, utility meter cost, common-area fee
  structure, freehold premium, or rental-programme split. See the plan's
  reconciliation table for the full before/after. Spot-check each project's
  panel on the generated Phuket 9 page against its source PDF one more time.
- **Wekata3 "from" prices** were cross-checked against the live per-unit
  price list (`Wekata3 Pricelist.xlsx`, dated 01/08/2026) — several unit
  types in that sheet are already marked SOLD. The displayed "from" price is
  the lowest matching current listing at seed time; **this will drift** as
  units sell. Either update the CPT post periodically, or ask the client for
  a live feed.
- **Phenomenon** and **Wekaron** only have partial unit-type pricing in the
  supplied documents (Phenomenon: studio + 1-bed only; Wekaron: Building C
  only, though the presentation references studios from USD 117,000 and a
  full 166-unit building). Both project panels say so; get the full stock
  list from Phuket 9 before removing that note.
- **Rawayana**: two different "Rawayana" payment-term PDFs exist in Drive
  ("Rawayana Villas" vs "Rawayana North & South") with different fee
  schedules. This build used the North & South sheet for the Rawayana
  Beachfront Village project (the matching condo product) — confirm that's
  correct; the Villas sheet may belong to the separate resale-only listing
  under "1. Phuket9 Ready projects" in Drive.
- **Insights is no longer a separate content type (v0.2.1+).** Earlier
  versions auto-seeded 13 articles + 3 press releases as a custom
  "sqcc_insight" post type on activation — removed per client instruction:
  Insights is just the site's ordinary blog. Updating to v0.2.1+ deletes
  any of those already-seeded posts automatically (one-time cleanup, see
  `sqcc-templates.php`). The original article/press copy (still real,
  usable writing — ported from the client's own Insights mockup) is kept
  as reference-only data in `includes/class-seed-data.php`'s `articles()`
  / `press_releases()` methods, for manual copy-paste into **Posts → Add
  New** — nothing imports it automatically. Featured article = mark a post
  **Sticky** (Post → Visibility → Stick to the top); Press releases = a
  "Press Releases" category, matched by the SQCC Insights Grid widget's
  "Press releases category slug" setting (defaults to `press-releases`).
- **Market Pulse figures** ("as at 4 August 2026") are the mockup's last
  snapshot, editable directly in the widget's panel. Set a recurring
  reminder to refresh them — the docx is explicit that stale figures here
  are worse than no widget at all.

## Fixed this round — no longer needs attention

- **Fonts** now match the live site's actual Elementor Global Kit
  (`assets/css/tokens.css` / `includes/class-assets.php`): Cormorant
  Garamond for headings, DM Sans for body/UI text — fetched directly from
  `sqccproperties.com`'s own kit CSS, not guessed from the Insights mockup
  (which used Newsreader/IBM Plex, never actually live).
- **Duplicate footer CTA removed.** All 6 templates used to end with an
  `sqcc_closing_cta` widget — a second gold "book a call" band stacked
  right above the theme's own site-wide footer CTA. Every template now
  ends at its last real content section instead.
- **Home page images** (hero, "Done Right", "SQCC Advantage", the Phuket 9/
  Roadshows/Insights teasers, the new Promo Collage tiles) now use the
  client's own already-uploaded photography from `sqccproperties.com`
  (`includes/class-images.php`'s `live_site()` source), not generic stock
  or gradient placeholders. Same for Investment's Samana/Sobha/DAMAC/BNW
  profile images and developer-intro image — BNW in particular had no
  image at all before this round.
- **Real service icons**: the homepage's 4-card "Comprehensive Real Estate
  Brokerage Services" grid uses the actual PNG icons already live on the
  site, not text-glyph dashicons (the 2 new cards — Roadshows, Phuket 9 —
  have no live-site icon to match, so they keep a dashicon).
- **Homepage video**: the "Navigating Dubai's..." section plays the site's
  actual existing video (`SQCC-trial-1-English.mp4`), not a static image.
- **Homepage section count/depth**: split the old combined "Done Right +
  Advantage" section into two distinct ones (matching current-home.png's
  actual layout — plain 2×2 grid vs. bordered gold-check rows are two
  different patterns, now both implemented), added a Roadshows teaser and
  the Promo Collage section back in.

## [assumption] — decisions made without an explicit brief; flag to the client

- **Promo Collage section** ("Elevate your experience with SQCC
  Properties.") on Home reuses the visual layout from current-home.png but
  **not** its copy — the live version promotes a partnership with "Aldar"
  that isn't grounded in anything supplied for this build, so inventing
  that partnership claim would be fabrication. This build's version
  promotes SQCC's own already-documented services (property management,
  resale, client support) instead, using the client's own photography as
  placeholders. Get sign-off on this copy, or supply the real Aldar (or
  other partner) content to use instead.

- **Contact page**: no content was supplied for a dedicated Contact page
  anywhere in the docx. Built from the office/phone/email/licence block that
  recurs identically across every other page, plus the same enquiry-form
  pattern used on Insights. Get sign-off before publishing.
- **SERVICES nav → Roadshows**: per your confirmed choice, the Services page
  *is* the Roadshows content in full (docx Part 3). The homepage keeps its
  own short 4-card brokerage-services recap as a separate section — it is
  not a link to a different page.
- **Phuket 9 page color scheme**: the docx's own design note for this tab
  says "teal and sand rather than navy and gold — read visually distinct
  from the UAE tab." The already-approved `phuket9.png` draft instead uses
  the same navy/gold system as the rest of the site. This build kept the
  approved navy/gold look and did **not** retrofit the teal/sand direction,
  since only the data (pricing/images), not the palette, was flagged as
  wrong. Worth a quick confirmation with the client that navy/gold for
  Phuket 9 is intentional, given the docx explicitly asked for the opposite.
- **"Roadshows" imagery**: the client's WhatsApp instructions ask to "use
  actual images" for Roadshows, but no roadshow event photography exists in
  the supplied Google Drive folder (it only contains Phuket 9 project
  photos). The Roadshows page currently uses free-licensed stock imagery as
  a placeholder — flag this back to the client for real event photography.
- **"About Us"** was removed from the footer navigation menu per instruction
  — this is a Menus/Customizer change, not something this plugin controls;
  make sure it's done on the live menu, not just in the generated pages.

## Images still on stock/generic photography, not dedicated real photos

Real Wekata3 photography (from Drive) is used throughout the Phuket 9 page
and its teasers. Investment's developer profiles and Home now reuse the
client's own already-live photography (see above) rather than unrelated
stock — but none of it is *dedicated* photography for those specific
sections (it's the same handful of general Dubai property photos reused
across several slots). Everything below is a genuine placeholder pending
real photos from the client:

- Rawayana Beachfront Village, Phenomenon, Wekaron, Hightone — no photos
  exist in the supplied Drive folder for these 4 projects at all (only
  sale-conditions PDFs). Every image on their pricing panels is stock.
- The Roadshows page's hero/venue imagery and case-study image — no
  roadshow event photography exists anywhere in the supplied material.
- The leadership bio photo for Dr. Sunil V. Manjarekar (currently a generic
  stock portrait — replace with his real headshot before this goes live;
  publishing a stock photo under a named person's bio is the one item on
  this list that should not ship as-is even temporarily).

## GitHub releases

Plugin Update Checker is vendored, and the public repo is live at
[github.com/hellomahfuzpro/sqcc-templates](https://github.com/hellomahfuzpro/sqcc-templates).
The very first install has to be manual (Plugins → Add New → Upload the
release zip) — auto-update only works from a version that already shipped
the updater. After that, every new tagged release shows up under
Plugins → Update on its own. To ship a new version: bump `Version:` in
`sqcc-templates.php`, commit, tag `vX.Y.Z`, and attach a fresh
`git archive` zip to a new GitHub release.
