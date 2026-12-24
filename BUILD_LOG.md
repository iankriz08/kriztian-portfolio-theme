## Selected case study review | Local staging

- Corrected the same TCPI white bands on the homepage, category and related cards using the original tablet and phone captures over the existing studio artwork. The layers scale together on hover and focus. The original files and Featured Image assignment remain intact.
- Final pass: 60 page/viewport checks across the homepage, Business Websites, ESB, TCPI and MINC in Chrome and WebKit at the six widths below. The first WebKit run navigated away during CF7 initialization; the rerun waited for the schema response (HTTP 200) before navigation. Local HTTP still limits speculative HTTPS prefetch in WebKit.
- Local mobile Lighthouse before/after the thumbnail fix: performance 99/98, accessibility 100/100, best practices 100/100, SEO 69/69 (staging noindex), LCP 2.1s/2.4s and CLS 0/0. Single runs, not production measurements.
- The empty white bands were present in the exported TCPI device mockups. Used the existing unpadded Media Library screen captures for the case study cover, device previews and lightbox, plus the full homepage proposal. No source files, homepage thumbnails or post records were replaced.
- Moved ESB's presentation beside the brief and labeled both original campaign boards from their artwork. Added a packaging cover and direct navigation to all three MINC concepts, retaining all 19 gallery images. No new role, outcome or performance claims.
- Passed 36 local page checks (ESB, TCPI, MINC in Chrome and WebKit at 320, 390, 768, 1024, 1440 and 1920px). Verified image decoding, overflow, statuses, concept navigation and lightbox keyboard controls. Checked TCPI zoom sources at 390 and 1440px. PHP lint, JS syntax and diff whitespace checks passed. No production deployment.

## Staging portfolio consistency

- Shared the approved homepage title and 27 named tools with the resume. KFB Digital Solutions is listed as current work without guessed dates or responsibilities. Regenerated the two-page PDF from the print stylesheet and verified its extracted reading order against the page.
- Preserved ESB first and the Client work, Proposal and Concept labels. Selected case studies use each project's existing problem/goal or short brief, role and solution. Empty fields stay hidden. An outcome requires the explicit ACF confirmation flag. No project copy or results were invented.
- Motion remains empty and unlinked on staging. Motion projects accept an optional Media Library MP4/WebM with controls and attachment description. Playback with approved footage is pending.
- Local Chrome and WebKit: home, resume and three selected projects at 320, 390, 768, 1024, 1440 and 1920 px. No horizontal overflow. Verified reduced motion, keyboard tool navigation, gallery open/close, mobile previews and local CF7 validation/mail capture.
- Local Lighthouse mobile 13.4.1 before/after this pass: Performance 95/95, Accessibility 100/100, Best Practices 100/100, SEO 69/69 (intentional staging noindex); LCP 2.9s/2.9s, CLS 0/0. No production changes.

## Live chat paused | 2026-12-16

- Removed the staging chat launcher, Messenger fallback, widget loader and reserved footer spacing. Tawk.to workspace, conversations and regular contact links remain intact.

## Embedded Tawk.to chat | 2026-12-16

- Staging only. Replaced the Messenger shortcut with a keyboard-accessible launcher that loads the portfolio Tawk.to widget on demand. Messenger remains available if the script fails, times out or JavaScript is disabled. No production deployment or WordPress plugin changes.
- Customized the greeting, two quick replies and blue accent. Verified a labeled staging test from the on-page composer reached the Kriztian Beltran operator inbox, then ended the test conversation. Verified minimizing, reopening and narrow, tablet and desktop layouts. Adjusted the inset chat panel for narrow windows. Mobile push notifications and offline delivery were not tested.

## Messenger shortcut | 2026-12-16

- Added a floating Messenger link to the shared portfolio footer on staging. Uses the existing nomadkriztian handle and an inline SVG, without a chat SDK or tracking script. The standalone resume stays unchanged.
- Verified keyboard activation opens Messenger, including sign-in when logged out. No message sent. Checked placement and overflow at 320, 390, 820, 1024 and 1440px, mobile navigation, form focus, archive, category and project links. Footer PHP lint passed.

## Apparel expansion and hero orbit QA | 2026-12-16

- Staging only: added Apo View Hotel 70th Anniversary, Black & Gold Hospitality Uniforms, Youth Ablaze and Til Death. Ten apparel/merchandise projects; 41 distinct projects overall. Added 26 WebP mockups and details, including the ACTS reverse and MINC tote in use. Adjusted three-view and grouped gallery alignment.
- Replaced interrupted border arcs with two closed SVG tracks and moving gradient highlights. Centered 10s and 14s transform loops; decorative, non-interactive and stationary under reduced motion. Original portrait and previews untouched.
- Verified both loop boundaries, reviewed a 30s recording, tested Selected Work, reduced motion and overflow at 320/390/768/820/912/1024/1280/1440/1920px. Mobile homepage Lighthouse 95 performance, 100 accessibility, 100 best practices, 69 SEO (intentional noindex), LCP 2.9s, CLS 0.
- Portfolio audit: 150 page/viewport checks (390, 820, 1440px), 173 distinct lightbox images, no reported failures. Both modified PHP templates passed lint.
- Generated studio and lifestyle presentations are visualizations, not manufacturing evidence. Small print details cannot be independently certified against production artwork. No verified hoodie or polo sources added. Publication permissions remain unverified. WordPress records, media and QA artifacts stay local; no production changes.

## Portfolio library review | 2026-12-16

- Local staging only. Matched all 454 inventory entries across the accessible Drive folders. Imported six distinct projects: Dominick Bruns Memorial Fund, Modern Property Search, CE Corporate Style Guide, SYNC Property Preview, Dealmaking Insights 2025 and Fight for Your Right. Six projects per creative category, plus one NestBalance project listed in two software categories.
- Reworked MINC as 18 individual views across three directions; improved nine notebook, pen and drinkware renders. Added ACTS, Radical Faith, Serve One Another and Good Habits lifestyle visualizations. Archived four flat source references and their derivatives outside the staging web root.
- Prepared device frames, identity applications, campaign displays, folded UniWatch and booklet/flyer mockups. Corrected ESB print attribution. New responsive adaptations are labeled concepts. Preserved approved homepage art and interactions.
- Responsive previews use smaller sources and original images on zoom. Verified Work, eight categories and 37 projects at 390, 820 and 1440px (138 checks), 151 distinct lightbox URLs, related links, device switchers and PHP syntax. Mobile Lighthouse: Work 97, MINC 95; accessibility and best practices 100, CLS zero. Noindex retained.
- Private QA artifacts, media, original sources and database checkpoint remain local, not in the theme repository. Existing source resolution limits detail in some MINC close-ups. Independent client publication permissions were not established. No production deployment.

## Tools & Technologies | 2026-12-16

- Revision: removed auto-scrolling, duplicated logos and pause control. Smaller static logos fit 1 row on desktop, 2 on tablet and 3 on phones. Verified 12 widths from 320 to 1920px without overflow, hover zoom, tap and all 27 keyboard labels.

