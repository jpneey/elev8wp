# elev8

Starter theme for client sites. It has:

- Bootstrap 5.3, compiled from Sass
- PHP template routing
- a header and footer that editors change in the Site Editor
- content blocks built with Secure Custom Fields (SCF)

## Requirements

- WordPress 6.6+ (built and tested on 7.2)
- PHP 8.1+
- Plugin: **Secure Custom Fields**. Every theme block needs it; the admin shows a notice if it's inactive.
- Node 20+ (only for building assets)

## Setup

```sh
cd wp-content/themes/elev8
npm install
npm run build
```

Then activate the theme in **Appearance → Themes**.

`.npmrc` contains `include=dev`, so `npm install` still installs the build tools on machines where `NODE_ENV=production` is set. Without it, npm skips dev dependencies there and installs nothing.

## Commands

| Command | What it does |
|---|---|
| `npm run build` | Production build: clears the old output, then compiles compressed CSS and minified JS with source maps. |
| `npm run watch` | Rebuilds CSS and JS whenever you save. |
| `npm run dev` | `watch`, plus BrowserSync live reload through `http://site.local`. Use another site with `BS_PROXY=http://other.local npm run dev`. |
| `npm run theme-json` | Regenerates `theme.json`'s design tokens from the Sass variables. `build` and `watch` already run it. See [Styles](#styles). |
| `npm run theme-json:check` | Fails if `theme.json` is out of date with the Sass variables. For CI or a pre-commit hook. |
| `npm run block:new -- <slug> "<Title>"` | Creates a new block. See [Blocks](#blocks). |
| `npm run clean` | Deletes the build output. |

The built files in `dist/` and `blocks/*/style.css` are committed, so a deploy doesn't need Node. Rebuild before you commit. Source maps are git-ignored.

## Folder structure

```
style.css, theme.json         Theme header; editor palette, font sizes, spacing, widths
functions.php                 Include list only — code lives in inc/
index.php, singular.php       Template routers (see below)
404.php, comments.php, searchform.php
header.php, footer.php        <head>, and the wrappers around the block header/footer
parts/header.html             Block template parts (editable in the Site Editor)
parts/footer.html
page-templates/               "Wide" and "No title" page templates
template-parts/
  archive/                    archive.php, archive-search.php, archive-{post_type}.php
  single/                     single.php, single-post.php, single-page.php, single-{post_type}.php
  partials/                   page header, content wrapper, cards, review card, no results
inc/                          setup, asset loading, cleanup, header/footer parts, template tags,
                              SCF settings, blocks, post types, reviews
blocks/<slug>/                One folder per block
acf-json/                     SCF field groups, as JSON
src/scss/                     Sass (see Styles)
src/js/                       main.js (front end), editor.js (block editor)
scripts/                      Build helpers and the block scaffolder
```

## Template routing

The theme routes templates the same way Echo does: two routers that load template-parts by post type.

- **`index.php`** handles every listing: blog, archives, search, no results. It loads `template-parts/archive/archive-{post_type}.php`, or `archive.php` if that doesn't exist. Search pages use `archive-search.php`.
- **`singular.php`** handles posts, pages and custom post types. It loads `template-parts/single/single-{post_type}.php`, or `single.php` if that doesn't exist.

To change the layout for a post type, add the matching file. You don't need to touch the routers.

**Page templates** in `page-templates/` reuse `single-page.php` with different settings, so they don't duplicate markup:

- **No title:** hides the page header. Use it with a Hero block, which contains the page's H1.
- **Wide:** content blocks use the wide width (1320px) instead of the content width (760px).

## Header and footer

`parts/header.html` and `parts/footer.html` are block template parts. Editors change them in **Appearance → Patterns → Template Parts** in WordPress. Everything else in the theme stays PHP.

- **Saving in the Site Editor stores a copy in the database, and that copy overrides the file.** To keep the theme files current, copy the edited markup back into `parts/*.html`. To go back to the file version, use **Reset** in the Site Editor.
- **The Site Logo block shows the site name until a logo is uploaded**, so a new site never has an empty header (`inc/block-parts.php`).
- **The footer copyright year updates itself.** Template parts don't run shortcodes, so the copyright paragraph uses a block binding instead: source `elev8/site`, with keys `copyright`, `year` and `name`.
- **The header is rendered before `wp_head()`**, so its layout CSS lands in `<head>` and the header doesn't flash unstyled on load.
- **Style the header and footer through `.site-header__bar` and `.site-footer__main`**, the parts' own classes. The `<header>`/`<footer>` wrappers only exist on the front end, so styles on them don't show in the Site Editor.

## Styles

- **Bootstrap variables:** `src/scss/_variables.scss` holds the brand colours, fonts, breakpoints and component settings.
- **Bootstrap components:** `src/scss/_bootstrap.scss` imports them one by one. Comment out the ones a site doesn't use to shrink the CSS.
- **`theme.json`** sets the colours, fonts, font sizes and spacing the editor offers. Its design tokens are generated from the Sass variables (see below), so edit the Sass, not `theme.json`.
- **Site-wide styles:** `src/scss/base/` (WordPress classes, layout, typography, shared block styles) and `src/scss/components/` (header, footer, review card).
- **Editor-only fixes:** `src/scss/editor.scss`. The editor already loads `main.css`, so blocks preview with the front-end styles.

### theme.json is generated from the Sass

`_variables.scss` is the single source for brand values. `npm run theme-json` (also run by `build` and `watch`) works in three steps:

1. Compiles `src/scss/theme-json.scss`, which maps Sass variables to `theme.json` settings.
2. Reads the computed values. Derived values such as `$spacer * 1.5` or `$font-size-base * 1.25` resolve exactly as Bootstrap computes them.
3. Writes them into `theme.json`.

| `theme.json` key | Comes from |
|---|---|
| `settings.color.palette` | `$primary`, `$secondary`, `$dark`, `$light`, `$white`, `$success`, `$warning`, `$danger` |
| `settings.typography.fontFamilies` | `$font-family-sans-serif` ("Body"); `$headings-font-family` ("Heading") when it isn't `null` |
| `settings.typography.fontSizes` | `$font-size-sm`, `$font-size-base`, `$lead-font-size`, `$h4-font-size` … `$h1-font-size` |
| `settings.spacing.spacingSizes` | `$spacers` (step 0 skipped) |
| `settings.layout` | `$content-width`; the `xxl` value of `$container-max-widths` |
| `styles.spacing.padding` (left/right) | half of `$container-padding-x`, matching `.container` |
| `styles.elements.button` | `$border-radius`, `$btn-padding-y`, `$btn-padding-x`, `$font-size-base`, `$btn-line-height` |

- **What changes and what doesn't:** only those keys are rewritten. Everything else in `theme.json` (which editor features are on or off, template parts, per-block settings) is edited by hand and left alone.
- **Changing what's generated:** to add a colour to the editor, rename a slug, or include another value, edit `src/scss/theme-json.scss`. Each rule there is one setting and each custom property is one entry.
- **Editor labels** come from the slug: `primary` becomes "Primary", `h2` becomes "Heading 2".
- **Content width:** `$content_width` in `inc/setup.php` reads `layout.contentSize` from `theme.json`, so `$content-width` controls that too.
- **Slugs are permanent once a site has content.** Pages store colour, font-size and spacing slugs (e.g. `has-primary-background-color`), so renaming or removing one on a live site leaves that content unstyled. Changing a slug's value is always safe.

**Sass is pinned to 1.x on purpose.** Bootstrap 5.3 still uses `@import` and colour functions that Dart Sass 2 removed, so it won't compile on Sass 2. The `@import` deprecation warning is silenced in `package.json`. Lift the pin when moving to Bootstrap 6.

**JavaScript:** `src/js/main.js` imports only the Bootstrap plugins the site uses (collapse, dropdown, modal, offcanvas, tooltip) and exposes them as `window.bootstrap`. Add or remove imports to match `_bootstrap.scss`.

## Blocks

| Block | Fields | Editable text inside the block |
|---|---|---|
| Hero | image behind or beside, height, image darkness | H1, intro, buttons |
| Text and image | image, left/right, image shape, vertical alignment | heading, text, buttons |
| Call to action | centred or split layout, boxed | heading, text, buttons |
| Cards | columns, card style, image shape, repeater of cards | intro |
| FAQs | repeater of questions, open first, structured data | intro |
| Reviews | latest or chosen, minimum rating, grid or slider, columns, average rating | intro |

### How a block is built

```
blocks/<slug>/
  block.json     Name (acf/<slug>), supports, default attributes, "acf" settings
  render.php     The block's template
  style.scss     Compiled to style.css; loads only on pages that use the block
acf-json/group_elev8_<slug>.json   The block's fields
```

- **Fields and text are split.** SCF fields hold settings and media. Headings, text and buttons are editable blocks inside the block, so editors type straight onto the page.
- **Colour, spacing, alignment and anchor use WordPress's own block controls**, limited to the `theme.json` palette and spacing scale. They are not SCF fields.
- **Each block is a full-width `<section>` with a Bootstrap `.container` inside**, so block content lines up with the header and footer.

### Helpers for `render.php` (`inc/blocks.php`)

| Helper | Use |
|---|---|
| `elev8_block_attrs( $block, $classes, $extra )` | Attributes for the outer element. Handles the front end and the editor preview. |
| `elev8_inner_blocks( $template, $allowed, $class )` | Prints the editable inner-block area. |
| `elev8_block_placeholder( $is_preview, $message )` | A prompt shown only in the editor when the block has no content yet. |
| `elev8_ratio_style( $ratio )` | The `aspect-ratio` style for an image-shape field. |
| `elev8_color_classes( $block )` | For blocks that put their colour on an inner element (see the CTA block). |

### Adding a block

```sh
npm run block:new -- team-grid "Team grid"
```

1. The command creates the block folder and an empty field group already linked to the block.
2. Add fields in **Custom Fields → Field Groups → "Block: Team grid"**. Saving writes them to `acf-json/`.
3. Write `render.php` and `style.scss`, using `blocks/text-image` as the reference.
4. Run `npm run build`.

### Field groups

Field groups live in `acf-json/` and load from there, so they're in version control.

- **New environments:** groups that differ from the database show under **Sync available**. They work without syncing; sync them only if you want to edit them in the admin.
- **The SCF admin menu only appears in local and development environments**, based on `WP_ENVIRONMENT_TYPE`. Change fields locally and deploy them, never on the live site.

### Core blocks

`elev8_allowed_blocks()` in `inc/blocks.php` hides some core blocks from the inserter. These are widget-type blocks and layouts the theme blocks already cover. Edit the list per project. The Site Editor keeps every block, because the header and footer need blocks such as Navigation.

## Reviews

Reviews are a post type (`elev8_review`), managed under **Reviews** in the admin and shown with the Reviews block.

- **Not public:** reviews have no pages of their own.
- **Name and photo:** the title is the reviewer's name and the featured image is their photo.
- **Fields:** rating, review date, review text, role or company, source, link to the original.
- **Saving sets the post date from the review date**, so reviews sort by when they were written.
- **The average-rating line** ("4.6 out of 5 from 7 reviews") is cached until a review changes.
- **Reusable card:** `get_template_part( 'template-parts/partials/review-card', null, array( 'review' => elev8_get_review( $id ) ) )`.
- **No Review structured data, on purpose:** search engines ignore ratings a business publishes about itself on its own site.

## Translations

The text domain is `elev8`, loaded from `languages/`. To generate the template:

```sh
wp i18n make-pot . languages/elev8.pot --exclude=node_modules,dist
```

## Starting a client site

1. Copy the theme and rename it. Change `style.css`, the `elev8` text domain, and the `elev8_` / `ELEV8_` prefixes.
2. Set the brand in `src/scss/_variables.scss`. `npm run build` carries it into `theme.json`.
3. Trim `_bootstrap.scss` and `src/js/main.js` to the components the site uses.
4. Adjust `parts/header.html` and `parts/footer.html`: logo, menu, contact details.
5. Build the site's blocks with `npm run block:new`.
6. Replace `screenshot.png` (1200×900).
