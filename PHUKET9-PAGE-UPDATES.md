# Phuket 9 page — what to update, image-wise and data-wise

**Decision:** the live Phuket 9 page keeps `phuket9.png`'s own design.
This document is the change list for updating *that* page's content in
place — not a description of `templates-source/phuket9.php` (which is now
a reference copy only; see the note at the top of that file).

Every figure below was reconciled against the client's actual Google
Drive documents (5 projects' "Sale conditions" PDFs + Wekata3's live
per-unit price list), not the generic `SQCC Website Content.docx` figures
`phuket9.png` was drafted from. Where they disagree, the PDF wins — that
was the original brief ("update it and use actual project pdfs").

---

## Images

### Wekata 3 — real photography exists, use it
7 real photos of this specific project were supplied in the client's
Google Drive (`Agents Phuket9/English/2. Phuket9 Off-plan projects/
WEkata3/Photo/`) and are already bundled in the plugin at
`assets/images/phuket9/wekata3/`:

| File | Use for |
|---|---|
| `general-plan.jpeg` | Site plan / project overview image |
| `interior-2.jpeg` … `interior-6.jpeg` (5 photos) | Interior/unit shots |
| `exterior-13.jpg` | Building exterior |

Wherever the live page currently shows a generic/stock image for Wekata 3,
replace it with one of these.

### Rawayana, Phenomenon, Wekaron, Hightone — no real photography exists
The supplied Google Drive folder contains **only PDF documents** for these
4 projects (sale conditions / payment terms) — no photos of any kind.
Whatever images the live page currently shows for these projects are
already generic/stock and there is nothing in the supplied material to
replace them with. **Action needed from the client**: supply real
photography for these 4 projects, or confirm the stock images stay as
placeholders for now.

### Leadership / Roadshows imagery (if used on this page)
Not applicable to Phuket 9 specifically, but flagged here for completeness
since it came up in the same review: no roadshow event photography or a
real headshot for Dr. Manjarekar exists in the supplied material either.

---

## Data — per project

Each project's **payment schedule**, **fees**, and **rental programme**
differ from each other, and from what the docx/`phuket9.png` show as one
generic set of numbers for all five. Below: what the page currently shows
(generic) → what it should show (from the actual PDF), per project.

### Rawayana Beachfront Village (Rawai Beach)
Source: `Rawayana North & South Terms of payment.docx` (see note at the
bottom on which of the two "Rawayana" PDFs this is).

| Item | Generic figure (docx/page) | Correct figure (PDF) |
|---|---|---|
| Registration fee | "1.25%–4%" flat | **1.25%** (leasehold) / **2.25%** (freehold) |
| Sinking fund | not itemised | **500 THB per sq m**, one-time |
| Electricity meter | "USD 150" combined w/ water | **10,000 THB**, one-time |
| Water meter | "USD 150" combined w/ electricity | **5,000 THB**, one-time |
| Common area fee | "USD 20/sq m annual" | **60 THB/sq m/month** |
| Freehold premium | not mentioned | **+350,000 THB** |
| Rental programme | generic "Rental pool +10% annually" | **Rental Pool, 60/40 gross** — 40% to owner, 60% to management |
| Payment schedule | not itemised | Reservation 100,000 THB → 30% within 30 days → 20% ×3 (every 6 months) → 10% on registration (within 2028) |

### Phenomenon (Kata Beach)
Source: `Phenomenon Sale conditions.pdf` (also the source that clarified
the 60/40 rental-pool split language used above).

| Item | Generic figure | Correct figure (PDF) |
|---|---|---|
| Registration / meters / common area / freehold | same generic figures as above | **identical structure to Rawayana above** — 1.25%/2.25% registration, 500 THB/sq m sinking fund, 10,000+5,000 THB meters, 60 THB/sq m/month common area, +350,000 THB freehold |
| Rental programme | generic "+10% annually" | **Rental Pool, 60/40 gross revenue split** — 40% to owner, 60% to management company (covers all operating costs) |
| Payment schedule | not itemised | Same schedule as Rawayana above |
| Unit pricing | — | **Only Studio and 1-bedroom pricing exists in the supplied documents.** The presentation references more unit types, but no full stock list was supplied — page should say "from USD 153,000" and not imply a complete price list until the client provides one |

### Wekata 3 (Boutique Condo, Kata)
Source: `Wekata3 Terms of payment.docx` + `Wekata3 Pricelist.xlsx`
(live per-unit sheet, dated **01/08/2026**).

