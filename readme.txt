=== Free PDF to Flipbook ===
Contributors: OnoDev77
Tags: flipbook, pdf viewer, pdf flipbook, brochure, catalog
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 2.1.12
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Convert PDFs into interactive flipbooks inside WordPress. Ideal for catalogs, brochures, magazines, menus, eBooks and documents.

== Description ==

Free PDF to Flipbook converts PDF documents into interactive, page-turning flipbooks on your WordPress website. Publish digital magazines, catalogs, brochures, portfolios, menus, eBooks and other PDF documents with a simple shortcode.

Upload a PDF or select an existing one from the WordPress Media Library, customize the viewer, then embed the flipbook in a post or page. The plugin uses bundled PDF.js and Turn.js libraries and does not require an external PDF conversion service.

= Main Features =

* Convert existing PDF documents into interactive, page-turning flipbooks.
* Upload a PDF or choose a file from the WordPress Media Library.
* Embed a flipbook in WordPress pages and posts with a shortcode.
* Responsive viewer for desktop, tablets and phones.
* Single-page and double-page layouts, with automatic mobile orientation adjustments.
* Page-turn animation, navigation arrows, zoom, drag and page counter.
* Fullscreen viewing on supported browsers (the button is hidden on iPhone Safari).
* Choose background colors and navigation arrow styles.
* Manage multiple flipbooks, copy shortcodes and preview them in the WordPress dashboard.
* Display multiple flipbooks on the same page.
* Customize viewer labels and messages in English, Italian, Spanish, French, German and Portuguese.
* All PDF rendering uses JavaScript libraries bundled with the plugin; no external conversion API is needed.

= Sell Flipbook (Optional) =

Sell Flipbook is an **optional** feature for publishers who want to offer a limited reading preview alongside their existing payment or membership setup. It is not required for creating and displaying flipbooks.

* Free and PRO: set how many pages visitors can read in the flipbook before the end-of-preview message appears.
* PRO: add links for purchasing a single issue, an annual subscription or a member-area page containing the full issue.
* Payment processing, subscriptions, customer accounts and access to a protected full-issue page are handled by your chosen WordPress membership or payment plugin, not by Free PDF to Flipbook.

= PRO Features =

* Remove the Free PDF to Flipbook watermark or display your own logo.
* Use image backgrounds and customize navigation arrow colors.
* Access additional page navigation controls.
* Enable the plugin's advanced clickable PDF hyperlink options.
* Configure Sell Flipbook purchase, subscription and member-area links.

= Getting Started =

1. Open **PDF TO FLIPBOOK** in your WordPress dashboard.
2. Upload a PDF or select one from the Media Library.
3. Copy the generated shortcode.
4. Paste it into a page or post and publish.
5. Optionally adjust its appearance or configure Sell Flipbook.

= Shortcode =

Use the shortcode generated in the plugin dashboard, for example:

`[fptf-flipbook pdf="https://yoursite.com/file.pdf"]`

You can insert it in posts, pages or shortcode-compatible page builders.

== Installation ==

1. Upload the plugin ZIP file via Plugins > Add New > Upload Plugin
2. Activate the plugin
3. Open the PDF TO FLIPBOOK menu in your WordPress dashboard
4. Upload a PDF or select one from the Media Library
5. Copy the generated shortcode
6. Paste the shortcode into any page or post

== Frequently Asked Questions ==

= How do I add a flipbook to a page? =

Upload your PDF from the plugin admin page, copy the generated shortcode and paste it into any WordPress page or post.

= Can I use a PDF from the Media Library? =

Yes. You can upload a new PDF from your computer or select an existing PDF from the WordPress Media Library.

= Can I add more than one flipbook on the same page? =

Yes. The plugin supports multiple flipbooks on the same page or post.

= Does it work on mobile devices? =

Yes. Flipbooks are responsive and mobile-friendly. On mobile devices, the plugin automatically uses single-page view for better readability.

= Can I choose single-page or double-page mode? =

Yes. You can choose the desktop view mode from the plugin admin area. Mobile view remains single-page automatically.

= Are links inside the PDF clickable? =

Yes. PDF hyperlinks are automatically detected. Internal page links and external URLs can be opened directly from the flipbook.

= Does the plugin use external services or APIs? =

No. PDF rendering happens locally in your WordPress site using bundled JavaScript libraries.

= Can I customize the flipbook background? =

Yes. The free version supports solid color backgrounds. Premium users can also use image backgrounds.

= Can I remove the watermark? =

