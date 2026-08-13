# Manual build guide — fallback if "Generate" is blocked

Your site is hitting a known, currently-unpatched Elementor bug (WordPress
6.9.1 + Elementor/Pro Elements 3.35.0 — see
[elementor/elementor#34617](https://github.com/elementor/elementor/issues/34617)
and [#34628](https://github.com/elementor/elementor/issues/34628)) that
breaks the Elementor **editor**'s own script loading — it shows a blank
canvas regardless of what page you open, including a brand-new default WP
page. That's an upstream compatibility issue between WordPress core and
your installed Elementor/Pro Elements version, not something this plugin
can fix from inside its own code. The real fix is downgrading WordPress
below 6.9.1, downgrading Elementor/Pro Elements below 3.35.0, or waiting
for Elementor to ship a patch.

**In the meantime**, every SQCC widget still works fine once the editor
actually loads — the bug is in the editor's bootstrap, not in this
plugin's widgets. So you can build any page by hand: open a blank page in
Elementor, and drag each widget below (they're all under the **SQCC**
category in the widget panel) onto the page in order. For each one, open
the corresponding `templates-source/*.php` file in the plugin and copy
the settings shown there into the widget's panel fields — the field names
in the PHP (`'head_title'`, `'body'`, `'buttons'`, etc.) match the panel
label for each control one-to-one.

To confirm your Elementor editor really is affected (rather than something
else): open **any** page — even a stock WordPress page with no SQCC
content — in the Elementor editor and check the browser console for the
same `elementor-v2-editor-*` script warnings. If they appear there too,
it's confirmed as this upstream bug.

---

## Investment — `templates-source/investment.php`

1. SQCC Hero
2. SQCC Stat Strip
3. SQCC Card Grid (columns: 3)
4. SQCC Two-Column Feature (developer-partners intro)
5. SQCC Profile Card × 4 (Samana, Sobha, DAMAC, BNW — one widget each)
6. SQCC Steps
7. SQCC Info Table (columns: 2)
8. SQCC FAQ

No closing CTA — the theme's footer already has one.

## Phuket 9 · Thailand — `templates-source/phuket9.php`

**Reference only** — the live Phuket 9 page is phuket9.png's own design
with content updated in place; see `PHUKET9-PAGE-UPDATES.md` for exactly
what to change there. The list below is only useful if this template ever
does get generated instead.

1. SQCC Hero
2. SQCC Stat Strip
3. SQCC Card Grid (columns: 3)
4. SQCC Two-Column Feature (operating model)
5. SQCC Two-Column Feature (projects intro + anchors)
6. SQCC Project Pricing × 5 (**Project** dropdown: Rawayana Beachfront
   Village, Phenomenon, Wekata 3, Wekaron, Hightone — one widget each,
   pulls live from the Phuket 9 Projects admin list, no copy to paste)
7. SQCC Two-Column Feature ("Turn the key")
8. SQCC Info Table (columns: 3 — three ways to earn — background: **Tan**)
9. SQCC Steps (income flow)
10. SQCC Info Table (columns: 3 — costs and taxes — background: **Tan**)
11. SQCC Card Grid (owner benefits)
12. SQCC Steps (buying from the UAE)
13. SQCC Card Grid (Rawai ecosystem)
14. SQCC Stat Strip (awards)
15. SQCC FAQ

No closing CTA.

## Services (Roadshows) — `templates-source/services-roadshows.php`

1. SQCC Hero
2. SQCC Stat Strip
3. SQCC Two-Column Feature (the proposition)
4. SQCC Quote
5. SQCC Region Table (defaults already match — no copy needed)
6. SQCC Steps (4-step model)
7. SQCC Card Grid (columns: 4 — scope of work)
8. SQCC Two-Column Feature (Phuket 9 case study)
9. SQCC Stat Strip (case-study outcomes)
10. SQCC Info Table (columns: 2 — guest list)
11. SQCC Bio (Dr. Manjarekar)
12. SQCC Info Table (columns: 3 — engagement models)
13. SQCC FAQ

No closing CTA.

## Insights — `templates-source/insights.php`

1. SQCC Hero
2. SQCC Market Pulse (defaults already match the current figures — no
   copy needed, just check the "as at" date is still current)
3. SQCC Insights Grid — mode: **Featured article only**
4. SQCC Insights Grid — mode: **Filter chips + article grid**
5. SQCC Insights Grid — mode: **Press & announcements list**
6. Two-column container: left = SQCC Contact Info, right = Elementor's
   native **Form** widget (Name / Email / Which market / Message —
   [verify] the exact field setup against your Elementor version)
7. SQCC Newsletter Bar (defaults already match — no copy needed)

No closing CTA. Note: articles are ordinary WordPress **Posts** (Insights
isn't a separate admin menu — see CONTENT-CHECKLIST.md), Phuket 9 pricing
lives in the **Phuket 9 Projects** menu, and market-pulse figures are
editable directly in that widget's panel — the Insights Grid widgets just
need the right **Mode** selected, nothing to paste in.

## Home — `templates-source/home.php`

1. SQCC Hero (search bar: on)
2. SQCC Two-Column Feature — **Media type: Video**, paste the video URL
   from the PHP file
3. SQCC Stat Strip
4. SQCC Two-Column Feature — checklist style: **Plain grid**, badge text set
5. SQCC Card Grid (columns: 3, real PNG icons — upload the 4 icon images
   from Media Library if not already there)
6. SQCC Two-Column Feature — checklist style: **Bordered rows**
7. SQCC Two-Column Feature (Phuket 9 teaser)
8. SQCC Two-Column Feature (Roadshows teaser)
9. SQCC Promo Collage (4 tiles: large, tile 2, tile 3, wide)
10. SQCC Quote
11. SQCC Two-Column Feature (Insights teaser)

No closing CTA.

## Contact — `templates-source/contact.php`

1. SQCC Hero
2. Two-column container: left = SQCC Contact Info + an **HTML** widget
   (the embedded Google Map iframe — copy the `<iframe>` string from the
   PHP file directly, it needs no API key); right = Elementor's native
   **Form** widget

No closing CTA.
