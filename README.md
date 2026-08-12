# SQCC Page Templates

Elementor widgets, structured Phuket 9 / Insights content, and
ready-to-publish page templates for [SQCC Properties](https://sqccproperties.com).
The active theme's header/footer are left untouched — this plugin only
adds page content.

## Requirements

- WordPress
- Elementor + **Elementor Pro** (native Form widget, Template Library)

## Install

Plugins → Add New → Upload Plugin → select the release zip → Activate.
Activation seeds the 5 Phuket 9 project posts and the Insights articles/press
releases.

## Use

Go to **SQCC Templates** in the admin menu, hit **Generate** on a page, review
the draft in the Elementor editor, then **Publish**.

See [`CONTENT-CHECKLIST.md`](CONTENT-CHECKLIST.md) for what still needs a
human decision before launch — placeholder images, unverified form fields,
the reconciled Phuket 9 pricing data, and a few assumptions made without an
explicit content brief.

## Updates

This plugin updates itself from this repository's [Releases](../../releases)
via [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker),
vendored in `lib/`. To ship a new version: bump `Version:` in
`sqcc-templates.php`, commit, tag `vX.Y.Z`, and attach a plugin-root zip to
the GitHub release.