The free version displays the Free PDF to Flipbook watermark. Premium users can remove it or replace it with a custom logo.

= Does it work with page builders? =

Yes. You can use the shortcode with most page builders that support WordPress shortcodes.

= What does Sell Flipbook do? =

When available, the plugin creates a shortened PDF automatically; otherwise it uses the original PDF and limits page turning in the viewer with JavaScript. An end-of-preview message appears after the free pages. It is optional and available in both Free and PRO; PRO users can configure payment and member-area links. It does not collect payments or automatically grant access after checkout.

= Does the page limit protect the full PDF from downloading? =

If server-side PDF processing is available, the public viewer uses a shortened PDF. Otherwise, it shows the selected free pages using JavaScript.

== Screenshots ==

1. Flipbook embedded on a WordPress page
2. Admin page with PDF upload options
3. Flipbook list with shortcode and display settings
4. Custom background color
5. Mobile responsive view
6. Premium branding options
7. Optional Sell Flipbook settings and preview message
8. Customize Texts settings

== Changelog ==

= 2.1.12 =
* Sell Flipbook works on hosts without Imagick or PDF conversion support: falls back automatically to JavaScript page limits.
* Always saves Sell Flipbook settings, without requiring the server to generate a separate preview PDF.
* Simplified the settings screen by removing the technical preview-generation notice.

= 2.1.11 =
* Sell Flipbook creates a separate shortened PDF from the source PDF when supported by the server (Imagick with PDF support).
* Public previews use only the shortened PDF. If preview generation fails, the viewer does not fall back to the original PDF.
* Removed the long Sell Flipbook warning from the introductory readme section.

= 2.1.10 =
* Updated WordPress compatibility metadata and documentation.
* Reorganized the plugin description around PDF-to-flipbook creation; clarified optional Sell Flipbook features and the Free/PRO distinction.
* Clarified the original PDF access requirements for Sell Flipbook.


= 2.1.9 =
* Renamed and moved Sell Flipbook action, added selling status indicator, and repaired cover thumbnails with WordPress image metadata and PDF.js fallback.

= 2.1.8 =
* Renamed full issue link setting to Member Area URL for Full Issue.
* Display end-of-preview message and payment links inside fullscreen; restore position on exit.


= 2.1.7 =
* Simplified Sell This Flipbook settings and removed obsolete PDF-generation labels.
* Clarified the flipbook selection button and refreshed asset versions.
* Preserved existing navigation and public page limit behavior.


= 2.1.6 =
* Simplified Sell This Flipbook: preview shows only the first N pages of the original PDF; no second PDF or Imagick required.
* Existing purchase and subscription links remain PRO-only.
* Note: preview is a visual limit; publicly accessible PDF URLs are not secured.


= 2.1.5 =
* Rename Free Preview administration to Sell This Flipbook and simplify troubleshooting labels.
* Clarify unavailable-preview messages for visitors and administrators.

= 2.1.4 =
* Free Preview settings moved to a separate screen; admin Preview now respects the page limit and shortened PDF.

= 2.1.3 =
* Fixed admin menu registration order: parent dashboard opens correctly and Customize Texts uses the proper WordPress admin URL.


= 2.1.2 =
* Added Customize Texts for Free and PRO: six languages, editable viewer labels and preview messages, per-language reset, safe WordPress option storage.
* Connected dynamic fullscreen, loading, PRO link tooltip, page jump and preview CTA to shared text settings.


= 2.1.1 =
* Added optional PRO Full Issue Page URL linking preview readers to a separately protected full issue page. No automatic payment verification or redirect is performed.


= 2.1.0 =
* Free Preview mode for Free and PRO. Optional automatic preview PDF generation with Imagick support.
* PRO-only issue purchase and annual subscription links in the end-of-preview panel.
* Preview-only PDF is served to anonymous visitors (never silently falls back to original).


= 2.0.1 =
* Fixed iPhone zoom exit: a second double-tap now explicitly resets zoom even when Safari does not dispatch a dblclick after touch panning.
* Preserved one-finger zoom panning, desktop drag, mobile orientation and fullscreen behavior.


= 2.0 =
* Version 2.0 release, including the fullscreen, responsive orientation, PDF link positioning, and mobile zoom/panning enhancements introduced in the 1.9.x series.
* No functional changes to the 1.9.10 implementation.


= 1.9.10 =
* Fixed mobile touch panning while zoomed: prevent the surrounding WordPress page from scrolling when dragging within the enlarged flipbook.
* Normal page scrolling remains enabled outside the flipbook and when zoom is off.
* Improved touch target handling and refreshed JavaScript/CSS asset versions.