| Item | Generic figure | Correct figure (PDF) |
|---|---|---|
| Registration / meters / common area / freehold | same generic figures | Same structure as Rawayana/Phenomenon above |
| Rental programme | generic "+10% annually" | **Rental Pool, 60/40 gross income** |
| Payment schedule | not itemised | Same schedule as Rawayana above |
| Unit pricing | one "from" price per unit type | **Cross-checked against the live per-unit price list** — the 2-bed private pool (฿16,654,000, 87.1 sq m) and 2-bed pool access (฿12,067,000, 52.61 sq m) prices in the docx match an actual current unit exactly. But the price list shows **many units already marked SOLD**, and prices for the same unit type vary by floor/building — treat "from" prices as needing a fresh check against the price list before publishing, since it updates periodically (last seen 01/08/2026) |

### Wekaron (Seaview Hotel & Residence, Karon)
Source: `WEKARON Sale conditions.pdf`.

| Item | Generic figure | Correct figure (PDF) |
|---|---|---|
| Registration / sinking fund / meters / common area / freehold | same generic figures | Same structure as above (1.25%/2.25%, 500 THB/sq m, 10,000+5,000 THB, 60 THB/sq m/month, +350,000 THB) |
| Rental programme | generic "+10% annually" | **Rental Pool, 40/60 gross income** — management retains 40%, **owner receives 60%** (the best owner split of the five projects — note the split order is reversed vs. the other condo projects) |
| Payment schedule | not itemised | **Different from the other 4 projects**: Reservation 100,000 THB → 30% within 30 days → 20% ×3 **every 4 months** (not 6) → 10% on registration **within 2027** (not 2028) — Wekaron is further along in construction |
| Unit pricing | — | **Only Building C pricing exists in the supplied documents** (2 unit types). The presentation references 166 total apartments including studios "from USD 117,000," but no full stock list was supplied. Per the docx's own note: the page should say *"Building C availability shown — contact us for the full stock list"* until the complete pricing is provided |

### Hightone (Karon Seaview Villas & Garden)
Source: `Hightone Villas Sale conditions.pdf`. **This project (and
Rawayana Villas below) is structurally different from the other 4 — it's
villas on leasehold land, not a condominium.**

| Item | Generic figure | Correct figure (PDF) |
|---|---|---|
| Registration fee | "1.25%–4%" | **Flat 2%** (not the 1.25/2.25% split the condo projects use) |
| Sinking fund | not itemised | **None** — not charged on this project |
| Electricity meter | "USD 150" combined | **30,000 THB**, one-time (vs. 10,000 THB for condos) |
| Water meter | "USD 150" combined | **5,000 THB**, one-time |
| Common area fee | "USD 20/sq m annual" | **Flat 5,000 THB/month, regardless of unit size** — not calculated per square metre at all |
| Freehold premium | not mentioned | **None** — villas are leasehold, the freehold premium line doesn't apply |
| Rental programme | generic "Rental pool +10% annually" | **Not a rental pool at all** — this project runs an **"After-Sales Property Management Service"** instead, with no stated revenue split. Do not show a rental-pool percentage for this project |
| Payment schedule | not itemised | Reservation **200,000 THB** (double the condo projects) → 30% within 30 days → 15% ×2 (every 6 months) → 20% on registration (within 2028) |

---

## Data — portfolio-wide sections (not project-specific)

`phuket9.png` has at least two sections that show **one generic set of
figures for all five projects** — these need to change to reflect that the
real terms vary by project (condo vs. villa especially):

- **"Pick your return, not just your unit"** (three rows: capital growth,
  fixed-return programme, rental pool) — the rental-pool row in particular
  shouldn't show one flat percentage; it varies 40/60 to 60/40 by project,
  and the two villa projects don't run a rental pool at all. Recommend
  changing this section to point to each project's own terms rather than
  quoting one number.
- **"Exactly what you pay, and when"** (ownership/costs/taxes table) —
  registration fee, meters, and common-area fee all differ between the
  4 condo projects and the 2 villa projects (see the per-project tables
  above). Recommend the same fix: either show the condo figures with a
  clear "villas differ, see below" note, or split into two small tables.

---

## One thing to confirm with the client before publishing

Two different "Rawayana" payment-term PDFs exist in the Google Drive
folder: **"Rawayana Villas Terms of payment.docx"** and **"Rawayana North
& South Terms of payment.docx."** This document used the **North & South**
sheet for the Rawayana Beachfront Village project above, since that's the
matching condominium product described in the docx/`phuket9.png` copy.
The **Villas** sheet (flat 2% registration, no freehold premium, 200,000
THB reservation — i.e. the villa fee structure, not the condo one) likely
belongs to a separate, resale-only "Rawayana Villas" listing that sits
under a different folder in Drive ("1. Phuket9 Ready projects"). Worth a
quick confirmation with the client that this project mapping is correct
before publishing any of the Rawayana figures above.