- Added the 27 requested tools between Core Expertise and Why Work With Me. Names and SVG basenames are maintained in template-parts/tools.php. Local marks from SVGL (https://svgl.app/) and Simple Icons (Wix and Squarespace, https://simpleicons.org/), optimized with SVGO. Monochrome variants use white for dark backgrounds. The supplied list is the source for inclusion, not a certification or subscription claim.
- Verified the loop seam and no page overflow at 320/390/768/820/912/1024/1280/1440/1920px, hover/pause, all 27 keyboard labels, touch swipe and tap, reduced motion and manual pause. Chrome axe scan: no violations. PHP and JavaScript syntax checks passed.
- Local mobile Lighthouse before/after: performance 95/99, accessibility 100/100, best practices 100/100, CLS 0/0. No logo requests on initial mobile load in final trace. No production deployment.

## Recruiter resume and banner | 2026-12-16

- Staging only. Published local WordPress page /resume/ (slug resume, page 327). Its theme template loads the original light-compatible logo and independent print/screen CSS. Homepage View Résumé opens HTML, with a separate download action.
- Source: December 16 Outsourced Original Layout DOCX from email, without the duplicate (1) filename suffix. Included summary, all four roles and eleven duties, skills, TCPI and education. Used the portfolio contact address and omitted personal contact details. Exported the matching two-page selectable-text PDF.
- Added CSS-only moving grid, ambient lighting, two orbits and staggered text entrance with reduced-motion support. Preserved the portrait and included the already approved three thumbnail assets and card styling unchanged from the working copy. Verified matching asset checksums.
- Both pages passed 320/390/430/768/820/912/1024/1280/1440/1920px overflow checks. Verified homepage CTA, exact downloaded PDF bytes, text extraction on both pages, keyboard-accessible links, all internal destinations and no browser errors. Automated axe scans returned no violations, 41 PHP files linted. LinkedIn blocked automated URL verification (999); retained supplied address. No production or main changes.

## Portfolio V3 recruiter review | 2026-12-16

- Staging only: staging/portfolio-v3-recruiter from 9d564d0. Isolated local WordPress copy, separate database, uploads and build, no indexing and no outbound inquiry email. No production deployment.
- Preserved KB logo, portrait, four testimonials, WordPress project archives, software work and galleries. Added recruiter headline, redacted one-page resume, selected proposal/concept/client campaign links (ESB social, not Herb DC), six 4:3 WebP category illustrations, expertise, process, contact and metadata refinements.
- Checked 43 routes including the expected 404 at 390, 820 and 1440px. Homepage and three selections also checked at 320, 375, 414, 430, 768, 912, 1024, 1280 and 1920px. 165 checks: expected status, one H1, no horizontal overflow or broken sourced images. PHP lint and diff checks clean.
- Verified internal fragment targets, keyboard menu, PDF response, device selector, zoom, keyboard navigation, touch swipe, Escape and focus return. Reduced-motion suppresses theme effects. Form validation and isolated mail capture passed. No automated WCAG A/AA violations detected on homepage or three selected projects.
- Local Lighthouse performance/accessibility/best practices: mobile simulated 95/100/100 (LCP 3.0s, above 2.5s goal), mobile DevTools throttled 100/100/100 (0.8s), desktop 100/100/100 (0.6s). CLS 0. SEO 69 with noindex, 100 for isolated indexable-equivalent homepage.
- Review limitations: local lab results, not field measurements. No new rights clearance inferred from existing public work; reuse restricted to current portfolio material for local review. Category art is illustrative, not additional client work. No live delivery test.

## V3 production | 2026-12-16

- Deployed theme 3.0.0 at 440bcb7 to https://kriztianbeltran.com/. WordPress confirmed 123 staged assets and 30 creative entries. NestBalance retained. Migration tool deactivated.
- Public checks: 516 route/width combinations, 63 viewer entry points, 132 original preview URLs, 43 automated accessibility scans. Actual inquiry verified in Gmail inbox.
- Lighthouse medians: mobile 99 / 1.824 s LCP, desktop 100 / 0.586 s LCP. CLS and TBT zero. [Full results and limitations](DEPLOYMENT-V3.md).

## V3 staging | 2026-12-16

- Dark-only header and navigation, larger branding, direct hero preload, reduced-motion-aware atmosphere. Retained V2 history.
- Six approved 4:3 covers match 769232e. Dynamic software grouping, overview-first device tabs, collection captions, lightbox across tabs and inquiry CTA.
- LocalWP: 30 creative projects plus NestBalance, 123 new WebP assets. Chrome tested 43 routes including a deliberate 404 at 12 widths, 63 lightbox entry points, invalid form, menu and Back. CMS API checks covered publish/draft, category, ACF, thumbnail, caption, alt and gallery order/removal/clear. Temporary entries removed.
- Live measurements recorded separately after deployment.

# Build Log

## 2026-12-15: Production release 1002dc4 live

- Activated the approved theme on HTTPS after a successful selective import, live preview and actual Contact Form 7 inquiry receipt in the intended inbox. Kept existing SMTP settings, Divi, recovery copies and the staging rehearsal. Removed the temporary importer. Site-specific spam controls and Yoast defaults run separately from the theme.
- Verified all 27 original media hashes, four project featured images, eight category assignments, ACF data including remapped media and defaults, and the ESB and MINC lightbox order (7 and 9 images respectively). Tested keyboard navigation and close.
- Public QA: 17 routes returned 200, one H1 each, no horizontal overflow at 390, 430, 768, 820, 912, 1024, 1280, 1440 and 1920 pixels. Mobile menu and header targets checked. HTTP redirected to HTTPS. Verified canonical links and project and category sitemap entries in the sitemap index.
- Managed cache refreshed on activation: fresh gateway responses followed by Cloudflare HIT on all 17 routes with the new theme and no Divi theme URLs or LocalWP hostname. No separate manual global purge confirmed.
- Production homepage Lighthouse 12.8.2 mobile lab run: performance 99, accessibility 100, best practices 100, SEO 100. LCP 1.9 s, CLS 0, TBT 0 ms. These are lab results, not field measurements.

## 2026-12-15: Migration rehearsal, production cutover blocked

- Restored the pre-upgrade production backup in isolated MySQL. Verified ZIP integrity, 68 tables, core content table checks and original attachment paths. Kept the restore database separate from the rehearsal. A second hosted backup before the WordPress 7.2 schema update was not independently restored.
- Rehearsed theme 1002dc4 on a local WordPress 7.0 / PHP 8.2 copy using restored data. Imported 27 media files, eight categories, four portfolio projects, seven case study sections, privacy notice and inquiry form. Remapped attachment IDs; testimonials ship in the theme.
- Tested 17 routes at nine widths from 390 through 1920 pixels. HTTP 200, one H1 per route and no horizontal overflow. Tested local spam filter controls and portfolio Yoast description fallbacks separately from the release theme.
- Production WordPress 7.2 / PHP 8.3: activated ACF Free and Contact Form 7. SMTP test reached the inbox; this does not verify the portfolio inquiry form. Existing Divi homepage returned HTTPS 200.
- WordPress confirmed the 1002dc4 theme installed inactive; its stylesheet returned HTTPS 200. The authenticated browser session reset during plugin upload. Production content import and spam/SEO support installation remain pending. Keep Divi active until the packages are verified, a fresh checkpoint exists and the new form, spam filter, routing, media, metadata and responsive layouts pass on production. Public portfolio Lighthouse pending.

## 2026-12-15: Local release candidate, not deployed

- Checkpoint 6098013 preserved tested admin galleries and case studies. Added populated category discovery, ordering and homepage exclusion, six-card cap, archive CTA, metadata, privacy link, 404, light palette, contact fallback, WebP hero and corrected asset dimensions.
- Local WordPress only: original MINC proposal PDF (import ZIP unavailable) converted to ten WebP boards, three directions in one concept. Added TCPI proposal and NestBalance prototype; retained ESB including Herb DC and Pizza Boli’s. Drafted five sample entries and default WordPress starter content. No mobile category without verified app material.
- Chrome: 12 widths from 320 to 2560 on nine routes including the expected 404. Local crawl: 15 pages and 34 image URLs, no failures. Tested menu, invalid CF7 response, light preference, gallery keyboard, focus restoration and touch. Automated axe checks on home, archive and MINC in both palettes. Not a full manual accessibility audit.
- Local HTTP Lighthouse mobile sample: Performance 98, Accessibility 100, Best Practices 79, SEO 100; LCP 2.3 s, CLS 0. HTTPS and HTTP redirect checks failed locally. No field INP or production score.
- Private LocalWP backups outside the web root. Live site still Divi. Production hosting, staging, restore rehearsal, authenticated mail, spam controls, delivery and public cutover unverified. Do not deploy from Git alone.

## 2026-12-15: Portfolio responsive and editor QA

- Follow-up in signed-in WP Admin: dragged the first Project Gallery thumbnail to third, saved the draft and reloaded. Confirmed Print, Mobile, Social order. Clicked Clear Gallery, saved and reloaded again: zero thumbnails, no native gallery meta, all three media attachments intact. Trashed the temporary draft.

- Checked 390, 430, 768, 820, 1024, 1280, 1440 and 1920px: 40 browser layout checks passed for the live single category, simulated 2/3/6-card categories using archive cards, and /work/. Checked columns, centering, bounds, row separation, footer clearance and media height. Tested PHP class selection separately with 1/2/3/6 results.
- Fixed gallery sorting within rows and reset the reused media selection. Restored draggable saved sections, duplicate thumbnail previews, and JSON escaping for quotes, Unicode and line breaks.
- WordPress PHP save hooks: temporary draft with existing attachments passed reload, reorder, removal and clear checks across all seven layouts. Draft removed. Browser controls passed eight isolated checks with simulated media selection.
- Signed-in WP Admin: fixed gallery picker initialization by resetting selection after choosing images. Verified three gallery thumbnails and two builder sections with quoted, multiline captions after draft save/reload. Confirmed removal persisted via WordPress metadata (two images and one section remaining). Moved the temporary editor draft to Trash. Drag and clear were tested separately via isolated controls and save hooks, not by hand in the signed-in editor. No published content or frontend design changes.

## 2026-07-10: Work Category Single and Two Result Grid Polish

### Files Changed

- `taxonomy-work_category.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### Summary

- Added dynamic Work Category archive grid behavior for exactly one, exactly two, and three-or-more project states.
- Preserved CPT, taxonomy registration, project queries, project order, card template data, archive URLs, homepage, and `/work/` archive behavior.

### Dynamic Count Logic

- Updated the taxonomy template to use the query `found_posts` count.
- Exactly one project receives `portfolio-grid--single-result`.
- Exactly two projects receive `portfolio-grid--two-results`.
- Three or more projects use the normal `portfolio-grid` behavior.
- No admin action or hardcoded project count is required when projects are added.

### Visual Refinements

- One-result category pages keep the card centered with a controlled max width.
- Single-result card media now uses a landscape `16 / 10` treatment with a desktop max-height cap of `28.75rem`.
- Two-result category pages use a centered two-column desktop grid with equal card widths.
- Two-result grids stack to one column under the existing mobile breakpoint.
- Category-only vertical spacing between the hero/back link and project grid was tightened without affecting `/work/`.

### Verification Performed

- PHP syntax check passed for `taxonomy-work_category.php`.
- `git diff --check` passed.
- LocalWP page checks could not complete from the shell because `kriztianbeltran-local.local` returned curl HTTP code `000` / connection failure at test time.

### Manual Test Steps

- For a category with 1 project, confirm the card is centered, controlled in width, and the image no longer dominates the page.
- For a category with 2 projects, confirm the grid is centered as two equal desktop columns and stacks on mobile.
- For a category with 3 or more projects, confirm the normal archive grid returns to three desktop columns, two tablet columns, and one mobile column.
- Confirm `/work/` archive cards remain unchanged.

## 2026-07-10: Case Study Content Overflow and Hierarchy Fix

### Files Changed

- `single-portfolio_project.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### Root Cause Found

- The Goal/Solution area uses a two-column CSS grid whose children inherited normal stretch behavior and did not explicitly define safe shrink/wrap behavior for the grid items and text descendants.
- Combined with the wider case study canvas and `.portfolio-single__article { overflow-x: clip; }`, any oversized child text width could appear clipped instead of naturally wrapping.
- Goal and Solution also appeared taller than necessary because grid items stretched to the row height by default.

### Fixes Applied

- Added scoped width safety to `.portfolio-single__case-editorial` and `.portfolio-single__case-pair`:
  - `width: 100%`
  - `max-width: 100%`
  - `min-width: 0`
  - natural `height: auto` / `min-height: 0` for Goal and Solution cards.
- Updated `.portfolio-single__case-pair` to use `align-items: start` so Goal and Solution cards follow their content height instead of stretching into large empty cards.
- Preserved the desktop two-column Goal/Solution layout, with a scoped stack at narrower widths.
- Added wrapping safeguards for case editorial headings and paragraphs:
  - `overflow-wrap: break-word`
  - `white-space: normal`
  - `word-break: normal`
- Kept full project copy visible; no clipping, ellipsis, line clamp, fixed height, or hidden overflow workaround was used.

### Hierarchy Changes

- Updated Challenge eyebrow from `The Challenge` to `The Problem`.
- Kept Challenge heading as `The Challenge`.
- Updated Outcome eyebrow from `Outcome` to `Result`.
- Updated Outcome heading to `The Outcome`.
- Preserved all saved project field content and semantic heading levels.

### Regression Notes

- Did not change modular Case Study Sections, Selected Work layouts, lightbox logic, Project Gallery fallback, Project Details, Related Projects, final CTA, archives, homepage, navigation, admin builders, CPT, taxonomy, ACF fields, or saved project data.
- Previous scale and Selected Work polish remains intact.

### Verification Performed

- PHP syntax check passed for `single-portfolio_project.php`.
- `git diff --check` passed.
- `stylelint` was not available in the shell environment for CSS validation.
- LocalWP page checks could not complete from the shell because `kriztianbeltran-local.local` returned curl HTTP code `000` / connection failure at test time.

## 2026-07-10: Final Portfolio Scale and Balance Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### Summary

- Performed a CSS-only scale and balance pass on single portfolio case study pages and one-project Work Category archive pages.
- Did not change backend architecture, saved meta, image assignments, section order, lightbox logic, CPT, taxonomy, ACF fields, navigation, homepage, project data, or admin builders.

### Case Study Refinements

- Slightly widened the single case study content canvas while keeping text blocks constrained by their existing max-widths.
- Tightened the spacing between the single project hero and Project Details by reducing the top padding of the content wrap.
- Increased Selected Work visual scale so Before / After, Desktop + Mobile, campaign boards, and featured visuals have more room on desktop.
- Preserved `object-fit: contain` for presentation boards, campaign assets, print collateral, and desktop/mobile visuals.
- Adjusted Desktop + Mobile sections toward a wider desktop visual and narrower centered mobile visual.
- Increased modular section title, description, and image label readability without changing global site typography.
- Improved Project Details value line-height while preserving compact density.

### One-Project Category Refinements

- Kept `.portfolio-grid--single-result` centered with controlled width.
- Reduced single-result card media dominance with a controlled `16 / 10` media ratio and max-height cap.
- Tightened Work Category page hero and project-section spacing without affecting `/work/` archive cards or multi-project category grids.

### Verification Performed

- `git diff --check` passed.
- No PHP files were changed in this pass, so PHP syntax lint was not required.
- LocalWP page checks could not complete from the shell because `kriztianbeltran-local.local` returned curl HTTP code `000` / connection failure at test time.

## 2026-07-10: Case Study Selected Work and Single Category Polish

### Files Changed

- `single-portfolio_project.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### Summary

- Polished modular Selected Work sections on single portfolio case studies without changing the backend architecture, saved meta structure, lightbox behavior, CPT, taxonomy, ACF fields, or project content.
- Refined one-project Work Category archive layout so a single card is centered and controlled instead of feeling oversized or stranded.

### Selected Work Polish

- Kept one subtle outer Selected Work container.
- Reduced nested-card heaviness by removing panel backgrounds and borders from individual modular sections.
- Added subtle dividers and better spacing between modular sections.
- Strengthened modular section title hierarchy while keeping descriptions compact, muted, and readable.
- Reduced internal padding so the visual artwork becomes the dominant element.
- Added default visual labels for Before / After sections when the editor leaves the first two item labels blank.
- Styled Before / After labels as compact blue-accent pills.
- Adjusted Desktop + Mobile layout to use a wider desktop visual and narrower centered mobile visual.
- Preserved `object-fit: contain` for presentation layouts so boards, campaign assets, print collateral, and device presentations are not cropped.
- Constrained Featured Visual first images with a controlled desktop max-width for tall artwork while keeping small screens fluid.

### Work Category Archive Polish

- Reduced Work Category hero vertical spacing only on taxonomy archive pages.
- Tightened the Back to all work link spacing and the gap before the project grid.
- Centered `.portfolio-grid--single-result` and limited it to a controlled max width.
- Preserved normal multi-project grid behavior and `/work/` archive cards.

### Verification Performed

- PHP syntax check passed for `single-portfolio_project.php`.
- `git diff --check` passed.
- LocalWP page checks could not complete from the shell because `kriztianbeltran-local.local` returned curl HTTP code `000` / connection failure at test time.
- No backend, admin builder, saved content, project data, homepage, navigation, or lightbox JavaScript changes were made in this polish pass.

## 2026-07-10: Native Modular Case Study Sections

### Files Changed

- `inc/portfolio.php`
- `inc/enqueue.php`
- `single-portfolio_project.php`
- `assets/css/main.css`
- `assets/js/case-study.js`
- `assets/js/admin-case-study-sections.js`
- `assets/css/admin-case-study-sections.css`
- `BUILD_LOG.md`

### Summary

- Added a native WordPress `Case Study Sections` meta box for `portfolio_project` posts.
- Stores modular case study section data under `_case_study_sections`.
- Does not depend on ACF Pro and keeps the native `_project_gallery_ids` gallery as a backward-compatible fallback.
- Preserved the existing Project Gallery meta box, Featured Image behavior, Project Hero Image behavior, CPT, taxonomy, and ACF field groups other than the removed Pro-only gallery field.

### Admin Section Builder

- Supports adding, duplicating, removing, collapsing, and drag-reordering sections.
- Supports these layouts: Before / After, Desktop + Mobile, Featured Visual, Two-Column Grid, Three-Column Grid, Thumbnail Gallery, and Full-Width Image.
- Each section supports title, short description, layout selection, and ordered image items.
- Image items support native Media Library multi-select, thumbnail previews, labels, captions, drag-reordering, and removal.
- Save flow includes nonce verification, capability checks, autosave/revision protection, attachment validation, and sanitized section data.

### Frontend Rendering

- Single portfolio pages now load visual work in this priority order:
  - native `_case_study_sections` modular sections,
  - native `_project_gallery_ids` Project Gallery fallback,
  - legacy ACF `project_gallery` fallback.
- Modular sections render after Overview and before The Challenge.
- Empty or invalid section data renders no empty gallery area.
- Images use WordPress responsive image output, alt text fallback, lazy loading below the first section image, and `decoding="async"`.

### Lightbox Upgrade

- Upgraded `case-study.js` into one shared ordered carousel across modular sections and fallback galleries.
- Added previous/next controls, close button, image counter, optional label/caption display, Escape close, ArrowLeft/ArrowRight navigation, overlay close, focus trap, focus return, swipe navigation, and wraparound navigation.
- No external lightbox library or jQuery dependency was added.

### QA Checklist

- Confirm Case Study Sections meta box appears on portfolio project edit screens.
- Confirm Add Images opens the native WordPress Media Library and allows multiple images.
- Confirm image thumbnails remain visible after saving and reloading.
- Confirm section and image ordering persists after Update.
- Confirm removing an image or section persists after Update.
- Confirm frontend renders `_case_study_sections` before falling back to `_project_gallery_ids`.
- Confirm legacy ACF `project_gallery` remains a final fallback only.
- Confirm no empty Selected Work or Project Gallery section renders when no valid images exist.
- Confirm carousel lightbox supports keyboard, click, focus, and swipe controls.

### Verification Performed

- PHP syntax checks passed with LocalWP PHP for:
  - `inc/portfolio.php`
  - `inc/enqueue.php`
  - `single-portfolio_project.php`
  - `taxonomy-work_category.php`
- JavaScript syntax checks passed for:
  - `assets/js/case-study.js`
  - `assets/js/admin-case-study-sections.js`
  - `assets/js/admin-project-gallery.js`
- `git diff --check` passed.
- LocalWP browser smoke checks could not complete from the shell because `kriztianbeltran-local.local` returned curl HTTP code `000` / connection failure at test time.

### Manual Admin Test Steps

1. Open a portfolio project in WordPress Admin.
2. Confirm the `Case Study Sections` meta box appears below the project editor fields.
3. Click `Add Section`, enter a title/description, choose a layout, then click `Add Images`.
4. Select multiple images from the Media Library and confirm thumbnails appear.
5. Add labels/captions, drag images into a new order, duplicate/collapse/reorder a section, then click Update.
6. Reload the editor and confirm section order, image order, labels, and captions persist.
7. View the single project page and confirm Selected Work renders before The Challenge.
8. Click gallery images and confirm the lightbox supports Previous, Next, Close, Escape, arrow keys, swipe, counter, labels, and captions.

## 2026-07-10: Native Portfolio Project Gallery Meta Box

### Files Changed

- `inc/portfolio.php`
- `inc/enqueue.php`
- `single-portfolio_project.php`
- `assets/js/admin-project-gallery.js`
- `assets/css/admin-project-gallery.css`
- `BUILD_LOG.md`

### Summary

- Replaced the unusable ACF Pro-only `project_gallery` gallery field with a native WordPress media meta box.
- Kept all other ACF fields unchanged.
- Preserved the existing frontend editorial gallery, captions, lightbox, responsive image behavior, and featured/standard case study behavior.

### Admin Gallery System

- Added a native `Project Gallery` meta box for `portfolio_project` posts.
- Stores ordered attachment IDs under `_project_gallery_ids`.
- Admin UI includes:
  - `Add Images` button.
  - native WordPress Media Library multi-select.
  - image thumbnail preview grid.
  - drag-and-drop reordering.
  - per-image Remove controls.
  - Clear Gallery control.
- Added nonce verification, capability check, autosave/revision protection, and attachment ID sanitization.
- Enqueues `wp_enqueue_media()` and the gallery admin assets only on portfolio project edit screens.

### Frontend Gallery Loading

- Single portfolio pages now load gallery IDs in this order:
  - native `_project_gallery_ids` meta first,
  - legacy ACF `project_gallery` data as fallback.
- Gallery values are normalized into ordered attachment IDs before rendering.
- Empty galleries still render no empty gallery section.

### QA Checklist

- Confirm Project Gallery no longer depends on ACF Pro.
- Confirm Add Images opens the native Media Library in WP Admin.
- Confirm multiple images can be selected.
- Confirm thumbnails appear in the meta box after selection.
- Confirm drag-and-drop ordering updates the hidden ordered ID list.
- Confirm Remove and Clear Gallery update the hidden ordered ID list.
- Confirm saved gallery IDs persist after Update/reload.
- Confirm frontend gallery renders in saved order.
- Confirm no gallery produces no empty gallery section.
- Confirm standard showcase projects remain safe.

## 2026-07-10: Featured Portfolio Case Study System

### Files Changed

- `inc/portfolio.php`
- `inc/enqueue.php`
- `single-portfolio_project.php`
- `taxonomy-work_category.php`
- `assets/css/main.css`
- `assets/js/case-study.js`
- `BUILD_LOG.md`

### Summary

- Upgraded the single portfolio template into a featured case study foundation while keeping standard showcase projects safe.
- Preserved the existing CPT, taxonomy, archive cards, category cards, navigation, homepage sections, and project data.
- Kept Featured Image as the archive/category card thumbnail source.
- Kept Project Hero Image as the preferred single-project presentation image, with Featured Image fallback.

### ACF Field Updated

- Updated the existing `project_gallery` ACF gallery field to match the final case-study requirement:
  - Return format: Image ID.
  - Preview size: Medium.
  - Library: All.
  - Minimum: 0.
  - Maximum: 20.
- Existing project fields were preserved.

### Featured vs Standard Behavior

- Uses `case_study_level` to determine layout:
  - `featured_case_study` renders the premium editorial case study layout.
  - `standard_showcase` and missing values render safely with the simpler standard flow.
- Featured case study hero now supports:
  - two-column desktop layout,
  - text-first mobile stacking,
  - category pills,
  - optional origin badge,
  - Project Hero Image with Featured Image fallback.
- Project title rendering uses non-breaking hyphens for display to reduce awkward hyphen line breaks without changing saved project titles.

### Gallery Logic

- Renders `project_gallery` after Overview only when images exist.
- Gallery order follows ACF/Media Library order.
- Editorial gallery pattern:
  - images 1, 4, 7, etc. render wide,
  - intervening images render in a two-column responsive grid.
- Gallery images use WordPress responsive image output with `large` size, `srcset`, `sizes`, lazy loading below the first image, and `decoding="async"`.
- Captions render only when attachment captions exist.
- No empty gallery section renders when no gallery images are returned.

### Accessibility Work

- Added a lightweight accessible gallery lightbox:
  - gallery image links are keyboard focusable,
  - close button is visible and labelled,
  - Escape closes the lightbox,
  - clicking the overlay closes it,
  - focus returns to the triggering gallery link,
  - background scroll is disabled while open.
- Main hero image is not lightbox-enabled.
- Gallery image alt text uses attachment alt text with project title fallback.
- CTA and gallery links keep visible focus treatment.

### Performance Considerations

- No external lightbox library was added.
- No jQuery dependency was added.
- `assets/js/case-study.js` is enqueued only on single portfolio project pages.
- Gallery and hero images use native WordPress responsive image helpers.
- No autoplay animation or heavy effects were added.

### Category Archive Polish

- Work category pages with exactly one project now add `portfolio-grid--single-result`.
- One-card categories use a controlled max-width layout instead of a tiny card in an empty 3-column grid.
- Multi-project category archives keep the normal responsive project grid.

### QA Checklist

- Confirmed `/work/` renders portfolio cards and does not load `case-study.js`.
- Confirmed `/work-category/landing-pages/` renders `portfolio-grid--single-result` for its one-project category.
- Confirmed `/work/conversion-landing-page-concept/` renders as a featured case study.
- Confirmed the ESB featured case study renders Project Details, The Challenge, Related Projects, and the final CTA.
- Confirmed the ESB page currently does not output a gallery section because the page response does not return gallery images.
- Confirmed a standard showcase project renders without the featured hero class.
- Confirmed related projects render and exclude the current project by query configuration.
- Confirmed no PHP syntax errors in:
  - `inc/portfolio.php`
  - `inc/enqueue.php`
  - `single-portfolio_project.php`
  - `taxonomy-work_category.php`
- Confirmed `git diff --check` passes.
- Confirmed no PHP fatal, warning, or parse error text appears in checked LocalWP page responses.

## 2026-07-10: Modern Portfolio Case Study System Foundation

### Files Changed

- `inc/portfolio.php`
- `single-portfolio_project.php`
- `BUILD_LOG.md`

### What Was Updated

- Added new ACF local fields to the existing Portfolio Project Details field group:
  - `project_hero_image`
  - `project_origin`
  - `project_industry`
  - `case_study_level`
- Kept all existing portfolio fields, including `thumbnail_label`.
- Kept the WordPress Featured Image as the archive/category card thumbnail source.
- Updated the single portfolio project image logic:
  - Uses `project_hero_image` first when available.
  - Falls back safely to the WordPress Featured Image when the project hero image is empty.
  - Skips the image block safely when neither image exists.
  - Uses attachment alt text when available and falls back to the project title.
- Updated Project Details output to optionally include:
  - Origin
  - Industry
- Kept `case_study_level` backend-only for now to avoid cluttering the detail UI.
- Kept Problem, Goal, Solution, Outcome cards and the CTA section unchanged.

### Verification Performed

- Confirmed `/work/` renders with six portfolio cards.
- Confirmed `/work-category/landing-pages/` renders with one portfolio card.
- Confirmed one single project page renders the featured image fallback and Project Details.
- Confirmed `/work/` and category cards still use the WordPress Featured Image as the card thumbnail.
- Confirmed Project Details do not show empty Origin or Industry fields on existing sample content.
- Confirmed no PHP fatal, warning, or parse error text appears in the checked LocalWP page responses.
- Confirmed no portfolio CPT registration slug/name, Work Category taxonomy slug/name, existing ACF field names, project content, WordPress admin content, Contact Form 7, Header navigation, Footer navigation, homepage layout, archive layout, category layout, WordPress core, plugins, database, or uploads were modified.

### Notes

- `php` is not available on the shell path, so PHP linting could not be run.
- LocalWP page responses were verified with local HTTP checks.
- Headless responsive browser QA could not be completed because the installed Playwright package is missing its browser executable. The existing responsive CSS paths were left intact.

## 2026-07-10: Header Navigation URL Fix for Portfolio Pages

### Files Changed

- `header.php`
- `footer.php`
- `assets/js/main.js`
- `BUILD_LOG.md`

### What Was Updated

- Converted header navigation from same-page anchors to multi-page-safe WordPress URLs.
- Updated `Work` to link to `home_url( '/work/' )`.
- Updated homepage section links to use anchored homepage URLs:
  - `/#solutions`
  - `/#process`
  - `/#testimonials`
  - `/#contact`
- Updated the header `Start a Project` CTA to use `home_url( '/#contact' )`.
- Updated footer navigation with the same safe destination pattern where it previously used same-page anchors.
- Kept portfolio context logic so `Work` remains active on:
  - portfolio archive pages
  - work category pages
  - single portfolio project pages
- Updated homepage scrollspy logic so it can read section targets from full URLs via the hash, while also supporting the `Work` link through `data-section-target="work"`.
- Kept non-homepage pages safe by letting scrollspy stop when the homepage sections are not present.

### Verification Performed

- Confirmed `header.php` now uses `home_url( '/work/' )` for `Work`.
- Confirmed `header.php` now uses `home_url( '/#solutions' )`, `home_url( '/#process' )`, `home_url( '/#testimonials' )`, and `home_url( '/#contact' )` for homepage section links.
- Confirmed the header CTA now uses `home_url( '/#contact' )`.
- Confirmed footer navigation now uses safe portfolio/homepage URLs instead of broken same-page anchors.
- Confirmed scrollspy no longer depends on `href^="#"` and can resolve full anchored URLs from `link.hash`.
- Confirmed no homepage section IDs, portfolio CPT registration, taxonomy registration, ACF field groups, project content, WordPress admin content, Contact Form 7, homepage layouts, portfolio layouts, WordPress core, plugins, database, or uploads were modified.

### Notes

- LocalWP was not reachable from the shell during this pass, so live page fetch verification could not be completed in the terminal.
- The fix was verified by inspecting the rendered-template source paths and JavaScript logic.

## 2026-07-10: Portfolio Card Label Cleanup

### Files Changed

- `template-parts/portfolio-card.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Simplified portfolio card meta output so frontend cards display only the main Work Category label.
- Removed the visible Thumbnail Label / project label output from portfolio cards.
- Removed unused `.portfolio-card__label` CSS since the second label is no longer displayed.
- Kept the portfolio card layout and spacing clean with a single label.

### Verification Performed

- Confirmed `thumbnail_label` is no longer referenced in `template-parts/portfolio-card.php`.
- Confirmed `.portfolio-card__label` is no longer used in `assets/css/main.css`.
- Confirmed the Thumbnail Label ACF field remains registered in `inc/portfolio.php`.
- Confirmed no portfolio CPT registration, taxonomy registration, ACF field groups, ACF values, project content, database content, homepage sections, Header, Footer, Contact Form 7, WordPress core, plugins, or uploads were modified.

## 2026-07-10: Portfolio Archive and Project Layout Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Polished the `/work/` archive spacing so the hero and category filter pills have clearer sticky-header clearance.
- Reduced excess vertical spacing in work category pages, especially for one-project categories.
- Improved portfolio card consistency with:
  - `4 / 3` media areas.
  - `object-fit: cover` project thumbnails.
  - Equal-height card structure.
  - Consistent spacing for title, excerpt, and `View Project` link.
- Controlled single project featured image sizing:
  - Kept the image inside the content container.
  - Capped desktop image height around `680px`.
  - Preserved image proportions with centered, non-distorted display.
- Tightened spacing between the single project hero, featured image, details, content cards, and CTA.
- Improved mobile single project spacing and made the CTA button comfortable full-width on small screens.

### Verification Performed

- Confirmed `/work/` displays six portfolio cards.
- Confirmed `/work-category/landing-pages/` displays one project card with reduced hero-to-grid spacing.
- Confirmed a single project page renders Project Details and a controlled featured image.
- Checked responsive behavior at:
  - `390px`
  - `430px`
  - `768px`
  - `820px`
  - `1024px`
  - `1280px`
  - `1440px`
- Confirmed no horizontal overflow in the checked archive, category, and single project pages.
- Confirmed portfolio card media areas render at a consistent `4 / 3` ratio.
- Confirmed single project featured image remains undistorted and caps at `680px` on desktop.
- Confirmed no portfolio CPT registration, taxonomy registration, ACF field groups, project database content, admin content, Contact Form 7, homepage sections, footer content, WordPress core, plugins, or uploads were modified.

### Notes

- This pass was CSS-only aside from the build log.
- Project content and temporary duplicate images were left unchanged as requested.

## 2026-07-09: Portfolio Category Image Asset Preparation

### Files Changed

- `assets/images/portfolio/categories/README.md`
- `BUILD_LOG.md`

### What Was Prepared

- Created the `assets/images/portfolio/categories/` folder.
- Documented the six intended Featured Work category thumbnail filenames.
- Documented the recommended 1600 x 1200 px, 4:3, WebP image specification.
- Added guidance for a dark premium mockup style using anonymized or conceptual visuals only.
- Explicitly excluded fake client logos and fake brand claims.
- Confirmed no images were generated, added, or automatically assigned.
- Confirmed final images will be uploaded and selected through the WordPress Admin Work Category ACF fields.
- Confirmed no homepage layout or portfolio backend logic was modified.

## 2026-07-09: Surface Pro and Tablet Portrait Hero Spacing

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### Root Cause

- The portrait-tablet Hero spacing override began at `1024px`, leaving widths from `900px` through `1023px` on the desktop viewport-height and vertical-centering rules.
- At `912px × 1368px`, the Hero inner wrapper was `1290px` tall and placed the content approximately `356px` below the header.

### What Was Updated

- Extended the existing portrait-tablet Hero override to the complete `900px`–`1179px` range when viewport height is at least `1000px`.
- Kept the existing narrower-tablet column proportions and `48px` title treatment from `900px` through `1023px`.
- Removed viewport-height centering and top-aligned both Hero columns throughout the tablet portrait range.
- Preserved the two-column layout, Hero copy, CTAs, trust row, and portrait asset.

### Verification Performed

- Checked `912px × 1368px`, `1024px × 1366px`, and `900px × 1200px`.
- Checked `820px × 1180px` remains on the existing stacked tablet layout.
- Checked `1280px × 720px` and `1440px × 900px` remain outside the portrait-tablet override.
- Confirmed no horizontal overflow, content overlap, or console errors.
- Confirmed no Header, other homepage section, backend logic, or Contact Form 7 code was changed.

## 2026-07-09: iPad Pro Hero Vertical Spacing

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### Root Cause

- At `1024px × 1366px`, the base desktop Hero rule applied `min-height: calc(100svh - var(--site-header-height))` and vertically centered both columns.
- The resulting Hero inner wrapper was `1288px` tall, placing the content approximately `337px` below the header.
- The earlier tablet refinement ended at `1023px`, so iPad Pro portrait inherited the full desktop vertical-centering behavior.

### What Was Updated

- Added a targeted `1024px`–`1179px` and `min-height: 1000px` media query for portrait-oriented tablets.
- Removed the viewport-based minimum height only within that range.
- Top-aligned the Hero text and portrait columns.
- Added controlled responsive top and bottom padding to preserve premium breathing room.
- Kept the existing two-column layout, Hero text, CTAs, trust row, and image sizing unchanged.

### Verification Performed

- Checked `1024px × 1366px`: reduced the excessive header-to-content gap while keeping text and portrait balanced.
- Checked `820px × 1180px` and `768px × 1024px`: existing stacked tablet behavior remains unchanged.
- Checked `1280px × 720px` and `1440px × 900px`: desktop rules remain unchanged.
- Confirmed no horizontal overflow or content overlap.
- Confirmed no Header markup, Hero content, other section, backend logic, or Contact Form 7 code was modified.

## 2026-07-09: Full Responsive Homepage QA

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### Viewports Checked

- Mobile: `360px`, `375px`, `390px`, `430px`
- Tablet: `768px`, `820px`, `1024px`
- Laptop/Desktop: `1280px`, `1366px`, `1440px`, `1536px`, `1920px`
- Breakpoint transitions: `400px`, `420px`, `421px`, `600px`, `899px`, `900px`, `1179px`, `1180px`

### Issues Found and Fixed

- Found a sharp Hero headline jump at `421px`: the title changed from `36px` to `52px`, making the headline disproportionately tall.
- Replaced the abrupt mobile title sizing with a fluid clamp from `36px` to `52px`.
- Smoothed the mobile Hero image width across the same range instead of jumping from `320px` to `380px`.
- Found the two-column Hero too cramped immediately at the `900px` breakpoint, where the headline became over `425px` tall.
- Added a `900px`–`1023px` Hero refinement with a wider text column, smaller `48px` title, tighter column gap, and controlled image positioning.

### Verification Performed

- Confirmed no horizontal page overflow at all requested mobile, tablet, laptop, and desktop widths.
- Confirmed mobile cards stack to one column and tablet card grids use two columns where appropriate.
- Confirmed the Process, Featured Work, Services, Business Problems, and Testimonials grids transition cleanly to their desktop layouts.
- Confirmed Contact fields stay within the form card and the exact Contact Form 7 shortcode and field markup remain unchanged.
- Confirmed footer copyright uses a safe `20px` gutter through tablet widths.
- Confirmed the iPad/1024px header remains compact and vertically centered.
- Confirmed Work is not active at the top of the homepage and only one navigation link receives the scroll state.
- Confirmed Featured Work hover behavior and reduced-motion overrides remain present.
- Confirmed images retain their existing object-fit behavior and no content or backend logic was changed.

## 2026-07-09: Responsive Header and Footer Spacing

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Added a tablet-only header refinement from `900px` through `1179px`.
- Reduced the tablet header target height from the desktop `78px` treatment to a balanced `72px`.
- Reduced tablet vertical padding, capped the logo at `44px`, and kept navigation links and the CTA vertically centered with accessible control heights.
- Added safe sticky-header offsets for the WordPress admin bar at desktop and tablet widths.
- Added matching `20px` mobile and tablet horizontal gutters to the footer content and copyright row through `899px`.
- Left desktop header sizing at `1200px` and above unchanged.
- Left the existing mobile header/menu structure and behavior unchanged.

### Root Cause

- At the `900px` desktop-navigation breakpoint, tablet widths inherited the full desktop header minimum height, `12px` top and bottom padding, the larger logo allowance, and the desktop CTA sizing at once. The combination produced excessive vertical space around the header controls at iPad widths.
- The footer copyright wrapper used the base `16px` container gutter on mobile, which placed the text too close to the viewport edge.

### Verification Performed

- Checked the header at `1024px` and confirmed the logo, navigation, and CTA remain vertically centered without horizontal overflow.
- Checked desktop sizing remains outside the tablet-only override.
- Checked the mobile menu remains available below the desktop-navigation breakpoint.
- Checked footer spacing at `375px`, `390px`, `430px`, and `768px`.
- Confirmed the mobile copyright line and footer content share consistent horizontal alignment.
- Confirmed no hardcoded Work active class exists on the homepage; portfolio-only server state remains conditional.
- Confirmed the spacing rules do not change the navigation underline logic.
- Confirmed no unrelated section markup or backend file was modified.

## 2026-07-09: Contact Details and Navigation Active State

### Files Changed

- `header.php`
- `assets/css/main.css`
- `assets/js/main.js`
- `functions.php`
- `BUILD_LOG.md`

### What Was Updated

- Removed the card backgrounds, full borders, rounded boxes, and heavy padding from the Contact section's Email, WhatsApp, and Location details.
- Preserved the three labels, values, links, Contact Form 7 markup, shortcode, and form card styling.
- Kept simple low-contrast dividers between contact details for readable grouping.
- Removed the hardcoded `main-navigation__link--active` class and `aria-current="page"` from the homepage Work link.
- Added conditional server-side Work highlighting only for portfolio project archives, single portfolio projects, and work category archives.
- Added one section-aware homepage navigation state using the `is-active` class.
- Added immediate click feedback and scroll-based updates that account for sticky-header height.
- Enqueued `assets/js/main.js` after the existing mobile navigation script.

### Root Cause

- The Work link was permanently rendered with `main-navigation__link--active` and `aria-current="page"` in `header.php`.
- The loaded CSS displayed the underline whenever that hardcoded class was present.
- The existing navigation JavaScript handled only mobile menu opening and closing; it had no click or scroll logic to remove Work's class or activate another section.
- During live verification, the navigation order was also found to differ from the homepage section order. The scrollspy therefore selects the eligible section with the greatest current viewport position instead of relying on menu order.

### Verification Performed

- Confirmed Work is not active at the top of the homepage.
- Confirmed clicking a matching homepage navigation link immediately leaves only that link active.
- Confirmed scrolling selects only the section nearest the sticky-header-aware viewport probe.
- Confirmed desktop and mobile navigation use the same active-state logic.
- Confirmed portfolio archive, single project, and work category views retain server-side Work highlighting.
- Confirmed the Contact information remains readable without large boxes.
- Confirmed the Contact form card and exact Contact Form 7 shortcode remain unchanged.
- Confirmed no unrelated homepage section or portfolio backend file was modified.

## 2026-07-09: Why Work With Me Business-Fit Panel

### Files Changed

- `template-parts/why-work-with-me.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Removed the portrait and its wrapper markup from the Why Work With Me section.
- Preserved `assets/images/why-work-with-me copy.webp` in the theme assets; it is no longer used by this section.
- Removed the portrait-only sizing, alignment, glow, and responsive CSS.
- Added a compact premium business-fit panel with:
  - The title `Ideal for businesses that need:`
  - A short supporting sentence connecting design, web, and brand support.
  - Five compact rows covering website presence, brand consistency, marketing materials, WordPress support, and practical execution.
- Kept the established desktop composition of intro, value cards, and a narrower supporting panel.
- Kept tablet and mobile flow in source order: intro, four value cards, then business-fit panel.

### Verification Performed

- Confirmed no portrait or broken image markup remains in the Why Work With Me section.
- Confirmed the portrait asset remains present and unchanged in `assets/images/`.
- Confirmed the four existing value cards, section heading, and introduction remain unchanged.
- Confirmed the right-side panel is compact and does not leave an empty desktop column.
- Confirmed the grid remains single-column below the desktop breakpoint with no fixed panel dimensions.
- Confirmed no other homepage section or portfolio backend file was modified.

## 2026-07-09: Simplified Hero and Integrated Why Work Portrait

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Removed the animated role line from the Hero and closed the reserved space it occupied.
- Removed all CSS selectors, responsive rules, reduced-motion rules, and the `hero-role-rotate` keyframes used only by the role animation.
- Confirmed the role animation did not use JavaScript, so no script changes or dequeues were needed.
- Kept the approved Hero headline, supporting copy, image, trust row, and CTA links unchanged.
- Removed the Why Work With Me portrait wrapper's fixed aspect ratio, rounded frame, clipped overflow, box shadow, and rectangular overlay treatment.
- Replaced the rectangular portrait overlay with a very subtle organic radial glow.
- Constrained the portrait to a desktop maximum width of `420px` and maximum height of `576px`.
- Kept the portrait bottom-centered with `object-fit: contain`, `object-position: bottom center`, and `display: block`.
- Added responsive inline breathing room so the portrait does not sit against the right edge.
- Preserved `assets/images/why-work-with-me copy.webp`; the old right-side bullet panel and `Design + Strategy` badge remain absent.

### Verification Performed

- Confirmed no Hero role animation markup or CSS remains.
- Confirmed no empty role-line spacing remains before the Hero heading.
- Confirmed Featured Work hover and reduced-motion behavior remains present.
- Confirmed no Hero animation JavaScript existed or was added.
- Confirmed the Why Work With Me portrait has no border, card background, frame, or box shadow.
- Confirmed the portrait remains undistorted, bottom-aligned, and contained within the section.
- Confirmed the Header navigation, portfolio backend, Contact Form 7 shortcode, and other approved sections were not modified.

### Future Direction

- If role animation is revisited, prefer small, subtle role pills/fills inspired by the current `kriztianbeltran.com` header treatment. Motion should support the Hero rather than dominate it.

## 2026-07-09: Hero Animated Roles and Homepage Polish

### Files Changed

- `template-parts/hero.php`
- `template-parts/why-work-with-me.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added a premium CSS-first animated role line to the Hero:
  - `Web Designer`
  - `Graphic Designer`
  - `WordPress Developer`
  - `Creative Systems Builder`
- Added the visible prefix `I am a` without replacing the approved Hero headline or CTAs.
- Added reserved role-line dimensions to prevent layout shifting as phrases rotate.
- Added subtle fade and vertical movement with a static first-role fallback.
- Added a narrow-mobile stacked treatment for the role line.
- Added `prefers-reduced-motion` handling so animation stops and `Web Designer` remains visible.
- Improved the Why Work With Me portrait grounding:
  - Kept `assets/images/why-work-with-me copy.webp`.
  - Aligned the image to `bottom center`.
  - Switched to `object-fit: contain`.
  - Removed wrapper line-height spacing and aligned the image wrapper content to the bottom.
  - Preserved the borderless, integrated dark editorial treatment.
- Corrected the image dimensions to the asset's actual `1024 × 1457` size to reduce layout shift.

### Positioning Audit

- Confirmed the exact footer positioning remains:
  - `Web Designer, Graphic Designer, and WordPress Developer building credible websites, brand visuals, and AI-assisted digital systems for businesses.`
- Confirmed `Graphic Designer` and `WordPress Developer` remain included.
- Confirmed `Full-Stack Developer` and `AI Expert` were not introduced.
- Hero copy was reviewed and left unchanged because it already supports websites, branding, creative solutions, and business growth.
- Services copy was reviewed and already supports WordPress development, branding, marketing creatives, print, apparel, and AI-assisted creative systems.
- Contact copy was reviewed and already invites inquiries for websites, brands, design, creative projects, and digital systems.
- Featured Work was reviewed and already:
  - Hides visible project counts.
  - Shows `Explore Category` and `View Work`.
  - Uses a scoped premium hover/focus animation.
  - Respects reduced motion.

### Verification Performed

- Confirmed the Hero rotates through all four approved phrases.
- Confirmed important positioning remains readable without JavaScript.
- Confirmed no JavaScript was needed or added for the animation.
- Confirmed the Hero headline, image, CTA labels, and CTA links remain unchanged.
- Confirmed Header navigation structure remains unchanged.
- Confirmed the Why Work With Me portrait is bottom-centered, contained, and not distorted.
- Confirmed the old right-side bullet panel and image badge were not restored.
- Confirmed the Contact Form 7 shortcode and fields remain unchanged.
- Confirmed portfolio backend logic, CPT registration, taxonomy registration, ACF field groups, archive templates, and single project templates were not intentionally modified.
- Confirmed no WordPress core, plugins, database files, uploads outside the theme, LocalWP config, or other themes were intentionally modified.

## 2026-07-08: Positioning Copy and Homepage Visual Polish

### Files Changed

- `footer.php`
- `template-parts/services.php`
- `template-parts/why-work-with-me.php`
- `template-parts/contact.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Performed a homepage positioning audit around:
  - Web Designer
  - Graphic Designer
  - WordPress Developer
  - credible websites
  - brand visuals
  - AI-assisted digital systems
- Updated the footer positioning sentence exactly to:
  - `Web Designer, Graphic Designer, and WordPress Developer building credible websites, brand visuals, and AI-assisted digital systems for businesses.`
- Polished the Why Work With Me image panel:
  - Preserved the image path `assets/images/why-work-with-me copy.webp`.
  - Removed the obvious hard border and strong card/frame look.
  - Removed the `Design + Strategy` badge because it made the image feel more boxed.
  - Kept rounded corners, subtle depth, clean object-fit behavior, and responsive layout.
- Added a premium hover/focus animation for homepage Featured Work cards:
  - Subtle `translateY(-6px) scale(1.02)` card emphasis.
  - Subtle image/placeholder zoom.
  - Blue-tinted premium shadow.
  - `prefers-reduced-motion` support.
- Confirmed Featured Work cards no longer show visible project counts and continue to show:
  - `Explore Category`
  - `View Work`
- Lightly refined the Services copy so Creative Systems & Support naturally mentions AI-assisted digital systems.
- Lightly refined Contact copy so inquiries can include digital systems without changing the form.

### Sections Checked But Unchanged

- Hero section copy and CTA labels were reviewed and already supported websites, branding, creative solutions, and business growth.
- Header navigation structure was not changed.
- Contact Form 7 shortcode and form fields were not changed.

### Verification Performed

- Confirmed `Graphic Designer` remains included in footer positioning.
- Confirmed `WordPress Developer` is included in footer positioning.
- Confirmed `Front-End Developer` is no longer repeated in the footer positioning sentence.
- Confirmed `Full-Stack Developer` was not used as the primary title.
- Confirmed the Why Work With Me image path remains `assets/images/why-work-with-me copy.webp`.
- Confirmed the old Why Work With Me bullet-list panel was not restored.
- Confirmed Featured Work cards do not output visible project counts.
- Confirmed Featured Work card category links remain intact.
- Confirmed backend portfolio count logic, CPT registration, taxonomy registration, ACF field groups, archive templates, and single project templates were not intentionally modified.
- Confirmed no JavaScript, WordPress core, plugins, database files, uploads outside the theme, LocalWP config, or other themes were intentionally modified.

## 2026-07-08: Featured Work Footer and Why Work Image Refinement

### Files Changed

- `template-parts/featured-work.php`
- `template-parts/why-work-with-me.php`
- `assets/css/main.css`
- `assets/images/why-work-with-me copy.webp`
- `BUILD_LOG.md`

### What Was Updated

- Removed visible project count text from homepage Featured Work category card footers.
- Replaced the left footer text with `Explore Category`.
- Kept the right footer CTA as `View Work`.
- Kept backend project count helper logic untouched.
- Replaced the right-side Why Work With Me bullet-list panel with the approved local image:
  - `assets/images/why-work-with-me copy.webp`
- Added a responsive premium image panel with rounded corners, subtle border, shadow, overlay, and `object-fit: cover`.
- Added meaningful alt text:
  - `Creative strategy workspace and design presentation for Kriztian Beltran portfolio`
- Kept the Why Work With Me headline, intro copy, and four value cards unchanged.

### Verification Performed

- Confirmed the requested image file exists at `assets/images/why-work-with-me copy.webp`.
- Confirmed homepage Featured Work cards no longer output `0 Projects`, `1 Project`, or visible project count text.
- Confirmed Featured Work card footer now shows `Explore Category` on the left and `View Work` on the right.
- Confirmed category card links remain intact.
- Confirmed the right-side Why Work With Me bullet-list panel markup was removed.
- Confirmed the image uses `get_template_directory_uri()` with the exact requested image path.
- Confirmed Header, Hero, Business Problems, Services, Process, Testimonials, Contact, Footer, portfolio backend logic, CPT/taxonomy registration, ACF field groups, archive templates, and single project templates were not intentionally modified.
- Confirmed no stock images, generated images, fake content, WordPress core, plugins, database exports, uploads outside the theme, LocalWP config, or other themes were intentionally modified.

## 2026-07-08: Dynamic Homepage Featured Work Categories

### Files Changed

- `inc/portfolio.php`
- `template-parts/featured-work.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added a second ACF local field group named `Work Category Details` for `work_category` terms.
- Added taxonomy fields:
  - `category_featured_image`
  - `category_short_description`
  - `category_display_order`
  - `category_card_label`
  - `category_cta_label`
- Added safe fallback descriptions, card labels, and CTA text for the six approved Work Categories.
- Added `kriztian_get_work_categories_for_homepage()` to return only the six approved Work Categories for the homepage.
- Preserved the required default category order while allowing `category_display_order` to override it when set.
- Replaced the hardcoded Featured Work card array with dynamic Work Category cards.
- Added support for uploaded ACF category thumbnails with `wp_get_attachment_image`.
- Added a premium CSS-only placeholder state when no category image is uploaded.
- Added dynamic category archive links, project count display, labels, descriptions, and CTA text.
- Added focused styling for the dynamic homepage category cards while keeping the approved dark premium visual system.

### Admin Notes

- To add homepage category thumbnails:
  - WP Admin -> Portfolio Projects -> Work Categories -> Edit category -> upload Category Featured Image.
- If the Work Category Details fields do not appear, confirm Advanced Custom Fields is active.

### Verification Performed

- Confirmed the Work Category Details ACF field group was added behind an ACF availability check.
- Confirmed `category_featured_image`, `category_short_description`, `category_display_order`, `category_card_label`, and `category_cta_label` fields exist in code.
- Confirmed the homepage Featured Work template now uses `kriztian_get_work_categories_for_homepage()`.
- Confirmed the homepage helper only uses the six required Work Category slugs.
- Confirmed cards link to `get_term_link()` category archive URLs.
- Confirmed uploaded category thumbnails are rendered with `wp_get_attachment_image` when an image ID exists.
- Confirmed the placeholder state works without uploaded images and does not use fake screenshots, fake logos, stock images, or fake client content.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, Testimonials, Contact, and Footer files were not intentionally modified.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugins, database exports, uploads outside the theme, LocalWP config, or other themes were intentionally modified.

## 2026-07-08: ACF Dynamic Portfolio System

### Files Changed

- `functions.php`
- `inc/portfolio.php`
- `archive-portfolio_project.php`
- `taxonomy-work_category.php`
- `single-portfolio_project.php`
- `template-parts/portfolio-card.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the `portfolio_project` custom post type for backend-managed portfolio projects.
- Added the `work_category` custom taxonomy for portfolio categories.
- Added six default Work Category terms without duplicating existing terms:
  - Business Websites
  - Landing Pages
  - Branding Systems
  - Social Media Creatives
  - Print-Ready Layouts
  - Apparel & Merchandise Graphics
- Added a version-controlled ACF local field group named `Portfolio Project Details`.
- Wrapped ACF registration with `function_exists( 'acf_add_local_field_group' )` so the theme does not fatal error if ACF is inactive.
- Added safe helper functions for ACF-backed field values, first work category lookup, and future featured portfolio project queries.
- Added dynamic archive, taxonomy, single project, and card templates.
- Added polished empty states for archive/category pages when no projects exist.
- Added dark premium portfolio archive, card, single project, gallery, case study, and CTA styling.

### Notes

- The Project Gallery field uses ACF's `gallery` field type, which requires ACF Pro in standard ACF setups. If ACF Free is active without gallery support, the theme will not fatal error, but gallery editing/display depends on ACF Pro support.
- After registering the custom post type and taxonomy, WordPress permalinks may need to be refreshed:
  - WP Admin -> Settings -> Permalinks -> Save Changes

### Verification Performed

- Confirmed `inc/portfolio.php` was created.
- Confirmed `inc/portfolio.php` is loaded from `functions.php`.
- Confirmed `portfolio_project` CPT registration exists with REST support, archive slug `work`, rewrite slug `work`, featured image support, excerpt support, revisions, and page attributes.
- Confirmed `work_category` taxonomy registration exists with REST support, admin column support, hierarchy, and rewrite slug `work-category`.
- Confirmed the six required category slugs are present.
- Confirmed ACF field group registration is guarded by `function_exists`.
- Confirmed archive, taxonomy, single, and portfolio card template files exist.
- Confirmed no final fake portfolio projects, fake screenshots, fake client names, fake results, or hardcoded final portfolio cards were added.
- Confirmed no JavaScript, external libraries, WordPress core, `wp-admin`, `wp-includes`, plugins, database exports, uploads outside the theme, LocalWP config, or other themes were intentionally modified.
- Confirmed CSS brace balance is clean.
- PHP CLI is not available in this local environment, so PHP linting could not be run.

## 2026-07-08: GitHub Public Repository Preparation

### Files Changed

- `.gitignore`
- `README.md`
- `BUILD_LOG.md`

### What Was Updated

- Added repository ignore rules for operating system files, local environment files, archives, logs, SQL/database exports, dependency folders, build output, editor settings, and cache/coverage folders.
- Replaced the early placeholder README with public-facing theme documentation.
- Documented the current WordPress theme scope, tech stack, homepage features, Contact Form 7 shortcode, LocalWP email testing note, and portfolio roadmap.

### Verification Performed

- Confirmed the working folder is the theme folder:
  - `wp-content/themes/kriztian-portfolio`
- Confirmed Git is available locally.
- Initialized Git inside the theme folder only.
- Created the local commit:
  - `Initial custom portfolio theme`
- Set the branch to:
  - `main`
- Added the GitHub remote:
  - `https://github.com/iankriz08/kriztian-portfolio-theme.git`
- Attempted to push to GitHub, but the environment could not resolve `github.com`:
  - `fatal: unable to access 'https://github.com/iankriz08/kriztian-portfolio-theme.git/': Could not resolve host: github.com`
- Push remains pending until network/DNS access to GitHub is available.
- Scanned the theme for sensitive strings:
  - `password`
  - `secret`
  - `smtp`
  - `api_key`
  - `token`
  - `DB_PASSWORD`
  - `AUTH_KEY`
  - `SECURE_AUTH_KEY`
- The scan found only non-secret documentation/build-log references such as design tokens and SMTP testing notes; no credentials, keys, database passwords, API keys, tokens, `.env` files, or database exports were found in the theme.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugins, uploads outside the theme, LocalWP config, or other themes were intentionally prepared for this repository.

## 2026-07-08: Contact Form Simplification Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Refined only the Contact Form 7 styling for the simplified project inquiry form.
- Kept the exact shortcode unchanged:
  - `[contact-form-7 id="9defb21" title="Portfolio Project Inquiry"]`
- Adjusted the desktop form grid so the simplified field set stays balanced:
  - Name and Email can sit on the first row.
  - Phone / WhatsApp and project type can sit on the second row.
  - Project Details and submit stay full width.
- Added select field right padding and ellipsis handling so longer options do not feel cramped.
- Kept the Project Details textarea compact with a 7rem to 9rem height range.
- Reduced the submit button font weight to `400` so it feels lighter and more premium.

### Verification Performed

- Confirmed the Contact Form 7 shortcode remains exact in `template-parts/contact.php`.
- Confirmed Budget Range and Timeline are no longer expected by the CSS layout.
- Confirmed the submit button no longer uses a 600, 700, 800, or bold font weight in the final contact override.
- Confirmed mobile still switches the form to one column and keeps the submit button full width.
- Confirmed no Header, Hero, other homepage sections, contact details, JavaScript, popup, modal, SMTP code, external libraries, WordPress core, plugins, or other themes were intentionally modified.

## 2026-07-08: Contact Section Layout Fix - Compact Premium Form

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Refined only the Contact / Start a Project section styling.
- Reduced the visual weight of the form card with subtler background, border, shadow, and compact padding.
- Tightened the desktop contact layout so the left column and form column align near the top.
- Added compact Contact Form 7 grid styling:
  - Two-column desktop field layout where possible.
  - Full-width textarea and submit row.
  - Single-column mobile layout.
- Reduced field height, textarea height, and submit button size.
- Made Contact Form 7 response and validation messages more compact while keeping them visible.
- Kept the exact shortcode unchanged:
  - `[contact-form-7 id="9defb21" title="Portfolio Project Inquiry"]`

### Local Contact Form 7 Testing Note

- The form may show a mail sending error on LocalWP because local environments may not send real emails.
- For local testing, focus on layout, validation, and form behavior.
- Mail delivery should be tested on the live domain later using domain-based sender email and SMTP.
- Optional local workaround: use `skip_mail: on` during layout testing or use LocalWP Mailpit.
- No SMTP code, plugin installation, JavaScript, popup, or modal behavior was added.

### Verification Performed

- Confirmed the Contact section still uses `id="contact"`.
- Confirmed the Contact Form 7 shortcode remains exact.
- Confirmed scoped `.contact-section .wpcf7` styling exists for fields, labels, submit, validation tips, and response output.
- Confirmed the desktop form uses a two-column CSS grid where possible.
- Confirmed textarea and submit button sizing were reduced.
- Confirmed validation messages and response output remain visible.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, and Footer files were not intentionally modified.
- Confirmed no JavaScript, popup, modal, SMTP code, external libraries, WordPress core, plugins, or other themes were intentionally modified.

## 2026-07-08: Theme Foundation

### Created

- `wp-content/themes/kriztian-portfolio/style.css`
- `wp-content/themes/kriztian-portfolio/functions.php`
- `wp-content/themes/kriztian-portfolio/index.php`
- `wp-content/themes/kriztian-portfolio/front-page.php`
- `wp-content/themes/kriztian-portfolio/header.php`
- `wp-content/themes/kriztian-portfolio/footer.php`
- `wp-content/themes/kriztian-portfolio/README.md`
- `wp-content/themes/kriztian-portfolio/assets/`
- `wp-content/themes/kriztian-portfolio/inc/`
- `wp-content/themes/kriztian-portfolio/template-parts/`
- `wp-content/themes/kriztian-portfolio/partials/`

### What Changed

- Added a lightweight WordPress theme foundation named `kriztian-portfolio`.
- Added WordPress theme headers and bootstrap loading.
- Added focused include files for setup, enqueueing, cleanup, helpers, and performance.
- Added semantic header/footer shell.
- Added front-page placeholders for the approved one-page section order.
- Added placeholder-only template part and partial files.
- Added CSS variable placeholders based on `docs/DESIGN_TOKENS.md`.
- Added minimal JavaScript scaffolding for future navigation, FAQ, and scroll behavior.

### Verification

- WordPress core is not present in this workspace, so theme activation was not possible here.
- WP-CLI is not available in this environment.
- PHP CLI is not available in this environment, so PHP linting could not be run locally.
- The official asset filenames `Kriztian-Beltran.png` and `Kriztian Beltran Logo.png` were not found in the local workspace during this foundation pass.
- No WordPress core, `wp-admin`, or `wp-includes` files were modified.

### Next Sprint

- Add the official logo and hero image to the approved asset location or confirm media-library usage.
- Build the real hero section using `Kriztian-Beltran.png` and `Kriztian Beltran Logo.png`.
- Implement primary navigation behavior and accessible mobile menu.
- Add the first pass of dark-first base styling using the approved tokens.
- Continue with one section at a time, starting with Hero and Business Problems.

## 2026-07-08: Sprint 2 - Header + Navigation

### Files Changed

- `header.php`
- `assets/css/variables.css`
- `assets/css/layout.css`
- `assets/css/components.css`
- `assets/css/main.css`
- `assets/js/navigation.js`
- `BUILD_LOG.md`

### What Was Implemented

- Rebuilt the site header as a semantic dark-first header.
- Added the official local logo reference:
  - `assets/images/logo-kriztian-beltran.png`
- Added logo alt text:
  - `Kriztian Beltran`
- Added fixed one-page navigation links:
  - Work -> `#work`
  - Solutions -> `#solutions`
  - Process -> `#process`
  - Testimonials -> `#testimonials`
  - Contact -> `#contact`
- Added primary header CTA:
  - Text: `Start a Project`
  - Link: `#contact`
- Added compact desktop layout with logo, nav links, and CTA.
- Added mobile menu button with `aria-controls` and `aria-expanded`.
- Added lightweight vanilla JavaScript for mobile menu behavior.
- Added mobile menu close behavior when:
  - Clicking a navigation link.
  - Pressing Escape.
- Added visible focus states using the approved blue focus token.
- Added scroll padding to help sticky header avoid covering anchor targets.
- Kept the hero image unused, as required for this sprint.

### Verification Performed

- Confirmed changed files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no `wp-admin` or `wp-includes` files exist in this workspace or were modified.
- Confirmed no plugin or other theme files were modified.
- Confirmed `assets/js/navigation.js` passes `node --check`.
- Confirmed the header references `assets/images/logo-kriztian-beltran.png`.
- Confirmed navigation links and CTA use the required anchors.
- Confirmed mobile menu JavaScript updates `aria-expanded`.
- Confirmed mobile menu JavaScript closes on Escape.
- Confirmed mobile menu JavaScript closes when clicking a navigation link.

### Issues Or Limitations

- WordPress core is not present in this workspace, so the theme could not be activated locally here.
- WP-CLI is not available in this environment.
- PHP CLI is not available in this environment, so PHP linting could not be run locally.
- The local file `assets/images/logo-kriztian-beltran.png` was not found during verification, so actual logo rendering could not be confirmed here.
- Because no local WordPress runtime is present, visual confirmation of desktop navigation, mobile menu behavior, keyboard focus, and PHP runtime errors must be completed in a WordPress environment.

### Recommended Next Sprint

- Sprint 3 - Hero Section.

## 2026-07-08: Sprint 3 - Hero Section

### Files Changed

- `front-page.php`
- `template-parts/hero.php`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the homepage hero section immediately after the header.
- Added one clear H1:
  - `Helping Businesses Grow Through Websites, Branding & Creative Solutions`
- Added the approved eyebrow, supporting copy, CTA group, and trust cue.
- Added CTA links:
  - `Start a Project` -> `#contact`
  - `View Work` -> `#work`
- Added the official local hero image:
  - `assets/images/hero-kriztian-beltran.png`
- Added meaningful hero image alt text:
  - `Kriztian Beltran, creative business growth partner`
- Added explicit hero image width and height attributes using the local image dimensions.
- Used eager loading and high fetch priority for the above-the-fold hero image.
- Added responsive dark-first hero styling with a desktop two-column layout and mobile stacked layout.
- Added subtle CSS-only content entry motion with `prefers-reduced-motion` support.
- Kept JavaScript unchanged.

### Verification Performed

- Read all requested documentation files before implementation:
  - `docs/PROJECT.md`
  - `docs/DESIGN_BIBLE.md`
  - `docs/WIREFRAMES.md`
  - `docs/UI_SPEC.md`
  - `docs/DESIGN_TOKENS.md`
  - `docs/COMPONENT_SYSTEM.md`
  - `docs/ANIMATION_SYSTEM.md`
- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no `wp-admin`, `wp-includes`, WordPress core, plugin, or other theme files were modified.
- Confirmed the official hero image exists at `assets/images/hero-kriztian-beltran.png`.
- Confirmed the official hero image dimensions are `563x737`.
- Confirmed `front-page.php` loads `template-parts/hero.php` after the header.
- Confirmed the hero template references `assets/images/hero-kriztian-beltran.png`.
- Confirmed the header files were not changed during this sprint.
- Confirmed the hero DOM order supports the required mobile stack: eyebrow, headline, supporting copy, CTA group, trust cue, hero image.
- Confirmed CSS uses a stacked hero layout by default and switches to two columns at the desktop breakpoint.
- Confirmed no JavaScript files were changed or added.
- Attempted to reach the LocalWP homepage at `http://kriztianbeltran.local/`, `http://kriztianbeltran-local.local/`, and `http://localhost/`.
- Confirmed `http://kriztianbeltran.local/` did not resolve from this environment.
- Confirmed `http://kriztianbeltran-local.local/` and `http://localhost/` did not connect from this environment.
- Attempted PHP syntax checks for `front-page.php` and `template-parts/hero.php`.

### Issues Or Limitations

- The LocalWP site was not reachable from this environment, so visual confirmation on the live local homepage could not be completed here.
- PHP CLI and WP-CLI were not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.
- Only the Hero section was implemented; the remaining homepage sections are still placeholders for later sprints.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Sprint 3 - Hero Section Visual Refinement

### Files Changed

- `template-parts/hero.php`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Reduced the visual footprint of the header logo.
- Set logo display constraints to approximately `44px` max height on desktop and `36px` max height on mobile.
- Made the header more compact with balanced desktop and mobile heights.
- Reworked the desktop hero grid so the content column is wider and the headline breaks into fewer, more readable lines.
- Reduced the desktop hero headline size from the previous maximum hero size to a calmer premium scale.
- Reduced top hero spacing so the first screen feels tighter and more balanced.
- Replaced CTA text arrows from `->` to `→`.
- Removed the heavy boxed/card treatment around the hero image.
- Added a lightweight CSS-only radial blue/dark gradient treatment behind the hero image.
- Increased desktop hero image sizing while keeping the image undistorted.
- Preserved the approved hero content, H1, CTA links, trust cue, and hero image alt text.
- Kept JavaScript unchanged.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed header structure and navigation markup were not changed.
- Confirmed existing navigation JavaScript was not changed.
- Confirmed hero template still loads the official image from `assets/images/hero-kriztian-beltran.png`.
- Confirmed logo and hero image CSS use `height: auto`, constrained widths, and `object-fit: contain` or `object-fit: cover` to avoid distortion.
- Confirmed mobile DOM order still stacks as required: eyebrow, headline, copy, CTA group, trust cue, hero image.
- Confirmed `prefers-reduced-motion` support remains in place.

### Issues Or Limitations

- LocalWP/browser runtime verification was not available from this environment, so visual confirmation must be completed in the running LocalWP site.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.
- The logo asset appears to include a white canvas/background; this sprint reduces and balances its display without forcing a fake dark background over the image file.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Mockup Reference Refinement

### Files Changed

- `header.php`
- `template-parts/hero.php`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Used the located mockup reference at `assets/images/references/hero-mockup-reference.png.png`.
- Updated desktop navigation labels and anchors:
  - `Home` -> `#`
  - `Services` -> `#solutions`
  - `Projects` -> `#work`
  - `About` -> `#about`
  - `Process` -> `#process`
  - `Testimonials` -> `#testimonials`
  - `Resources` -> `#resources`
- Updated the header CTA to `Let’s Talk` -> `#contact`.
- Added a visible active-state treatment to the Home navigation item.
- Updated the eyebrow to `CREATIVE BUSINESS PARTNER`.
- Reworked the H1 into deliberate line breaks closer to the visual reference:
  - `I Help Businesses`
  - `Grow With Websites,`
  - `Branding & Creative`
  - `Solutions.`
- Preserved blue emphasis on `Websites,` and `Branding & Creative`.
- Added the trust intro line:
  - `Trusted by business owners and entrepreneurs.`
- Converted the trust proof area from card-like boxes into an inline metrics row with lightweight inline SVG icons and subtle desktop dividers.
- Added CSS-only decorative preview card shapes behind the portrait.
- Reworked the hero layout toward a 46-50% content column and 50-54% visual column on desktop.
- Enlarged and bottom-anchored the real hero portrait while keeping it undistorted.
- Strengthened the dark navy background and electric-blue glow treatment using CSS only.
- Kept the approved real logo and hero image assets.
- Kept JavaScript unchanged.

### Verification Performed

- Read all requested documents before implementation:
  - `docs/PROJECT.md`
  - `docs/DESIGN_BIBLE.md`
  - `docs/WIREFRAMES.md`
  - `docs/UI_SPEC.md`
  - `docs/DESIGN_TOKENS.md`
  - `docs/COMPONENT_SYSTEM.md`
  - `docs/ANIMATION_SYSTEM.md`
- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed the official logo image is still referenced from `assets/images/logo-kriztian-beltran.png`.
- Confirmed the official hero image is still referenced from `assets/images/hero-kriztian-beltran.png`.
- Confirmed the hero image alt text remains `Kriztian Beltran, creative business growth partner`.
- Confirmed the hero still has one H1.
- Confirmed the decorative preview cards are marked with `aria-hidden="true"`.
- Confirmed the trust row includes icons and no external icon library.
- Confirmed no fake clients, fake logos, fake awards, fake reviews, fake testimonials, or fake results were added.
- Confirmed the mobile DOM order remains: eyebrow, headline, supporting copy, CTA buttons, trust intro, trust row, hero image.
- Confirmed existing navigation JavaScript was not changed.
- Confirmed focus state and `prefers-reduced-motion` support remain in place.

### Issues Or Limitations

- The reference image was not found at `assets/references/hero-mockup-reference.png`; it was found at `assets/images/references/hero-mockup-reference.png.png` and used from there.
- LocalWP/browser runtime verification was not available from this environment, so final visual confirmation must be completed in the running LocalWP site.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Sprint 3 - Header + Hero Refinement

### Files Changed

- `header.php`
- `template-parts/hero.php`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Updated the header logo image width and height attributes to match the actual local logo asset dimensions.
- Reduced the displayed logo size again so the non-transparent white logo canvas feels less heavy on the dark header.
- Reduced header height on mobile and desktop for a more compact presentation.
- Kept the header structure ready for a transparent logo swap later by preserving the same `site-logo__image` asset hook.
- Split the H1 into controlled text spans so desktop line breaks can follow the preferred rhythm:
  - `Helping Businesses Grow`
  - `Through Websites, Branding`
  - `& Creative Solutions`
- Preserved the same H1 text content and semantic heading.
- Replaced CTA arrows with the proper `→` character.
- Reworked the desktop hero grid so the image area anchors to the bottom of the hero.
- Removed the remaining heavy card feeling from the hero image treatment.
- Added lightweight CSS-only radial blue and dark gradient support behind the hero image.
- Let the desktop hero image visually extend toward the hero bottom edge with a small transform.
- Kept the mobile hero order unchanged and stacked.
- Kept the real hero image and meaningful alt text intact.
- Kept JavaScript unchanged.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed the header navigation markup remains in place.
- Confirmed the existing navigation JavaScript still passes `node --check`.
- Confirmed the hero section still loads from `template-parts/hero.php`.
- Confirmed the official logo image is still referenced from `assets/images/logo-kriztian-beltran.png`.
- Confirmed the official hero image is still referenced from `assets/images/hero-kriztian-beltran.png`.
- Confirmed the logo asset dimensions are `1913x560` and the hero image dimensions are `563x737`.
- Confirmed the logo and hero image CSS preserve image proportions with `height: auto`, constrained widths, and object-fit settings.
- Confirmed the mobile DOM order remains: eyebrow, headline, supporting copy, CTA group, trust cue, hero image.
- Confirmed the existing focus state rules remain in place.
- Confirmed `prefers-reduced-motion` support remains in place.
- Attempted to reach `http://kriztianbeltran-local.local/` and `http://kriztianbeltran.local/`.

### Issues Or Limitations

- The logo asset still appears to include a white canvas/background; this refinement reduces its visual weight without using fake transparency hacks.
- LocalWP/browser runtime verification was not available from this environment, so final visual confirmation must be completed in the running LocalWP site.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Mockup Color Refinement

### Files Changed

- `template-parts/hero.php`
- `assets/css/variables.css`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Updated the theme color tokens to the mockup-inspired direction:
  - Primary Blue: `#0A84FF`
  - Primary Hover: `#2F9BFF`
  - Primary Active: `#0068D9`
  - Dark Base: `#030712`
  - Dark Surface: `#07111F`
  - Elevated Surface: `#0B1320`
  - Text Primary: `#FFFFFF`
  - Text Secondary: `#B9C2D0`
  - Focus: `#2F9BFF`
- Updated the hero headline to:
  - `I Help Businesses Grow With Websites, Branding & Creative Solutions.`
- Added blue emphasis to `Websites` and `Branding & Creative`.
- Updated supporting copy to the mockup-inspired business-growth message.
- Updated hero CTA labels:
  - `Let’s Grow Your Business →`
  - `View My Work →`
- Added a four-item trust row with lightweight inline SVG icons:
  - `5+ / Years Experience`
  - `Websites / Design + Development`
  - `Branding / Identity + Print`
  - `Fast / Clear, Strategic Delivery`
- Strengthened the hero background with lightweight electric-blue radial accents.
- Refined the portrait composition with CSS-only glow and layered dark-blue shape support.
- Kept the real hero image and logo assets.
- Kept JavaScript unchanged.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed `variables.css` now uses the updated mockup-inspired color direction.
- Confirmed no old Sprint 3 blue token values remain in the theme CSS.
- Confirmed the official logo image is still referenced from `assets/images/logo-kriztian-beltran.png`.
- Confirmed the official hero image is still referenced from `assets/images/hero-kriztian-beltran.png`.
- Confirmed the hero image alt text remains `Kriztian Beltran, creative business growth partner`.
- Confirmed the hero still has one H1.
- Confirmed the mobile DOM order remains: eyebrow, headline, supporting copy, CTA group, trust row, hero image.
- Confirmed the trust row uses inline SVG icons and no external icon library.
- Confirmed focus state and `prefers-reduced-motion` support remain in place.

### Issues Or Limitations

- LocalWP/browser runtime verification was not available from this environment, so final visual confirmation must be completed in the running LocalWP site.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Clean Premium Rework

### Files Changed

- `header.php`
- `template-parts/hero.php`
- `assets/css/variables.css`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Updated the header navigation to `Work`, `Solutions`, `Process`, `Testimonials`, and `Contact`.
- Updated the header CTA to `Start a Project`.
- Restored the requested hero headline and supporting copy.
- Kept blue emphasis only on `Websites`, `Branding`, and `Creative Solutions`.
- Updated hero CTA labels to `Start a Project →` and `View Work →`.
- Removed the floating portrait card shapes and the trust intro line.
- Kept the trust row inside the hero left column under the CTAs, using compact inline items with blue SVG icons and subtle desktop dividers.
- Simplified the portrait treatment to the real hero image with a subtle CSS-only blue glow and soft bottom integration.
- Tightened header sizing, logo display, hero spacing, and desktop column balance.
- Updated header height tokens to match the compact header.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed `Resources`, old CTA labels, forced title-line spans, trust intro markup, and preview-card markup/selectors are no longer present in `header.php`, `template-parts/hero.php`, or theme CSS.
- Confirmed the trust row remains inside `template-parts/hero.php` before the portrait figure.
- Confirmed the official logo image is still referenced from `assets/images/logo-kriztian-beltran.png`.
- Confirmed the official hero image is still referenced from `assets/images/hero-kriztian-beltran.png`.
- Confirmed the hero image alt text remains `Kriztian Beltran, creative business growth partner`.
- Confirmed the hero still has one H1.
- Confirmed the mobile DOM order remains: eyebrow, headline, supporting copy, CTA group, trust row, hero image.
- Confirmed the responsive CSS keeps the trust row as a compact two-column grid on mobile and inline four-column row on desktop.
- Confirmed focus state and `prefers-reduced-motion` support remain in place.
- Confirmed the existing header navigation JavaScript still passes syntax checking.

### Issues Or Limitations

- LocalWP was not reachable from this environment at `http://kriztianbeltran-local.local/` or `http://kriztianbeltran.local/`, so browser-level visual confirmation must be completed in the running LocalWP app.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Final Polish Pass

### Files Changed

- `assets/css/variables.css`
- `assets/css/layout.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Increased the header logo display size while preserving `height: auto` and undistorted proportions.
- Updated header height tokens to `78px` desktop and `68px` mobile.
- Added more intentional header padding, subtle depth, and a cleaner premium dark treatment.
- Improved desktop navigation click areas with real link padding, rounded hover surfaces, and a cleaner active state.
- Strengthened the header CTA with better padding, radius, alignment, and blue fill.
- Widened the main container to `1360px` for a more balanced desktop hero.
- Reduced top hero spacing so the hero starts higher under the header.
- Increased headline and supporting-copy scale slightly for stronger first-screen impact.
- Improved CTA button padding without making the buttons oversized.
- Enlarged the portrait slightly while keeping the real image unboxed, undistorted, and supported by a subtle blue glow only.
- Increased trust-row text readability and reduced icon emphasis so the icons act as small blue accents.
- Preserved the trust row as inline content with desktop dividers and a mobile two-column layout.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed no old floating-card, preview-card, forced title-line, or trust-intro selectors remain in the live header, hero, or theme CSS files.
- Confirmed the header logo uses constrained width with `height: auto`.
- Confirmed desktop nav links now have padded clickable areas.
- Confirmed the header CTA remains `Start a Project` and keeps the primary blue fill.
- Confirmed the trust row remains inside the hero under the CTA group and is not styled as cards.
- Confirmed the trust row icons are smaller than the main labels and remain blue.
- Confirmed the hero image still uses `assets/images/hero-kriztian-beltran.png`.
- Confirmed the official logo asset still exists at `assets/images/logo-kriztian-beltran.png`.
- Confirmed the official hero image asset still exists at `assets/images/hero-kriztian-beltran.png`.
- Confirmed the existing mobile navigation JavaScript still passes syntax checking.
- Confirmed `prefers-reduced-motion` support remains in place.

### Issues Or Limitations

- LocalWP was not reachable from this environment at `http://kriztianbeltran-local.local/`, so browser-level visual confirmation must be completed in the running LocalWP app.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Micro Polish

### Files Changed

- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Changed the blue `Start a Project` CTA text to white for the header and matching hero primary CTA.
- Removed the eyebrow dot so the eyebrow displays only `CREATIVE BUSINESS PARTNER`.
- Increased trust-row SVG icon sizing while keeping icons blue, unboxed, and secondary to the text.
- Preserved the trust row as inline content on desktop with subtle dividers and a clean mobile layout.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed the header CTA and hero primary CTA use white text on the blue background.
- Confirmed the eyebrow pseudo-element rule was removed.
- Confirmed the trust-row icon SVGs are larger while remaining unboxed and blue.
- Confirmed no floating-card, preview-card, forced title-line, or trust-intro selectors remain in the live header, hero, or theme CSS files.

### Issues Or Limitations

- LocalWP was not reachable from this environment, so browser-level visual confirmation must be completed in the running LocalWP app.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Header + Hero Typography and Navigation Refinement

### Files Changed

- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Reduced hero headline weight from `800` to `700` for a cleaner premium look.
- Added subtle negative headline letter spacing and tightened line-height for a more modern rhythm.
- Kept supporting copy lighter with `font-weight: 400`.
- Removed pill/background styling from header nav active and hover states.
- Kept nav links padded for click area while making the visible style blue text plus underline.
- Increased trust-row icon sizing to make icons clearer while keeping them blue and unboxed.
- Reduced trust-row main label weight to `700` for readable but less chunky emphasis.

### Verification Performed

- Confirmed all edited files are inside `wp-content/themes/kriztian-portfolio`.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were edited.
- Confirmed the hero headline remains unchanged and uses `font-weight: 700`.
- Confirmed nav active state no longer uses a pill/background style.
- Confirmed nav active and hover states use blue text with the existing blue underline.
- Confirmed trust-row SVG icons are larger while remaining unboxed and blue.
- Confirmed CTA text remains white.
- Confirmed the hero still has one H1 and the hero image alt text remains intact.
- Confirmed the existing mobile navigation JavaScript still passes syntax checking.
- Confirmed no `800` or `900` font weights remain in `assets/css/components.css`.

### Issues Or Limitations

- LocalWP was not reachable from this environment, so browser-level visual confirmation must be completed in the running LocalWP app.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Precision Header Typography + Trust Icon Fix

### Files Changed

- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Set the rendered header nav selector `.main-navigation__link` to `font-weight: 500`, `font-size: 0.9375rem`, `letter-spacing: 0`, and `line-height: 1`.
- Removed nav font weight from the shared `.main-navigation__link, .site-header__cta` rule so the CTA styling no longer affects nav typography.
- Kept `.site-header__cta` independently weighted and preserved its blue background with white text.
- Reworked `.main-navigation__link::after` into a centered fixed-width underline: `2px` tall and `40px` wide.
- Kept `.main-navigation__link--active` as blue text only, with no pill or background style.
- Set `.hero-section__trust-icon svg` to `24px` base/mobile size and `30px` at the desktop breakpoint.
- Kept trust icons blue via `.hero-section__trust-icon` and `.hero-section__trust-icon svg`.
- Set trust item spacing to a clear `12px` icon/text gap.
- Set trust main labels to `font-weight: 600` and supporting labels to `font-weight: 400`.

### Verification Performed

- Confirmed the actual header nav markup uses `.main-navigation__link` and `.main-navigation__link--active`.
- Confirmed the exact selector for header nav font weight is `.main-navigation__link`.
- Confirmed the exact selector for the active nav underline is `.main-navigation__link::after`, activated by `.main-navigation__link--active::after`.
- Confirmed the exact selector for trust icon size is `.hero-section__trust-icon svg`.
- Confirmed no nav `font-weight: 700`, `800`, `900`, or `bold` rule remains.
- Confirmed no active nav background/pill rule remains.
- Confirmed trust SVG icons use CSS-equivalent `30px` width and height on desktop.
- Confirmed trust SVG icons use CSS-equivalent `24px` width and height on base/mobile.
- Confirmed CTA text remains white.
- Confirmed no new fake content was added.
- Confirmed the existing mobile navigation JavaScript still passes syntax checking.

### Issues Or Limitations

- LocalWP was not reachable from this environment, so browser-level visual confirmation must be completed in the running LocalWP app.
- PHP CLI and WP-CLI are not available in this environment, so PHP linting and runtime PHP error checks could not be completed here.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Final Header Typography Override

### Files Changed

- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Refined

- Added the requested final override block near the end of `assets/css/components.css`.
- Set normal header nav links to `font-weight: 400`.
- Set active header nav links to `font-weight: 500`.
- Reduced the active nav underline width to `34px`.
- Set the hero headline to `font-weight: 650`.
- Reduced desktop hero title size to `3.55rem`.
- Set trust icons to `2rem` base and `2.125rem` desktop.
- Added stronger trust icon SVG stroke width with `.hero-section__trust-icon svg *`.

### Verification Performed

- Confirmed only `assets/css/components.css` and `BUILD_LOG.md` were edited.
- Confirmed normal nav font weight is overridden to `400`.
- Confirmed active nav font weight is overridden to `500`.
- Confirmed hero title font weight is overridden to `650`.
- Confirmed trust icons are overridden to `32px` base and `34px` desktop.
- Confirmed trust icon SVG descendants receive `stroke-width: 2.75`.
- Confirmed no hero copy, header copy, hero image, or layout files were changed.

### Issues Or Limitations

- LocalWP was not reachable from this environment, so browser-level visual confirmation must be completed in the running LocalWP app.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: CSS Loading Debug Test

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Inspected

- Confirmed `inc/enqueue.php` enqueues theme CSS in this order:
  1. `assets/css/reset.css`
  2. `assets/css/variables.css`
  3. `assets/css/typography.css`
  4. `assets/css/layout.css`
  5. `assets/css/components.css`
  6. `assets/css/main.css`
- Confirmed each stylesheet is enqueued with dependencies on the previously enqueued stylesheet, so the order above is enforced.
- Confirmed asset versions are generated by `kriztian_portfolio_asset_version()` in `inc/helpers.php`.
- Confirmed the version/cache-busting method uses `filemtime()` when the asset file exists, with the theme version as fallback.
- Confirmed header nav markup uses `.main-navigation__link` and active state uses `.main-navigation__link--active`.
- Confirmed hero title markup uses `.hero-section__title`.
- Confirmed trust icon wrappers use `.hero-section__trust-icon`.
- Confirmed trust SVGs are inline `<svg viewBox="0 0 24 24" focusable="false">` elements with no explicit width or height attributes.

### Duplicate Or Conflicting Rules

- Confirmed the inspected selectors appear only in `assets/css/components.css` among the requested CSS files.
- Confirmed `assets/css/main.css` is the last-loaded stylesheet and did not previously contain these Header/Hero selectors.
- Confirmed `assets/css/components.css` contains multiple repeated override blocks for:
  - `.main-navigation__link`
  - `.main-navigation__link--active`
  - `.main-navigation__link::after`
  - `.hero-section__title`
  - `.hero-section__trust-icon`
  - `.hero-section__trust-icon svg`
- Confirmed the latest final Header/Hero overrides are currently near the bottom of `assets/css/components.css`, but `assets/css/main.css` still loads after it.

### Temporary Test Rule

- Added the requested temporary visible CSS test rule to the bottom of `assets/css/main.css`.
- The rule is:
  - `body::before`
  - content: `CSS TEST LOADED`
  - fixed red badge at bottom-left
- The test rule was intentionally not removed.

### Issues Or Limitations

- LocalWP was not reachable from this environment, so I could not visually confirm whether the red `CSS TEST LOADED` badge appears in the browser.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Final CSS Cleanup + Main Overrides

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Removed the temporary `body::before` CSS test rule from `assets/css/main.css`.
- Added the final Header + Hero visual override block to the bottom of `assets/css/main.css`.
- Moved the reliable final override target to `main.css` because `main.css` is the last-loaded stylesheet after `components.css`.
- Kept header copy, hero copy, hero image, layout, trust row content, and section structure unchanged.

### Verification Performed

- Confirmed the temporary `CSS TEST LOADED` rule is no longer present in `assets/css/main.css`.
- Confirmed final Header + Hero overrides are present at the bottom of `assets/css/main.css`.
- Confirmed `main.css` contains the final nav, CTA, hero title, trust icon, and trust label override selectors.
- Confirmed no WordPress core, `wp-admin`, `wp-includes`, plugin, or other theme files were modified.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Trust Row Icon Replacement

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Replaced the `5+ / Years Experience` star icon with a stroke-based medal/badge icon.
- Replaced the `Websites / Design + Development` filled monitor icon with a cleaner stroke-based monitor icon.
- Replaced the `Branding / Identity + Print` document/file icon with a stroke-based brand mark icon.
- Replaced the `Fast / Clear, Strategic Delivery` filled lightning icon with a stroke-based lightning icon.
- Updated all trust row SVGs to use:
  - `viewBox="0 0 24 24"`
  - `fill="none"`
  - `stroke="currentColor"`
  - `stroke-linecap="round"`
  - `stroke-linejoin="round"`
- Reduced the final trust SVG stroke override in `assets/css/main.css` from `2.75` to `2` for cleaner line-icon rendering.

### Verification Performed

- Confirmed the star icon was replaced.
- Confirmed the document/file icon was replaced.
- Confirmed all four trust icons now use consistent stroke-based inline SVG markup.
- Confirmed trust icon sizing remains controlled by CSS in `assets/css/main.css`.
- Confirmed trust row text content was not changed.
- Confirmed the trust row remains inline and was not converted into cards.
- Confirmed no header layout, hero layout, hero image, headline, supporting copy, CTA labels, or section structure was changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Portrait Effects + Line Icon Polish

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Refined the portrait background treatment using `main.css` overrides on `.hero-section__media::before` and `.hero-section__media::after`.
- Added a larger soft electric-blue radial glow behind the portrait upper body.
- Added a darker outer radial/elliptical halo behind the glow for cinematic depth.
- Added a subtle secondary blue glow near the upper portrait area.
- Kept the portrait image file and image markup unchanged.
- Replaced the trust row icon drawings with cleaner, consistent line-only SVGs:
  - Medal/badge outline for `5+ / Years Experience`
  - Monitor/browser outline for `Websites / Design + Development`
  - Brand mark outline for `Branding / Identity + Print`
  - Lightning outline for `Fast / Clear, Strategic Delivery`
- Kept icon sizing controlled by CSS and reduced stroke weight to `2` for a cleaner premium line style.

### Verification Performed

- Confirmed all four trust icons use inline SVG with `fill="none"` and `stroke="currentColor"`.
- Confirmed all four trust icons use `stroke-linecap="round"` and `stroke-linejoin="round"`.
- Confirmed no solid, filled, boxed, star, or document/file icons remain in the trust row.
- Confirmed trust row text content was not changed.
- Confirmed the trust row remains inline and was not converted into cards.
- Confirmed the hero portrait still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no header layout, hero layout, hero image file, headline, supporting copy, CTA text, trust row text, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Screen Panels + Large-Screen Spacing Revision

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Added decorative screen panel markup inside `.hero-section__media` before the portrait image:
  - `.hero-section__screen-panels`
  - `.hero-section__screen-panel`
  - `.hero-section__screen-panel--one`
  - `.hero-section__screen-panel--two`
  - `.hero-section__screen-panel--three`
- Marked the decorative screen panel wrapper with `aria-hidden="true"`.
- Added CSS-only dark-blue translucent website/browser-style panels behind the portrait.
- Positioned screen panels above the glow layers and below the portrait image.
- Added internal panel line/block details with `::before` and `::after`.
- Hid screen panels below `900px` to keep mobile clean.
- Refined large-screen spacing in `main.css` by overriding `.hero-section__inner` at `1200px+`.
- Reduced the large-screen top gap by setting `.hero-section__inner` to `align-items: start`, `min-height: auto`, and a smaller `padding-block-start`.
- Added a tall-screen spacing cap for `1200px+` and `850px+` viewport height.
- Kept trust icons outline-only with consistent inline SVG markup and `stroke-width: 2.1`.

### Verification Performed

- Confirmed screen panels were added with the exact classes listed above.
- Confirmed screen panels are `aria-hidden`.
- Confirmed screen panels are before the portrait image in the markup, with CSS placing them behind the portrait.
- Confirmed no fake screenshots, fake logos, external images, floating cards, parallax, or animation were added.
- Confirmed panels are hidden on mobile with `@media (max-width: 899px)`.
- Confirmed the spacing driver was the desktop `.hero-section__inner` `min-height: calc(100svh - var(--site-header-height))`, `align-items: center`, and content padding from `layout.css`.
- Confirmed large-screen spacing is reduced through final overrides in `assets/css/main.css`.
- Confirmed all four trust icons remain outline-only with `fill="none"` and `stroke="currentColor"`.
- Confirmed no solid fills or boxed icons were added.
- Confirmed trust row remains inline and was not converted into cards.
- Confirmed the portrait image still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no hero layout redesign, fake content, header layout changes, hero headline changes, copy changes, CTA changes, trust text changes, or nav label changes were made.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Visual Correction - Website Panels, Outline Icons, Lighter Buttons

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Updated

- Expanded the decorative screen panel markup with abstract website/browser details:
  - `.hero-section__screen-bar`
  - `.hero-section__screen-line`
  - `.hero-section__screen-line--a`
  - `.hero-section__screen-line--b`
  - `.hero-section__screen-block`
- Refined screen panel CSS so the panels read more like premium floating browser cards:
  - browser/header bar
  - subtle abstract content lines
  - soft content blocks
  - dark-blue translucent surface
  - subtle blue border and lightweight blue shadow
- Replaced all four trust icon SVGs with the requested true outline icon structures:
  - outline award medal
  - outline browser/monitor
  - outline layers/brand mark
  - outline lightning
- Updated all trust SVGs to include `aria-hidden="true"`, `fill="none"`, `stroke="currentColor"`, `stroke-width="2"`, `stroke-linecap="round"`, and `stroke-linejoin="round"`.
- Added final CSS forcing trust icon SVG fills to `none !important`.
- Kept trust icon stroke at `2`, avoiding chunky `2.75` strokes.
- Set header CTA and hero CTA button font weights to `600` in final overrides.
- Aligned the older component button and trust icon CSS with the final override intent to avoid stale conflicting rules.

### Verification Performed

- Confirmed screen panels include browser bars, abstract content lines, and content blocks.
- Confirmed screen panels remain decorative and `aria-hidden`.
- Confirmed no fake screenshots, fake logos, readable fake text, external images, animation, or parallax were added.
- Confirmed screen panels remain behind the portrait and hidden on mobile.
- Confirmed all four trust icons are true outline-only SVGs.
- Confirmed all trust SVGs use `fill="none"` and `stroke="currentColor"`.
- Confirmed CSS forces trust icon SVG fill to `none`.
- Confirmed no solid-looking star, document/file, solid diamond, filled monitor, or filled lightning icons remain in the trust row markup.
- Confirmed desktop trust icon size remains controlled by CSS at `2.25rem`.
- Confirmed mobile trust icon size remains controlled by CSS at `1.75rem`.
- Confirmed CTA button font weight is `600` in the final loaded CSS.
- Confirmed primary button text remains white.
- Confirmed the portrait image still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no hero/header layout redesign, hero copy change, header copy change, CTA text change, trust text change, nav label change, or hero image change was made.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Final Correction - Thin Icons, Lighter Buttons, Real Screenshot Panels

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `assets/css/components.css`
- `BUILD_LOG.md`

### What Was Updated

- Replaced the generic hero panel placeholder paths with real local screenshot assets:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Kept the hero panel rendering gated by `file_exists()` so no broken image panels display if assets are missing.
- Kept the screenshot panels decorative with `aria-hidden="true"` and hidden on mobile.
- Removed the abstract line/block panel treatment from the rendered hero markup.
- Kept all four trust icons as inline SVG, outline-only, unboxed icons.
- Set all trust SVG markup to `fill="none"`, `stroke="currentColor"`, and `stroke-width="1.5"`.
- Forced final trust icon CSS in `assets/css/main.css` to use `fill: none !important`, `stroke: currentColor !important`, `stroke-width: 1.5 !important`, and `vector-effect: non-scaling-stroke`.
- Aligned the older component-level trust icon fallback stroke from `2` to `1.5`.
- Kept final hero CTA button font weight light at `400`, while keeping the header CTA at `500`.
- Confirmed primary CTA text remains white.

### Verification Performed

- Confirmed the local hero image still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed the portrait image file was not changed.
- Confirmed no hero text, CTA text, trust row text, nav labels, or hero layout redesign was introduced.
- Confirmed no `stroke-width: 2.75`, `stroke-width: 2.1`, `stroke-width: 2;`, or SVG `stroke-width="2"` remains in the checked hero trust icon CSS/markup.
- Confirmed all four trust SVGs use `fill="none"`, `stroke="currentColor"`, and `stroke-width="1.5"`.
- Confirmed the real screenshot panel paths exist locally.
- Confirmed no abstract `.hero-section__screen-bar`, `.hero-section__screen-line`, or `.hero-section__screen-block` markup remains.
- Could not run PHP lint because the local shell does not have a `php` executable available.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Micro-Polish - Smaller Slanted Screenshot Cards and Arc Lines

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Increased the decorative portrait background screenshots from three to five cards.
- Kept the cards using real local screenshot assets, with reuse where needed:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Reduced screenshot card sizing to smaller `clamp()` widths around the requested range.
- Increased card rotation variety with slanted placements at `-12deg`, `10deg`, `-8deg`, `14deg`, and `-6deg`.
- Added decorative `.hero-section__line-effects` markup with three subtle ellipse/arc line spans.
- Layered effects so glow remains deepest, arc lines sit above the glow, screenshot cards sit above the lines, and the portrait remains on top.
- Hid both screenshot cards and arc line effects on mobile below `900px`.

### Verification Performed

- Confirmed five screenshot card classes are present:
  - `.hero-section__screen-panel--one`
  - `.hero-section__screen-panel--two`
  - `.hero-section__screen-panel--three`
  - `.hero-section__screen-panel--four`
  - `.hero-section__screen-panel--five`
- Confirmed `.hero-section__line-effects` is decorative and uses `aria-hidden="true"`.
- Confirmed the line effects use thin blue borders, transparent backgrounds, and low opacity.
- Confirmed the portrait image still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no hero headline, supporting copy, CTA text, trust text, header, nav labels, colors, or overall hero layout were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Panels Correction - Mockup-Style Placement

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Confirmed the mockup reference exists at `assets/images/references/hero-mockup-reference.png.png`.
- Reworked only the portrait background effects to move away from sticker-like thumbnails.
- Kept five real screenshot panels behind the portrait using the approved local assets:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Enlarged the screenshot panels so they read more like dark background website screens.
- Reduced panel visibility with lower opacity, darker brightness, and lower saturation.
- Distributed panels around the portrait:
  - upper-left behind shoulder
  - upper-right behind head/shoulder
  - mid-left behind torso
  - mid-right behind body/arm area
  - lower-right partially visible
- Reduced panel rotations to calmer cinematic angles:
  - `-6deg`
  - `4deg`
  - `-4deg`
  - `6deg`
  - `-3deg`
- Added a fourth subtle orbit/arc line behind the portrait.
- Kept layering as glow, arc lines, screenshot panels, then portrait.
- Kept panels and arc lines hidden on mobile below `900px`.

### Verification Performed

- Confirmed the panels use larger `clamp()` widths instead of small thumbnail sizing.
- Confirmed the screenshot image filter is darker and more desaturated with `brightness(0.38)` and `saturate(0.55)`.
- Confirmed panel opacity is within the requested subtle range.
- Confirmed `.hero-section__image` remains above panels with a higher `z-index`.
- Confirmed four arc lines exist in `.hero-section__line-effects`.
- Confirmed `.hero-section__line-effects` is decorative and uses `aria-hidden="true"`.
- Confirmed the mobile media query hides both `.hero-section__screen-panels` and `.hero-section__line-effects`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA text, trust row, nav labels, or broader colors were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Thumbnails Rework - Three Embedded UI Screens

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Reduced the portrait background screenshot panels from five to three.
- Kept only the approved real local screenshot assets:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Reduced orbit/arc lines from four to three.
- Reworked panel styling so the screenshots feel like dark embedded background UI screens instead of readable sticker thumbnails.
- Increased panel sizing to larger `clamp()` widths:
  - Panel 1: `20rem` to `22.5rem`
  - Panel 2: `21.25rem` to `23.75rem`
  - Panel 3: `18.75rem` to `21.25rem`
- Darkened and muted screenshots with `brightness(0.32)`, `contrast(0.95)`, and `saturate(0.45)`.
- Added a subtle dark overlay to each panel with `.hero-section__screen-panel::after`.
- Adjusted panel placement:
  - upper-left behind the subject
  - upper-right behind the head/shoulder
  - lower-right behind the arms/body
- Kept panels behind the portrait and hidden on mobile below `900px`.

### Verification Performed

- Confirmed only three screenshot image paths remain in `template-parts/hero.php`.
- Confirmed only `.hero-section__screen-panel--one`, `.hero-section__screen-panel--two`, and `.hero-section__screen-panel--three` remain in the checked markup/CSS.
- Confirmed no `.hero-section__screen-panel--four` or `.hero-section__screen-panel--five` selectors remain.
- Confirmed three arc line spans remain in `.hero-section__line-effects`.
- Confirmed the panel image filter uses `brightness(0.32) contrast(0.95) saturate(0.45)`.
- Confirmed panels use a subtle `rgba(10, 132, 255, 0.12)` border and `1.125rem` border radius.
- Confirmed `.hero-section__screen-panels` remains below `.hero-section__image` in the layer order.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Effects Rebuild - Perspective Panels and Glowing Orbits

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Confirmed the mockup reference exists at `assets/images/references/hero-mockup-reference.png.png`.
- Kept the portrait background panel count to three using the approved real local assets:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Rebuilt the panel presentation from flat rotated cards to perspective-tilted UI screens.
- Added `perspective: 1100px` and `transform-style: preserve-3d` to `.hero-section__screen-panels`.
- Updated each panel to use `translate3d()`, `rotateX()`, `rotateY()`, and `rotateZ()`.
- Darkened panel imagery with `brightness(0.3)`, `contrast(0.95)`, and `saturate(0.45)`.
- Added stronger dark/blue overlay treatment to `.hero-section__screen-panel::after`.
- Rebuilt the orbit line layer with four large glowing elliptical lines.
- Added glow to orbit lines with outer and inset blue `box-shadow`.
- Set explicit layer order:
  - hero media glow: `z-index: 0`
  - orbit lines: `z-index: 1`
  - perspective panels: `z-index: 2`
  - portrait image: `z-index: 3`
- Kept `.hero-section__media` positioned, isolated, and overflow-visible.
- Kept panels and orbit lines hidden on mobile below `900px`.

### Verification Performed

- Confirmed no five-panel setup is present in the checked markup.
- Confirmed the panel wrapper uses `perspective` and `preserve-3d`.
- Confirmed all three panels use `rotateX()`, `rotateY()`, and `rotateZ()`.
- Confirmed panels remain dark, muted, and behind the portrait.
- Confirmed four orbit line spans exist in `template-parts/hero.php`.
- Confirmed orbit lines use large elliptical dimensions, low opacity, and blue glow via `box-shadow`.
- Confirmed the layer order is glow, orbit lines, panels, portrait.
- Confirmed the mobile media query hides `.hero-section__screen-panels` and `.hero-section__line-effects`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, nav labels, or broader colors were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Effects Cleanup - Minimal Panels and Lines

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Kept only three perspective screenshot panels using the approved real local assets:
  - `assets/images/hero-panels/ADC.jpg`
  - `assets/images/hero-panels/Carissa Hills.jpeg`
  - `assets/images/hero-panels/Vector-Vest.jpg`
- Reduced orbit line markup from four spans to two spans.
- Removed the `.hero-section__line--three` and `.hero-section__line--four` CSS selectors.
- Moved panels farther outward from the portrait center:
  - Panel 1: `left: -18%`, `top: 20%`
  - Panel 2: `right: -10%`, `top: 11%`
  - Panel 3: `right: -16%`, `bottom: 7%`
- Kept perspective transforms while pushing panels deeper with `translate3d()` values of `-60px`, `-50px`, and `-70px`.
- Darkened panel images further with `brightness(0.26)`, `contrast(0.9)`, and `saturate(0.38)`.
- Reduced panel opacity to `0.16`, `0.18`, and `0.15`.
- Reduced orbit line visibility with a thinner blue border, softer glow, and lower opacity.
- Preserved the existing layer order: glow, orbit lines, panels, portrait.

### Verification Performed

- Confirmed only three panel image paths remain in `template-parts/hero.php`.
- Confirmed only `.hero-section__line--one` and `.hero-section__line--two` remain in the checked markup/CSS.
- Confirmed `.hero-section__line--three` and `.hero-section__line--four` are no longer present.
- Confirmed the panel transforms still use `translate3d()`, `rotateX()`, `rotateY()`, and `rotateZ()`.
- Confirmed the mobile media query still hides `.hero-section__screen-panels` and `.hero-section__line-effects`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, nav labels, or broader colors were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Effects Asset Swap - Optimized WebP

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Confirmed `assets/images/hero-bg-effects.webp` exists.
- Removed the CSS-generated hero screen panel markup from `template-parts/hero.php`.
- Removed the CSS-generated orbit line markup from `template-parts/hero.php`.
- Removed the unused `$hero_panel_images` setup from `template-parts/hero.php`.
- Added the decorative `.hero-section__visual-effects` wrapper before the portrait image.
- Added the optimized WebP effect image:
  - `assets/images/hero-bg-effects.webp`
- Removed the old `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, and `.hero-section__line` CSS from `assets/css/main.css`.
- Added CSS positioning for `.hero-section__visual-effects` behind the portrait.
- Kept `.hero-section__image` above the effect layer with `z-index: 3`.
- Updated the mobile media query to hide `.hero-section__visual-effects` below `900px`.

### Verification Performed

- Confirmed only `.hero-section__visual-effects` remains in the checked hero background effect markup/CSS.
- Confirmed no `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, or `.hero-section__line` selectors remain in `template-parts/hero.php` or `assets/css/main.css`.
- Confirmed the WebP effect layer is decorative with `aria-hidden="true"` and empty image alt text.
- Confirmed the effect image uses `decoding="async"`.
- Confirmed the portrait image still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Effects PNG Placement Fix

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Temporarily changed the hero background effect image reference to a PNG filename during this pass.
- Kept the decorative `.hero-section__visual-effects` wrapper before the portrait image.
- Updated `.hero-section__visual-effects` placement to `inset: -18% -24% -10% -22%`.
- Added `opacity: 0.92` to the visual effects layer.
- Added `object-position: center` to the effect image.
- Kept `.hero-section__image` positioned above the effect layer with `z-index: 3`.
- Kept the mobile rule hiding `.hero-section__visual-effects` below `900px`.
- Did not reintroduce CSS-generated screen panels or orbit lines.

### Verification Performed

- Confirmed the temporary PNG filename was not present in the theme assets folder.
- Confirmed `assets/images/hero-bg-effects.webp` is still present.
- Confirmed no `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, or `.hero-section__line` selectors remain in `template-parts/hero.php` or `assets/css/main.css`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Effects Final Filename Fix

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Corrected the decorative hero background effects image back to `assets/images/hero-bg-effects.webp`.
- Kept the `.hero-section__visual-effects` wrapper before the portrait image.
- Updated `.hero-section__visual-effects` placement to `inset: -22% -34% -14% -28%`.
- Updated `.hero-section__visual-effects` opacity to `0.9`.
- Kept the effects image set to `object-fit: contain`, `object-position: center`, and `display: block`.
- Kept `.hero-section__image` above the effects layer with `z-index: 3`.
- Kept the mobile rule hiding `.hero-section__visual-effects` below `900px`.
- Did not reintroduce CSS-generated screen panels or orbit lines.

### Verification Performed

- Confirmed `assets/images/hero-bg-effects.webp` exists.
- Confirmed the temporary PNG filename is no longer referenced in the checked theme files.
- Confirmed `.hero-section__visual-effects` remains behind the portrait at `z-index: 1`.
- Confirmed `.hero-section__image` remains on top at `z-index: 3`.
- Confirmed no `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, or `.hero-section__line` selectors remain in `template-parts/hero.php` or `assets/css/main.css`.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Hero Background Final Cleanup - CSS-Only Glow

### Files Changed

- `template-parts/hero.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Removed the `.hero-section__visual-effects` image markup from `template-parts/hero.php`.
- Removed the `.hero-section__visual-effects` and `.hero-section__visual-effects img` CSS from `assets/css/main.css`.
- Removed active references to the hero background effects image asset.
- Kept the portrait supported only by CSS pseudo-element glow layers on `.hero-section__media`.
- Updated `.hero-section__media::before` to a premium blue radial glow.
- Updated `.hero-section__media::after` to a subtle dark radial depth layer.
- Kept `.hero-section__image` above the CSS glow layers with `z-index: 3`.
- Did not reintroduce screenshot panels, orbit line markup, fake UI cards, or background image files.

### Verification Performed

- Confirmed `.hero-section__visual-effects` markup is removed from `template-parts/hero.php`.
- Confirmed no `hero-bg-effects` image asset is referenced in `template-parts/hero.php` or `assets/css/main.css`.
- Confirmed no `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, or `.hero-section__line` selectors remain in `template-parts/hero.php` or `assets/css/main.css`.
- Confirmed `.hero-section__media::before` and `.hero-section__media::after` provide the active CSS-only portrait background support.
- Confirmed no header, hero layout, portrait image, headline, supporting copy, CTA buttons, trust row, or nav labels were changed.

### Recommended Next Sprint

- Sprint 4 - Business Problems Section.

## 2026-07-08: Sprint 4 - Business Problems Section

### Files Changed

- `front-page.php`
- `template-parts/business-problems.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Business Problems section immediately after the Hero section on the homepage.
- Created `template-parts/business-problems.php`.
- Added the section ID `solutions`.
- Added one clear section H2:
  - `Your business deserves more than just a good-looking website.`
- Added the approved eyebrow and supporting copy.
- Added six business problem cards:
  - Outdated Online Presence
  - Weak Brand Identity
  - Unclear Message
  - Slow Creative Execution
  - Low Trust and Credibility
  - No Clear Creative System
- Added inline SVG outline icons for all six cards.
- Added responsive dark premium styling in `assets/css/main.css`.
- Added a 3-column desktop grid, 2-column tablet grid, and 1-column mobile stack.
- Kept the section CSS lightweight with no JavaScript and no external libraries.

### Verification Performed

- Read the requested project/design docs before implementation.
- Confirmed `front-page.php` loads `template-parts/business-problems` immediately after `template-parts/hero`.
- Confirmed the section uses `id="solutions"` and `aria-labelledby`.
- Confirmed there is one H2 in `template-parts/business-problems.php`.
- Confirmed the problem data contains six titles, six descriptions, and six icon keys.
- Confirmed cards render as `article` elements from the six-item problem array.
- Confirmed icons are inline SVG output inside an `aria-hidden="true"` wrapper.
- Confirmed no JavaScript files were edited or added.
- Confirmed no CSS-generated hero panels, orbit lines, or hero background image effects were reintroduced.
- Confirmed this sprint did not edit `header.php` or `template-parts/hero.php`.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

### Recommended Next Sprint

- Sprint 5 - Why Work With Me Section.

## 2026-07-08: Sprint 4 Micro Polish - Business Problems Section

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Slightly reduced the Business Problems heading measure from `760px` to `700px`.
- Slightly reduced the desktop heading size from `2.5rem` to `2.375rem`.
- Kept the supporting paragraph aligned with the heading by tightening its max width to `680px`.
- Added more bottom spacing to the section:
  - Mobile/default bottom padding now uses `var(--space-20)`.
  - Desktop bottom padding now uses `var(--space-24)`.
- Kept the existing dark card style and 3-column desktop grid.

### Verification Performed

- Confirmed the section ID remains `solutions`.
- Confirmed the section still has one H2.
- Confirmed the problem data still contains six card titles.
- Confirmed `front-page.php` still loads Business Problems immediately after Hero.
- Confirmed no content, card count, icons, Header, Hero, navigation, or layout structure were intentionally changed.

### Recommended Next Sprint

- Sprint 5 - Why Work With Me Section.

## 2026-07-08: Sprint 5 - Services / Solutions Section

### Files Changed

- `front-page.php`
- `template-parts/services.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Services / Solutions section immediately after the Business Problems section on the homepage.
- Created `template-parts/services.php`.
- Added the section ID `services`.
- Added one clear section H2:
  - `Creative solutions built to help your business look credible and grow.`
- Added the approved eyebrow and supporting copy.
- Added six service cards:
  - Website Design & Development
  - Branding & Visual Identity
  - UI/UX & Digital Experience
  - Marketing & Social Media Creatives
  - Print-Ready Creative Work
  - Creative Systems & Support
- Added inline SVG outline icons for all six service cards.
- Added semantic `ul` / `li` includes lists for each service card.
- Added responsive dark premium styling in `assets/css/main.css`.
- Added a 3-column desktop grid, 2-column tablet grid, and 1-column mobile stack.
- Kept the section CSS lightweight with no JavaScript, no images, and no external libraries.

### Verification Performed

- Read the requested project/design docs before implementation.
- Confirmed `front-page.php` loads `template-parts/services` immediately after `template-parts/business-problems`.
- Confirmed the section uses `id="services"` and `aria-labelledby`.
- Confirmed there is one H2 in `template-parts/services.php`.
- Confirmed the service data contains six titles, six descriptions, six icon entries, and six includes arrays.
- Confirmed cards render as `article` elements from the six-item service array.
- Confirmed icons are inline SVG output inside an `aria-hidden="true"` wrapper.
- Confirmed includes lists use semantic `ul` and `li` markup.
- Confirmed no JavaScript files were edited or added.
- Confirmed no external icon libraries, images, fake results, fake logos, or fake content were added.
- Confirmed this sprint did not edit `header.php`, `template-parts/hero.php`, or `template-parts/business-problems.php`.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.
- Could not run PHP lint because the local shell does not have a `php` executable available.

### Recommended Next Sprint

- Sprint 6 - Why Work With Me Section.

## V2 production | 2284168
- WordPress confirmed 31 new attachments and 19 showcases after correcting two conflicting source keys. Existing release media mapped by attachment IDs. Original metadata snapshot retained. No database replacement.
- Public HTTPS: 744 route/width/theme checks, 48 gallery interactions, mobile menu, history, theme persistence and validation passed. Confirmed actual CF7 inquiry receipt in Gmail.
- First mobile Lighthouse: 93/100/100/100, LCP 3.2s, CLS 0. Follow-up: preload only the selected portrait and increase light-theme archive back-link contrast.

## Portfolio V2 | LocalWP staging
- Checkpoint c5f6806. Preserved original case sections and post slugs; selective media import and rollback snapshot kept outside Git.
- Category-first library, dedicated project records, ordered device galleries, native dialog with zoom, keyboard pan, swipe and focus restoration. Updated light portrait, logo filter, trust spacing, select and theme control.
- Staged 18 creative projects plus NestBalance. No unverified demo destinations. Existing CF7, SMTP and inquiry guard settings unchanged.
- Chromium: 31 routes including 404 x 12 widths x 2 themes; no horizontal overflow, unexpected status, missing H1 or image decode failures. 48 device/gallery checks; mobile navigation, history, validation and light reload checked. PHP and JS syntax and diff checks passed. Production verification tracked separately.

## 2026-07-08: Sprint 9 - Real Testimonials Section

### Files Changed

- `front-page.php`
- `template-parts/testimonials.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Testimonials section immediately after Featured Work on the homepage.
- Added the section ID `testimonials`.
- Replaced the previous testimonials placeholder with three real client testimonials:
  - Bob Herring, Responsive Design Studio
  - Annette Tonkin, Thinking Physio
  - Nicolene Steward, Let's Revamp
- Added semantic testimonial markup using `section`, `article`, `blockquote`, `footer`, and `cite`.
- Added a subtle inline SVG quote icon for each card with `aria-hidden="true"`.
- Added dark premium responsive styling:
  - 3 testimonial cards on desktop
  - 2-column tablet layout
  - 1-column mobile layout
- Avoided fake stars, ratings, logos, avatars, screenshots, client names, or results.
- Added no JavaScript, external libraries, or new images.

### Verification Performed

- Confirmed `front-page.php` loads `template-parts/testimonials.php` immediately after `template-parts/featured-work.php`.
- Confirmed the section ID is `testimonials`.
- Confirmed the section has one H2.
- Confirmed three real testimonial data entries were added.
- Confirmed testimonial markup uses `blockquote`, `footer`, and `cite`.
- Confirmed no fake star, rating, logo, avatar, image, or asset references exist in `template-parts/testimonials.php`.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, and Featured Work files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.
- PHP lint was not run because the local shell does not currently expose a `php` executable.

### Recommended Next Sprint

- Sprint 10 - Contact / Start a Project Section.

## 2026-07-08: Testimonials Revision - Final 4 Real Testimonials

### Files Changed

- `template-parts/testimonials.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Updated the Testimonials section to use exactly four real testimonials.
- Added Jay Jackson's testimonial as the fourth homepage testimonial.
- Added local testimonial photos from `assets/images/testimonials/`:
  - `bob-herring.jpg`
  - `annette-tonkin.jpg`
  - `nicolene-steward.jpg`
  - `jay-jackson.jpg`
- Updated the author row to include a circular local photo, name, and role/company.
- Added image accessibility/performance attributes:
  - meaningful `alt` text using the person's name
  - `width="64"`
  - `height="64"`
  - `loading="lazy"`
  - `decoding="async"`
- Updated the testimonials grid to a clean 2-column layout on tablet and desktop, creating a 2x2 desktop composition.
- Kept mobile at one column.
- Kept cards equal height and preserved the dark premium card style.

### Verification Performed

- Confirmed the Testimonials section data contains exactly four testimonial entries.
- Confirmed the desktop/tablet CSS uses `grid-template-columns: repeat(2, minmax(0, 1fr))`.
- Confirmed all four expected local photo files exist in `assets/images/testimonials/`.
- Confirmed photos are loaded through `get_template_directory_uri() . '/assets/images/testimonials/'`.
- Confirmed no external image URLs are used in `template-parts/testimonials.php`.
- Confirmed no fake stars, ratings, logos, avatars, fake names, or fake testimonials were added.
- Confirmed testimonial text, names, and role/company values match the requested content.
- Confirmed the image markup includes alt text, width, height, lazy loading, and async decoding.
- Confirmed no JavaScript or external libraries were added.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, and Featured Work files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Sprint 10 - Contact / Start a Project Section

### Files Changed

- `front-page.php`
- `template-parts/contact.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Contact / Start a Project section immediately after Testimonials.
- Added the section ID `contact`.
- Replaced the previous contact placeholder template with the final CTA section.
- Added one clear H2:
  - `Need a website, brand visuals, or creative support for your business?`
- Added the requested supporting copy, primary CTA, secondary CTA, email, location, and services note.
- Added the primary CTA mailto link:
  - `mailto:hello@kriztianbeltran.com?subject=Project%20Inquiry%20from%20Portfolio%20Website`
- Added the secondary CTA link to `#work`.
- Added a dark premium final conversion panel with:
  - two-column desktop layout
  - stacked mobile layout
  - subtle CSS-only blue glow
  - right-side contact details panel
- Added no JavaScript, external libraries, or new image assets.

### Verification Performed

- Confirmed `front-page.php` loads `template-parts/contact.php` immediately after `template-parts/testimonials.php`.
- Confirmed the section ID is `contact`.
- Confirmed the section has one H2.
- Confirmed the primary CTA uses the requested mailto project inquiry link.
- Confirmed the secondary CTA links to `#work`.
- Confirmed decorative glow markup is marked `aria-hidden="true"`.
- Confirmed no `<img>`, new image assets, JavaScript, external URLs, or external libraries were added for this section.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, and Testimonials files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Contact Section Revision - Email and Location

### Files Changed

- `template-parts/contact.php`
- `BUILD_LOG.md`

### What Was Updated

- Updated the contact email from `hello@kriztianbeltran.com` to `iankriz08@gmail.com`.
- Updated the primary Start a Project mailto target to use `iankriz08@gmail.com`.
- Updated the displayed location to:
  - `Quezon City, Metro Manila, Philippines 1121 · Available for remote projects`
- Kept the contact section layout, styling, CTA text, secondary CTA link, and services note unchanged.

### Verification Performed

- Confirmed `template-parts/contact.php` contains `iankriz08@gmail.com`.
- Confirmed `template-parts/contact.php` no longer contains `hello@kriztianbeltran.com`.
- Confirmed the Start a Project mailto is generated from `iankriz08@gmail.com`.
- Confirmed the displayed location is `Quezon City, Metro Manila, Philippines 1121 · Available for remote projects`.
- Confirmed the secondary CTA still links to `#work`.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, or Testimonials files were intentionally modified.

## 2026-07-08: Sprint 11 - Footer Section

### Files Changed

- `footer.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Rebuilt the site footer as a clean premium dark footer.
- Used the existing local logo asset from `assets/images/logo-kriztian-beltran.png`.
- Added the requested brand description:
  - `Web Designer, Graphic Designer, and Front-End Developer helping businesses build credible websites, brand visuals, and creative systems.`
- Added footer navigation links:
  - Work -> `#work`
  - Services -> `#services`
  - Process -> `#process`
  - Testimonials -> `#testimonials`
  - Contact -> `#contact`
- Added contact details:
  - `iankriz08@gmail.com`
  - `Quezon City, Metro Manila, Philippines`
- Added text social links for LinkedIn, Facebook, and Portfolio using `href="#"` because no real URLs are defined in the theme.
- Added the optional line `Design + Dev + Tech`.
- Added the copyright line:
  - `© 2026 Kriztian Beltran. All rights reserved.`
- Added responsive footer styling:
  - 3-column desktop layout
  - stacked mobile layout
  - subtle top border
  - consistent blue accent and focus states
- Added no JavaScript, external libraries, or new image assets.

### Verification Performed

- Confirmed `footer.php` contains one semantic `<footer>` element.
- Confirmed the footer includes brand/logo, description, navigation, contact, social links, and copyright.
- Confirmed the footer navigation links point to the requested page anchors.
- Confirmed no external social URLs were invented.
- Confirmed no JavaScript or external libraries were added.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, or Contact files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.
- PHP lint was not run because the local shell does not currently expose a `php` executable.

## 2026-07-08: Sprint 11 Revision - Contact CTA and Footer Visual Quality

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Refined the Contact section styling so it no longer reads as a heavy boxed dashboard card.
- Removed the outer card background, border, rounded container, and heavy shadow from the contact panel styling.
- Kept the two-column desktop layout with content on the left and contact details on the right.
- Kept the subtle CSS-only blue glow/background treatment.
- Converted the right-side contact details into a lightweight divided list instead of a heavy card.
- Reduced contact detail value weights so email, location, and services use normal readable typography.
- Kept the Start a Project CTA and View My Work CTA unchanged.
- Improved the Footer visual quality with:
  - more vertical padding
  - wider, cleaner 3-column desktop layout
  - wider brand column
  - properly sized logo
  - lighter body/link typography
  - more balanced footer bottom spacing
- Kept existing footer content and placeholder social `href="#"` values because no real social URLs are defined in the theme.

### Verification Performed

- Confirmed the contact panel CSS no longer applies a heavy outer background, border, border radius, or box shadow.
- Confirmed the Contact section uses subtle background/glow styling only.
- Confirmed contact detail values use `font-weight: 400`.
- Confirmed Start a Project still uses the `iankriz08@gmail.com` project inquiry mailto generated in `template-parts/contact.php`.
- Confirmed View My Work still links to `#work`.
- Confirmed the footer still uses one semantic `<footer>` element.
- Confirmed footer spacing and desktop grid were improved in `assets/css/main.css`.
- Confirmed no fake social URLs were invented.
- Confirmed no JavaScript or external libraries were added.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, and Testimonials files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Footer Revision - Real Social Links and Inline SVG Icons

### Files Changed

- `footer.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Replaced placeholder footer social links with real links:
  - LinkedIn: `https://www.linkedin.com/in/kriztianbeltran/?skipRedirect=true`
  - Facebook: `https://www.facebook.com/nomadkriztian`
  - TikTok: `https://www.tiktok.com/@zirk_1208`
  - WhatsApp: `https://wa.me/639173146983`
- Added WhatsApp contact number under the footer contact details:
  - `+63 917 314 6983`
- Kept footer email as `iankriz08@gmail.com`.
- Added small inline SVG icons before each social/contact label.
- Marked SVG icon wrappers with `aria-hidden="true"`.
- Added `target="_blank"` and `rel="noopener noreferrer"` to external social/contact links.
- Added lightweight CSS for social icon sizing, alignment, wrapping, and hover color.
- Added no JavaScript, image icons, Font Awesome, or external icon libraries.

### Verification Performed

- Confirmed the LinkedIn link uses the real requested URL.
- Confirmed the Facebook link uses the real requested URL.
- Confirmed the TikTok link uses the real requested URL.
- Confirmed WhatsApp links use `https://wa.me/639173146983`.
- Confirmed footer social/contact links include inline SVG icons.
- Confirmed no `href="#"` placeholder social links remain in `footer.php`.
- Confirmed no Font Awesome or external icon library references were added.
- Confirmed no JavaScript was added.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, and Contact CTA layout were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Footer Contact/Social Polish - Spacing and Contact Icons

### Files Changed

- `footer.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Reworked the footer contact area into three consistent icon/text rows:
  - email
  - WhatsApp number
  - location
- Added an inline SVG email icon.
- Kept the inline SVG WhatsApp icon in the contact area.
- Added an inline SVG location pin icon for the address row.
- Removed WhatsApp from the Social links list.
- Kept Social links limited to:
  - LinkedIn
  - Facebook
  - TikTok
- Added clearer spacing between the contact details and the Social heading.
- Improved contact/social icon alignment and spacing.
- Kept all icons inline SVG with decorative wrappers marked `aria-hidden="true"`.
- Added no JavaScript, image icons, Font Awesome, or external icon libraries.

### Verification Performed

- Confirmed WhatsApp was removed from the Social links list.
- Confirmed WhatsApp remains only in the contact details.
- Confirmed the address/location row has an inline SVG location icon.
- Confirmed the email row has an inline SVG email icon.
- Confirmed the WhatsApp row has an inline SVG WhatsApp icon.
- Confirmed the Social area has additional spacing below the contact rows.
- Confirmed Social links only include LinkedIn, Facebook, and TikTok.
- Confirmed all Social links use the requested real URLs.
- Confirmed no `href="#"` placeholder links remain in `footer.php`.
- Confirmed no external icon library, image icons, or JavaScript were added.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, or Contact CTA section files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Footer Social Polish - Icon-Only Links

### Files Changed

- `footer.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Converted Footer Social links to icon-only links.
- Removed visible LinkedIn, Facebook, and TikTok text labels from the Social list.
- Added accessible `aria-label` values to each icon-only social link:
  - `LinkedIn`
  - `Facebook`
  - `TikTok`
- Kept the existing real social URLs.
- Kept `target="_blank"` and `rel="noopener noreferrer"` on external social links.
- Kept WhatsApp out of the Social links list.
- Added circular icon button styling:
  - 40px button size
  - subtle border
  - muted default icon color
  - blue hover/focus border, icon color, glow, and background
- Added no JavaScript, image icons, Font Awesome, or external icon libraries.

### Verification Performed

- Confirmed the Social links are icon-only.
- Confirmed visible LinkedIn, Facebook, and TikTok text labels were removed from the Social list.
- Confirmed each Social link has an accessible `aria-label`.
- Confirmed Social links use the real requested URLs.
- Confirmed WhatsApp is not in the Social links list.
- Confirmed Social icons remain inline SVG.
- Confirmed no external icon library, image icons, or JavaScript were added.
- Confirmed no Header, Hero, Contact CTA, Footer brand column, Footer navigation column, Footer contact details, or other section files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Featured Work Thumbnail Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Expanded the Featured Work visual placeholder areas so they fill the top width of each card more like portfolio thumbnail canvases.
- Reworked the placeholder backgrounds with full-area dark blue gradients and subtle grid texture.
- Enlarged and redistributed the abstract CSS-only shapes so they no longer feel like tiny floating objects.
- Kept each Featured Work visual variation unique:
  - Business Websites: wider browser-style frame with larger content blocks
  - Landing Pages: taller central page mockup with wider internal blocks
  - Branding Systems: wider brand board with larger mark/swatch shapes
  - Social Media Creatives: larger post/grid block composition
  - Print-Ready Layouts: larger flyer/document shape with internal layout marks
  - Apparel & Merchandise Graphics: larger shirt/merch abstraction with supporting label/tag shape
- Kept the visuals decorative and CSS-only.

### Verification Performed

- Confirmed the Featured Work section ID remains `work`.
- Confirmed all six Featured Work cards remain.
- Confirmed all six Featured Work tag lists remain.
- Confirmed no real images were added to `template-parts/featured-work.php`.
- Confirmed no fake screenshots, fake logos, fake client names, or readable fake UI text were added.
- Confirmed Featured Work text content, card titles, tags, and section markup were not intentionally changed.
- Confirmed CSS brace balance in `assets/css/main.css`.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Testimonials, Contact, or Footer files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Featured Work Hard Fix - Full-Bleed Thumbnail Canvas

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Added a final Featured Work-only override block for true full-bleed thumbnail canvases.
- Increased the visual area height to `min-block-size: clamp(12rem, 17vw, 15rem)`.
- Ensured each visual area spans the full card width and touches the card top, left, and right edges.
- Added full-area dark blue gradient backgrounds.
- Added full-area grid texture with a soft mask so the entire thumbnail area feels designed.
- Added full-area depth overlay using pseudo-elements.
- Enlarged and redistributed internal CSS-only shapes so they no longer read as tiny floating mockups.
- Kept all six visual variations unique:
  - Business Websites
  - Landing Pages
  - Branding Systems
  - Social Media Creatives
  - Print-Ready Layouts
  - Apparel & Merchandise Graphics
- Kept the solution CSS-only with no images, fake screenshots, fake logos, readable fake UI text, fake clients, JavaScript, or external libraries.

### Verification Performed

- Confirmed Featured Work section ID remains `work`.
- Confirmed Featured Work still has six cards.
- Confirmed Featured Work still has six tag lists.
- Confirmed the visual container remains outside `.featured-work__body`, so card body padding does not wrap the thumbnail area.
- Confirmed no real images were added to `template-parts/featured-work.php`.
- Confirmed no fake screenshots, fake logos, fake client names, or readable fake UI text were added.
- Confirmed Featured Work text content, card titles, categories, descriptions, tags, and section markup were not intentionally changed.
- Confirmed CSS brace balance in `assets/css/main.css`.
- Confirmed no other homepage section files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Final Production QA - Homepage Ready Check

### Files Changed

- `inc/enqueue.php`
- `inc/performance.php`
- `BUILD_LOG.md`

### What Was Checked

- Verified approved homepage template order:
  - Header
  - Hero
  - Business Problems
  - Services
  - Why Work With Me
  - Process
  - Featured Work
  - Testimonials
  - Contact
  - Footer
- Verified required anchors exist:
  - `#work`
  - `#solutions`
  - `#services`
  - `#process`
  - `#testimonials`
  - `#contact`
- Verified key links:
  - Header Start a Project -> `#contact`
  - Hero Start a Project -> `#contact`
  - Hero View Work -> `#work`
  - Contact Start a Project mailto uses `iankriz08@gmail.com`
  - Contact View My Work -> `#work`
  - Footer email uses `mailto:iankriz08@gmail.com`
  - Footer WhatsApp uses `https://wa.me/639173146983`
  - Footer social links use the approved LinkedIn, Facebook, and TikTok URLs
- Verified accessibility basics:
  - one homepage H1
  - one H2 in each main homepage section after Hero
  - section `aria-labelledby` usage
  - decorative icon wrappers use `aria-hidden="true"`
  - social icon-only links have `aria-label`
  - focus-visible styles exist for links/buttons
  - mobile menu uses `aria-expanded`
- Verified image basics:
  - logo asset exists
  - hero image asset exists
  - testimonial image assets exist
  - real images include alt text
  - width and height attributes are present where used
  - below-fold images use lazy loading
  - images use async decoding where appropriate
- Verified cleanup/performance basics:
  - no external font or icon libraries detected
  - no temporary CSS test rule detected
  - no old hero panel/orbit/effects selectors detected
  - no placeholder social `href="#"` links remain
  - CSS brace balance is valid

### What Was Fixed

- Removed unused placeholder JavaScript files from the front-end enqueue list:
  - `assets/js/faq.js`
  - `assets/js/scroll.js`
  - `assets/js/main.js`
- Kept only the actual mobile navigation script enqueued:
  - `assets/js/navigation.js`
- Updated the performance defer handle list to match the remaining enqueued theme script.

### Limitations

- Live browser visual breakpoint testing could not be completed from this environment because the LocalWP URL/ports did not respond to HTTP checks.
- Static responsive CSS checks were completed for the configured desktop/tablet/mobile breakpoints.
- PHP lint was not run because the local shell does not currently expose a `php` executable.

### Verification Performed

- Confirmed no approved homepage copy was rewritten.
- Confirmed no new sections were added.
- Confirmed no approved sections were removed.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, Contact, or Footer templates were intentionally modified during this QA cleanup.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Contact Section Upgrade - Project Inquiry Form

### Files Changed

- `template-parts/contact.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Upgraded the Contact / Start a Project section into a visible project inquiry form section.
- Added the exact Contact Form 7 shortcode:
  - `[contact-form-7 id="9defb21" title="Portfolio Project Inquiry"]`
- Updated Contact section copy:
  - Eyebrow: `START A PROJECT`
  - Heading: `Tell me what you’re building. I’ll help you turn it into a clear, polished creative solution.`
  - Supporting copy: `Share a few details about your website, brand, design, or creative project so I can understand what you need and recommend the best next step.`
- Reworked Contact layout:
  - Left column: intro copy and contact details
  - Right column: Project Inquiry form card
- Kept contact details visible:
  - Email: `iankriz08@gmail.com`
  - WhatsApp: `+63 917 314 6983`
  - Location: `Quezon City, Metro Manila, Philippines 1121`
- Added form card title and helper text.
- Styled Contact Form 7 output inside `.contact-section` for the approved dark premium visual system.
- Added scoped styles for:
  - `.wpcf7`
  - `.wpcf7-form`
  - `.wpcf7-form label`
  - `.wpcf7 input[type="text"]`
  - `.wpcf7 input[type="email"]`
  - `.wpcf7 input[type="tel"]`
  - `.wpcf7 select`
  - `.wpcf7 textarea`
  - `.wpcf7 input[type="submit"]`
  - `.wpcf7-not-valid-tip`
  - `.wpcf7-response-output`
- Kept labels visible, focus states visible, validation messages readable, and response output visible.
- Added no JavaScript, popup, modal, external library, or fake form behavior.

### Verification Performed

- Confirmed `template-parts/contact.php` contains the exact Contact Form 7 shortcode.
- Confirmed Header Start a Project still links to `#contact`.
- Confirmed Hero Start a Project still links to `#contact`.
- Confirmed no popup or modal markup/CSS was added.
- Confirmed the email link uses `mailto:iankriz08@gmail.com`.
- Confirmed the WhatsApp link uses `https://wa.me/639173146983`.
- Confirmed Contact Form 7 fields are styled for the dark premium theme.
- Confirmed Contact Form 7 validation and response message selectors remain visible and styled.
- Confirmed no JavaScript or external libraries were added.
- Confirmed CSS brace balance in `assets/css/main.css`.
- Confirmed no Header, Hero, Business Problems, Services, Why Work With Me, Process, Featured Work, Testimonials, or Footer files were intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

## 2026-07-08: Combined Revision - Process Copy and Featured Work Polish

### Files Changed

- `template-parts/process.php`
- `template-parts/featured-work.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Updated Process copy to use first-person singular language:
  - `We clarify...` changed to `I clarify...`
  - `We review...` changed to `I review...`
- Added `visual` modifier keys to the six Featured Work items.
- Added modifier classes to the Featured Work placeholder element so each card can have a distinct CSS-only visual rhythm.
- Added CSS-only placeholder variations for:
  - Business Websites: browser-style frame with larger hero/content blocks.
  - Landing Pages: tall landing page layout with headline/CTA/section strip shapes.
  - Branding Systems: brand board style with mark, swatches, and type-line abstraction.
  - Social Media Creatives: social post grid abstraction.
  - Print-Ready Layouts: document/flyer layout abstraction.
  - Apparel & Merchandise Graphics: shirt/merch silhouette abstraction.
- Slightly reduced the Featured Work visual area with `block-size: clamp(10rem, 15vw, 13rem)`.
- Slightly tightened Featured Work card body padding.
- Added a subtle hover/focus-within border enhancement to Featured Work cards.

### Verification Performed

- Confirmed Process copy now uses first-person singular language.
- Confirmed no `We`, `we`, `our`, or `us` language remains in `template-parts/process.php`.
- Confirmed the Process section ID remains `process`.
- Confirmed the Process data still contains six steps and step numbers `01` through `06`.
- Confirmed the Featured Work section ID remains `work`.
- Confirmed Featured Work still contains six project cards.
- Confirmed each Featured Work item has a CSS-only visual modifier.
- Confirmed placeholders remain decorative, CSS-only, and do not use image files.
- Confirmed no fake screenshots, fake logos, fake client names, or fake results were added.
- Confirmed no JavaScript files, external libraries, or new image assets were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 9 - Client Success / Testimonials Section.

## 2026-07-08: Sprint 8 - Featured Projects / Work Section

### Files Changed

- `front-page.php`
- `template-parts/featured-work.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Featured Work section immediately after the Process section on the homepage.
- Created `template-parts/featured-work.php`.
- Added the section ID `work`.
- Added one clear section H2:
  - `Selected creative work across websites, branding, and digital design.`
- Added the approved eyebrow and supporting copy.
- Added six featured work cards:
  - Business Websites
  - Landing Pages
  - Branding Systems
  - Social Media Creatives
  - Print-Ready Layouts
  - Apparel & Merchandise Graphics
- Added category labels, descriptions, and semantic tag lists for each card.
- Added CSS-only decorative visual placeholder areas at the top of each card.
- Added a dark premium portfolio-style grid in `assets/css/main.css`.
- Added a 3-column desktop grid, 2-column tablet grid, and 1-column mobile stack.
- Kept the section lightweight with no JavaScript, images, external libraries, fake screenshots, fake logos, fake client names, or fake results.

### Verification Performed

- Read the requested project/design docs before implementation.
- Confirmed `front-page.php` loads `template-parts/featured-work` immediately after `template-parts/process`.
- Confirmed the section uses `id="work"` and `aria-labelledby`.
- Confirmed there is one H2 in `template-parts/featured-work.php`.
- Confirmed the featured work data contains six titles, six categories, six descriptions, and six tag arrays.
- Confirmed cards render as `article` elements from the six-item featured work array.
- Confirmed each card includes a decorative `.featured-work__visual` placeholder with `aria-hidden="true"`.
- Confirmed the visual placeholders are CSS-only and do not use image files.
- Confirmed tags are rendered as semantic `ul` / `li` lists.
- Confirmed no JavaScript files were edited or added.
- Confirmed no external libraries, new image assets, fake screenshots, fake logos, fake client names, or fake results were added.
- Confirmed Header, Hero, Business Problems, Services, Why Work With Me, and Process files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.
- Could not run PHP lint because the local shell does not have a `php` executable available.

### Recommended Next Sprint

- Sprint 9 - Client Success / Testimonials Section.

## 2026-07-08: Sprint 7 Process Section Real Fix - Clean Timeline Rail

### Files Changed

- `template-parts/process.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Removed the failed inside-card badge connector approach.
- Removed the active connector CSS for:
  - `.process-section__number::after`
  - `.process-section__steps::before`
  - `.process-section__steps::after`
  - `.process-section__step::before`
- Split the six process steps into two rendered rows using `array_chunk( $process_steps, 3 )`.
- Added a decorative `.process-section__rail` above each process row.
- Added three decorative rail dots per row, aligned to the three desktop card columns.
- Kept the cards below the rails so connector lines no longer cross card titles or body text.
- Kept mobile clean by hiding `.process-section__rail` by default and only displaying it at the desktop breakpoint.
- Kept the existing process content, six steps, step numbers, and section ID unchanged.

### Verification Performed

- Confirmed all inside-card connector lines were removed from active Process CSS.
- Confirmed `.process-section__number::after` is no longer used for connectors.
- Confirmed `.process-section__steps::before` and `.process-section__steps::after` are no longer used for connectors.
- Confirmed `.process-section__step::before` is no longer used for connectors.
- Confirmed the timeline rail appears above each rendered process row on desktop.
- Confirmed each rail has three blue dot spans aligned with the three card columns.
- Confirmed no line crosses card title or body text.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed mobile remains clean because rails are hidden below the desktop breakpoint.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 Final Tiny Fix - Longer Badge Connector Lines

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Increased the desktop badge-to-badge connector line width from `clamp(9rem, 16vw, 15rem)` to `clamp(13rem, 20vw, 20rem)`.
- Kept the connector attached to `.process-section__number::after`.
- Kept no outgoing connector after every third step, so `03` and `06` remain endpoints.
- Kept the mobile connector hide rule unchanged.

### Verification Performed

- Confirmed the section ID remains `process`.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed badge connector width now uses `clamp(13rem, 20vw, 20rem)`.
- Confirmed no connector appears after `03` or `06`.
- Confirmed mobile connector lines remain disabled below `900px`.
- Confirmed no content, layout structure, JavaScript, images, or external assets were changed.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 Process Connector Fix - Badge-to-Badge Lines

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Replaced the old wrapper-level Process connector lines with badge-attached connector lines.
- Removed the active `.process-section__steps::before`, `.process-section__steps::after`, and `.process-section__step::before` connector rules.
- Added desktop-only connector lines from `.process-section__number::after`.
- Applied connectors only to steps that are not the last item in a row:
  - `01` connects toward `02`.
  - `02` connects toward `03`.
  - `04` connects toward `05`.
  - `05` connects toward `06`.
- Ensured `03` and `06` do not output outgoing connector lines.
- Updated process steps to keep overflow visible so badge connectors can extend between cards.
- Strengthened the number badges as timeline markers with a clearer blue border, blue surface, and subtle glow.
- Added a mobile rule to disable all badge connector lines below `900px`.

### Verification Performed

- Confirmed the section ID remains `process`.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed old wrapper connector selectors are no longer present in active CSS.
- Confirmed connector lines are attached to `.process-section__number::after`.
- Confirmed connector lines are disabled for every third step, so `03` and `06` have no outgoing connector.
- Confirmed mobile has no connector lines through the `max-width: 899px` media query.
- Confirmed no JavaScript files, images, animation libraries, or external assets were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 Final Process Connector Placement Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Moved the Process connector lines higher so they align with the numbered badges instead of running through card titles or body text.
- Updated the top row connector to `top: 2.45rem`.
- Updated the second row connector to `top: calc(50% + 2.45rem)`.
- Shortened the row connector lines from `8%` side offsets to `11%` side offsets.
- Moved the per-step connector detail to the same `2.45rem` marker height.
- Kept the connector treatment desktop-only inside the `min-width: 900px` media query.
- Kept the cards and number badges layered above the connector line.

### Verification Performed

- Confirmed the section ID remains `process`.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed connector lines now align with the number badge zone instead of the text area.
- Confirmed mobile remains clean because connector rules are scoped to desktop.
- Confirmed no JavaScript files, images, animation libraries, or external assets were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 Stronger Process Visual Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Strengthened the Process section timeline treatment so it reads less like a standard card grid.
- Added a more visible premium desktop connector line across the top row.
- Added a second subtle desktop connector line for the lower row.
- Increased the between-card flow detail with stronger blue/dark gradient connector rules.
- Kept all connector details inside the desktop `min-width: 900px` media query so mobile stays clean.
- Made cards sit above the connector line with existing z-index layering.
- Made the number badges feel more like timeline markers with a cleaner blue radial surface, outline, and outer glow.
- Slightly reduced card padding and tightened internal spacing.
- Added a lightweight hover/focus-within card polish with a softer blue border and darker premium surface.

### Verification Performed

- Confirmed the section ID remains `process`.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed desktop connector details are present through `.process-section__steps::before`, `.process-section__steps::after`, and `.process-section__step::before`.
- Confirmed connector details are scoped inside the desktop media query.
- Confirmed no JavaScript files, images, animation libraries, or external assets were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 Micro Polish - Process Section

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Refined the Process section to feel more like a premium timeline instead of a standard card grid.
- Kept the 3-column by 2-row desktop layout.
- Improved the desktop-only connector treatment:
  - Kept the subtle wrapper line.
  - Added faint per-step connector lines between cards on desktop.
  - Hid connectors at the end of each desktop row.
- Reduced visual heaviness of the process cards with softer borders, slightly lower surface opacity, and slightly tighter padding.
- Made the numbered circles smaller and cleaner with a subtle blue outline/glow.
- Tightened the vertical spacing inside each process card.
- Kept mobile clean by limiting the connector details to the desktop media query.

### Verification Performed

- Confirmed the section ID remains `process`.
- Confirmed the process data still contains six steps.
- Confirmed step numbers `01`, `02`, `03`, `04`, `05`, and `06` remain.
- Confirmed desktop connector details are CSS-only and scoped inside the `min-width: 900px` media query.
- Confirmed no JavaScript files, images, animation libraries, or external assets were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me files were not intentionally modified.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 7 - Process Section

### Files Changed

- `front-page.php`
- `template-parts/process.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Process section immediately after the Why Work With Me section on the homepage.
- Created `template-parts/process.php`.
- Added the section ID `process`.
- Added one clear section H2:
  - `A clear creative process from idea to polished execution.`
- Added the approved eyebrow and supporting copy.
- Added six process steps:
  - Discover
  - Plan
  - Design
  - Build
  - Refine
  - Launch & Support
- Added visible step numbers `01` through `06`.
- Used a semantic ordered list with article content inside each step.
- Added responsive dark premium styling in `assets/css/main.css`.
- Added a lightweight 3-column desktop, 2-column tablet, and 1-column mobile layout.
- Added a subtle desktop connector line using CSS only.
- Kept the section lightweight with no JavaScript, no images, no icons, and no external libraries.

### Verification Performed

- Read the requested project/design docs before implementation.
- Confirmed `front-page.php` loads `template-parts/process` immediately after `template-parts/why-work-with-me`.
- Confirmed the section uses `id="process"` and `aria-labelledby`.
- Confirmed there is one H2 in `template-parts/process.php`.
- Confirmed the process data contains six step titles and six descriptions.
- Confirmed visible step numbers `01`, `02`, `03`, `04`, `05`, and `06` exist.
- Confirmed no JavaScript files were edited or added.
- Confirmed no images, new assets, animation libraries, or external libraries were added.
- Confirmed Header, Hero, Business Problems, Services, and Why Work With Me template files were not intentionally modified.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.
- Could not run PHP lint because the local shell does not have a `php` executable available.

### Recommended Next Sprint

- Sprint 8 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 6 - Why Work With Me Section

### Files Changed

- `front-page.php`
- `template-parts/why-work-with-me.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Implemented

- Added the Why Work With Me section immediately after the Services section on the homepage.
- Created `template-parts/why-work-with-me.php`.
- Added the section ID `about`.
- Added one clear section H2:
  - `A creative partner who understands both design and business.`
- Added the approved eyebrow and supporting copy.
- Added four main partner-positioning points:
  - Strategy before visuals
  - Design and development mindset
  - Consistent creative direction
  - Practical execution
- Added the optional side highlight panel for business-owner creative support needs.
- Added inline SVG outline icons for all four main points.
- Added responsive dark premium styling in `assets/css/main.css`.
- Used a two-column desktop layout that differs from the previous grid-heavy sections while staying aligned with the approved visual system.
- Kept the section CSS lightweight with no JavaScript, no images, and no external libraries.

### Verification Performed

- Read the requested project/design docs before implementation.
- Confirmed `front-page.php` loads `template-parts/why-work-with-me` immediately after `template-parts/services`.
- Confirmed the section uses `id="about"` and `aria-labelledby`.
- Confirmed there is one H2 in `template-parts/why-work-with-me.php`.
- Confirmed the point data contains four titles and four descriptions.
- Confirmed feature points render as `article` elements from the four-item point array.
- Confirmed icons are inline SVG output inside an `aria-hidden="true"` wrapper.
- Confirmed the optional side highlight panel was implemented with a semantic list.
- Confirmed no JavaScript files were edited or added.
- Confirmed this sprint did not edit `header.php`, `template-parts/hero.php`, `template-parts/business-problems.php`, or `template-parts/services.php`.
- Confirmed no WordPress core, plugin, `wp-admin`, `wp-includes`, or other theme files were intentionally modified.

### Recommended Next Sprint

- Sprint 7 - Featured Work / Case Studies Section.

## 2026-07-08: Sprint 6 Micro Polish - Why Work With Me Section

### Files Changed

- `template-parts/why-work-with-me.php`
- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Changed the side highlight panel heading from:
  - `Creative support for business owners who need:`
  - to `Ideal for business owners who need:`
- Slightly reduced the visual weight of the section heading by using a lighter `650` font weight and a tighter max width.
- Slightly reduced the desktop heading size from `2.5rem` to `2.375rem`.
- Tightened spacing inside the stacked feature cards.
- Made the side highlight panel feel lighter and more premium with softer blue tinting, a subtler border, and reduced padding.
- Kept the existing two-column desktop layout, four main points, side highlight list, and inline SVG outline icons.

### Verification Performed

- Confirmed the section ID remains `about`.
- Confirmed the section still has one H2.
- Confirmed the point data still contains four main points.
- Confirmed the side highlight panel remains with the same five list items.
- Confirmed icons remain inline SVG and marked `aria-hidden="true"`.
- Confirmed no JavaScript files, images, animations, or external libraries were added.
- Confirmed Header, Hero, Business Problems, and Services files were not intentionally modified.

### Recommended Next Sprint

- Sprint 7 - Featured Work / Case Studies Section.

## 2026-07-08: Hero Composite Resize and Sprint 5 Services Micro Polish

### Files Changed

- `assets/css/main.css`
- `BUILD_LOG.md`

### What Was Updated

- Added final `main.css` overrides for the new composite hero image.
- Increased the desktop hero image presentation with wider responsive widths.
- Added a desktop media container min-height so the image sits larger on the right side.
- Bottom-aligned the hero media with flex alignment.
- Reduced the existing CSS glow layer opacity so it does not fight the composited image glow.
- Kept the hero image undistorted with `height: auto` and `object-fit: contain`.
- Added mobile overrides so the hero image returns to a contained, non-shifted layout.
- Applied Services micro-polish:
  - Reduced service card spacing slightly.
  - Tightened service description line-height.
  - Reduced includes top spacing to `1.25rem`.
  - Tightened includes list gap to `0.5rem`.

### Verification Performed

- Confirmed the hero still references `assets/images/hero-kriztian-beltran.png`.
- Confirmed no `hero-bg-effects` image is referenced in active hero markup/CSS.
- Confirmed no `.hero-section__visual-effects`, `.hero-section__screen-panels`, `.hero-section__screen-panel`, `.hero-section__line-effects`, or `.hero-section__line` selectors were reintroduced in active hero markup/CSS.
- Confirmed the hero image has larger desktop CSS widths and remains positioned above the glow with `z-index: 3`.
- Confirmed the image is not distorted by CSS because width is responsive and height remains auto.
- Confirmed six Services cards remain in the service data.
- Confirmed Services includes lists remain semantic `ul` / `li` markup.
- Confirmed the Services section ID remains `services`.
- Confirmed the Business Problems data still contains six card titles.
- Confirmed no Header, Hero text, Business Problems content, Services content, navigation labels, JavaScript, image assets, WordPress core, plugins, or other themes were intentionally modified.

### Recommended Next Sprint

- Sprint 6 - Why Work With Me Section.