= 1.9.9 =
* Fixed one-finger panning of zoomed flipbook pages on iOS and Android; touches no longer trigger page turning while dragging a zoomed page.
* Preserved double-tap zoom and existing desktop mouse dragging.

= 1.9.8 =
* Fix iPhone orientation changes: single page in portrait and double page in landscape.
* Synchronize Turn.js display and size to prevent empty right-hand pages or squeezed spreads after rotation.
* Hide fullscreen button on iPhone where fullscreen for arbitrary HTML elements is unreliable.

= 1.9.7 =
* Fix link hotspot alignment in fullscreen and during page turns: attach PDF annotation hotspots to a dedicated canvas-sized transparent overlay and use normalized percentage coordinates.
* Keep the 1.9.5 fullscreen page-size behavior and premium/free link actions unchanged.

= 1.9.6 =
* Fix link hotspots misaligned in fullscreen: calculate their positions from normalized PDF annotation coordinates and the actual fitted canvas, including centering offsets.
* Reposition links on every resize and when links are loaded asynchronously, without changing fullscreen sizing or turn navigation.

= 1.9.5 =
* Fix fullscreen page resize: use Turn.js public size API, recalculate PDF canvases after fullscreen layout, and keep link overlays aligned.
* Reapply fullscreen dimensions after transitions and prevent stale cached scripts.


= 1.9.4 =
* Fix fullscreen pages staying at embedded size: TurnV5 initializes via data().opts/data().done, not data('turn'); resize now executes correctly.
* Retain proportional fit by viewport width and height, and update versioned JS/CSS URLs to avoid stale assets.

= 1.9.3 =
* Use actual fullscreen viewport dimensions instead of the embedded post container width, so the magazine fills the available screen while preserving page proportions.
* Force the inner container to expand in fullscreen, including themes with max-width constraints.
* Move Exit fullscreen to the top-right, away from the Premium pagination controls at the bottom-right.
* Keep the embedded layout unchanged.


= 1.9.2 =
* Fit fullscreen pages to both available width and height, preventing cropped lower content.
* Keep a stable reference page for all resizing, avoiding inconsistent page scaling during page turns.
* Refit all pages, including those temporarily detached by Turn.js, on fullscreen enter/exit.
* Preserve original embedded flipbook layout and fullscreen button placement.

= 1.9.1 =
* Moved the fullscreen button below the flipbook in a dedicated row, avoiding overlap with Premium page controls and branding.
* Kept the fullscreen exit control visible inside the fullscreen viewport.

= 1.9 =
* Added a built-in fullscreen toggle to each flipbook (Free and Premium).
* Added localized fullscreen labels and automatic fullscreen state updates.


= 1.8 =

* Preview in admin interface
* Fix minor bugs

= 1.7 =

* Improved admin interface
* Added upload from computer and Media Library selection
* Added cleaner flipbook management table
* Added background color customization
* Added desktop single-page / double-page mode option
* Added automatic single-page mode on mobile
* Added navigation arrow style selection
* Added improved page counter and quick page jump design
* Added support for multiple flipbooks on the same page
* Improved PDF rendering for non-standard PDF sizes
* Improved clickable PDF link detection
* Improved watermark visibility
* Added Premium options for custom logo, image background, watermark removal and arrow color customization
* Fixed layout issues on first and last pages
* Fixed link positioning when multiple flipbooks are used on the same page

= 1.6 =

* Added clickable PDF links support
* Improved rendering accuracy
* UI improvements

= 1.4 =

* Added upload from Media Library

= 1.3 =

* Performance optimizations

= 1.2 =

* Added custom post type support

= 1.1 =

* Added shadow gradient

= 1.0 =

* Initial release

== Upgrade Notice ==

= 2.1.10 =

Documentation and WordPress compatibility metadata update. No change to flipbook rendering or plugin settings.


= 1.7 =

Major admin and frontend improvements. Added background customization, desktop page mode settings, multiple flipbooks per page, improved PDF links, better mobile behavior and Premium branding options.

== Plugin Sources ==

This plugin uses the following open-source libraries:

1. PDF.js - Apache 2.0
https://github.com/mozilla/pdf.js

Included files: js/pdf.js, js/pdf.worker.js

2. Turn.js - GPL
https://www.turnjs.com/

Included file: js/turnV5.js

All libraries are bundled with the plugin and used according to their licenses.


