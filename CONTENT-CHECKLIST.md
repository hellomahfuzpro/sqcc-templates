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

## Before you touch anything

1. Install **Elementor** and **Elementor Pro** on the site if not already active.
2. Install this plugin (Plugins → Add New → Upload → the release zip), activate it.
   Activation seeds the 5 Phuket 9 project posts and the 16 Insights posts
   (13 articles + 3 draft press releases) — check **Phuket 9 Projects** and
   **Insights** in the admin menu to confirm.
3. Go to **SQCC Templates** in the admin menu and Generate each of the 6 pages.
   Each lands as a **draft** — review in the Elementor editor before publishing.

## [load-bearing] — the page will look broken without these

- **Elementor Pro Form widget fields**: the field schema in
  `templates-source/insights.php` and `templates-source/contact.php` (Name /
  Email / Which market / Message) was written against Elementor Pro's
  documented form-field structure but **not verified against your installed
  version** — there was no live WordPress site available while building this.
  Open both forms in the editor after generating; if fields don't show up
  correctly, delete and rebuild them in the editor (2 minutes) rather than
  debugging the JSON.
- **`email_to` on both forms** is set to `sunil@sqccproperties.com` as a
  placeholder. Confirm the real inbox or CRM endpoint before launch — this
  was flagged as unresolved in the Insights mockup's own pre-launch notes too.
- **Home page hero/section images**: the revised Home template
  (`templates-source/home.php`) leaves several image slots empty (`0`) so
  they render as labelled gradient placeholders — these should reuse the
  actual photos already on the live homepage (`current-home.png`) when you
  merge this draft in, rather than being left as placeholders.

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
- **Insights bylines**: every seeded article is attributed to "SQCC Research
  Desk" (the mockup's own placeholder). The mockup's editor note explicitly
  flags this — named authors "perform materially better for trust and
  search." Replace before publishing.
- **Insights press releases** were seeded as **drafts**, not published —
  they need sign-off (date, quotes, figures) per the mockup's own
  pre-launch checklist. The media-contact block currently says
  `[NAME REQUIRED]` — fill in before publishing any of the three.
- **Market Pulse figures** ("as at 4 August 2026") are the mockup's last
  snapshot, editable directly in the widget's panel. Set a recurring
  reminder to refresh them — the docx is explicit that stale figures here
  are worse than no widget at all.

## [assumption] — decisions made without an explicit brief; flag to the client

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

## Images still on free-licensed stock (Unsplash), not real photography

Real Wekata3 photography (from Drive) is used throughout the Phuket 9 page
and its teasers. Everything below is a placeholder pending real photos from
the client:

- Rawayana Beachfront Village, Phenomenon, Wekaron, Hightone — no photos
  exist in the supplied Drive folder for these 4 projects at all (only
  sale-conditions PDFs). Every image on their pricing panels is stock.
- All UAE/Investment developer profile images (Samana, Sobha, DAMAC — BNW
  has no image at all, not even stock, since none felt genuinely
  representative — add one).
- The Roadshows page's hero/venue imagery and case-study image.
- The leadership bio photo for Dr. Sunil V. Manjarekar (currently a generic
  stock portrait — replace with his real headshot before this goes live;
  publishing a stock photo under a named person's bio is the one item on
  this list that should not ship as-is even temporarily).

## GitHub releases (done for v0.1.0)

Plugin Update Checker is vendored, the public repo is live at
[github.com/hellomahfuzpro/sqcc-templates](https://github.com/hellomahfuzpro/sqcc-templates),
and `v0.1.0` is tagged with a plugin-root zip attached as a release asset —
that's the exact zip used for the first (manual) install. For every release
after this one: bump `Version:` in `sqcc-templates.php`, commit, tag
`vX.Y.Z`, and attach a fresh `git archive` zip to a new GitHub release —
sites already running v0.1.0 will pick it up automatically under
Plugins → Update.
