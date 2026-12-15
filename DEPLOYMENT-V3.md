# Kriztian Beltran Portfolio V3 | December 16, 2026

**GO for production operation.** [Homepage](https://kriztianbeltran.com/) | [Work library](https://kriztianbeltran.com/work/) | [Theme 3.0.0](https://github.com/iankriz08/kriztian-portfolio-theme/commit/440bcb718ff3f52983092e54050a8c4765c27b23)

## Release record

- Audited V2 d410ddf, LocalWP, WordPress project and attachment records and the previous portfolio inventory. A 454-entry source index includes folders, not 454 separate projects. Excluded a watermarked campaign design. Old artwork was not purged.
- GoDaddy reported a completed pre-V3 backup at 00:05 Manila time. This specific restore point was not restored in isolation. LocalWP had its own pre-import database export. The selective migration also saved original project metadata. For rollback, preserve newer data first, restore the previous theme and selectively reconcile the old project records and media references. Never replace the live database with LocalWP.
- Rehearsed in isolated LocalWP. Imported 123 WebP assets via WordPress media APIs with source checksums. Updated 18 creative entries and added 12; retained NestBalance and existing permalinks. No full database overwrite. WordPress confirmed 123 assets and 30 projects; migration utility deactivated. No user, inquiry, SMTP, spam guard or testimonial replacement.
- Direct WebP preload and real HTML image source replace the delayed theme-specific image selection. Dark only, including when the system and stored preference request light. The old implementation is retained in Git. No media-library logo deleted. Logo rendered 168px on phone/tablet and 204px on desktop. CSS ambient grid uses transform/opacity, with reduced motion disabled for the effect. Single portrait request observed. Original six 4:3 category WebPs match 769232e. Public files matched the checked-out style.css, main.css, main.js, case-study.js and six covers byte for byte.
- The release was visible at normal public URLs without cache-busting. No independent provider-wide purge or every-region CDN verification claimed.

## Production measurements

Separate cold-browser Chrome Lighthouse CLI navigations, not field data. Same production URL; a single baseline is not a historical median.

| Mode | Performance trials | LCP trials (seconds) | Median performance (range) | Median LCP (range) |
|---|---|---|---|---|
| V2 mobile baseline | 95 | 2.923 | 95 (one run) | 2.923 |
| V3 mobile | 100, 99, 99 | 1.562, 1.935, 1.824 | 99 (99-100) | 1.824 (1.562-1.935) |
| V3 desktop | 100, 100, 100 | 0.670, 0.586, 0.429 | 100 (100-100) | 0.586 (0.429-0.670) |

All six V3 reports: Accessibility 100, Best Practices 100, SEO 100, CLS 0, TBT 0 ms. The V2 baseline LCP element was the portrait. Its request began about 266 ms into that trace versus 106 and 160 ms in the first two V3 mobile traces. Network conditions also vary. No claims about field INP.

## Verification

- Chrome, separately on staging and production: 43 routes (42 public including privacy plus intentional 404) at 320, 375, 390, 414, 768, 820, 912, 1024, 1280, 1440, 1920 and 2560 CSS pixels. 516 route-width checks per environment. No document overflow, missing or duplicate H1, heading horizontal overflow or uncaught page exceptions detected. Screenshots spot-checked; not physical devices.
- All 31 project pages and eight term archives resolved. 132 distinct public full-size preview images returned decodable metadata. No unaccounted internal page destinations. Titles, descriptions, canonical tags and structured data present on public content. No visible PHP errors detected. No server log audit.
- Exercised 63 gallery/tab entry points, enlargement, zoom, keyboard controls, Escape and focus return. Emulated mobile swipe, zoom and pan on MINC. Verified the mobile menu, category navigation and browser Back. Production axe WCAG 2 A/AA and 2.1 AA rules found no violations in 43 page scans (one viewport per route); this is not a manual WCAG certification.
- WordPress API regression on staging: created a temporary project and term, assigned category, changed ACF URL and software flag, thumbnail, captions and alt, saved ordered preview IDs, removed and cleared images, published and returned to draft, then cleaned up. Tested persistence via WordPress APIs, not every drag gesture or editor screen. Production performed real media creation and project publication.
- CF7 validation displayed errors on an empty submission. A distinct real production test reached the connected Gmail inbox. The public contact destinations match the supplied addresses. WhatsApp and TikTok responded 200 and Facebook returned 200 in Chrome; LinkedIn returned 999, so profile access was not verified. No private demo or unsupported external project links were published.

## Showcase inventory

31 distinct entries. Five per creative category plus one software prototype listed in two categories. Work cards do not present totals as lifetime career counts.

### [Business Websites](https://kriztianbeltran.com/work-category/business-websites/) (5)

- [TCPI Engineering Manpower](https://kriztianbeltran.com/work/tcpi-engineering-manpower/): Engineering recruitment website proposal. Design preview only. 4 views.
- [City of Westbrook](https://kriztianbeltran.com/work/westbrook/): A municipal homepage for finding services, community events and news. Tablet and mobile views are responsive design concepts. 5 views.
- [Redwood Chamber & Tourism](https://kriztianbeltran.com/work/redwood/): Tourism and local business discovery for the Redwood area. Tablet and mobile views are responsive design concepts. 5 views.
- [Healthy Smiles](https://kriztianbeltran.com/work/healthy-smiles/): Dental care website design with an appointment request flow. Tablet and mobile views are responsive design concepts. 5 views.
- [Longman Media Co.](https://kriztianbeltran.com/work/longman-media/): A creative agency site bringing its services, clients and capabilities together. Tablet and mobile views are responsive design concepts. 5 views.

### [Landing Pages](https://kriztianbeltran.com/work-category/landing-pages/) (5)

- [Herb DC](https://kriztianbeltran.com/work/conversion-landing-page-concept/): Delivery landing page created through ESB Advertising. Tablet layout reconstructed from the supplied design. 4 views.
- [Pizza Boli’s Rewards](https://kriztianbeltran.com/work/pizza-bolis/): A rewards signup flow created through ESB Advertising. Tablet layout reconstructed from the supplied design. 4 views.
- [RemotePRO](https://kriztianbeltran.com/work/remotepro/): Service landing page for remote team support. Tablet and mobile views are responsive design concepts. 5 views.
- [Drazan, Henke and Associates](https://kriztianbeltran.com/work/drazan-henke/): Client services and consultation landing page for an accounting practice. Tablet and mobile views are responsive design concepts. 5 views.
- [Joe Marcon](https://kriztianbeltran.com/work/joe-marcon/): A property inquiry landing page for real estate investments. Tablet and mobile views are responsive design concepts. 5 views.

### [Branding Systems](https://kriztianbeltran.com/work-category/branding-systems/) (5)

- [Shine Creatives](https://kriztianbeltran.com/work/shine-creatives/): Brand guidelines pairing a modular flower mark with a bright palette. 4 views.
- [Mammina Design](https://kriztianbeltran.com/work/mammina/): An identity guide covering the mark, type and color palette. 2 views.
- [Mind and Body Consultancy](https://kriztianbeltran.com/work/mind-and-body/): Logo variations, typography and visual direction for a consultancy. 2 views.
- [Dynamite Jobs](https://kriztianbeltran.com/work/dynamite-jobs/): Brand guidelines for a remote jobs platform. 5 views.
- [Bubty](https://kriztianbeltran.com/work/bubty/): A visual identity guide exploring logo construction and clear space. 5 views.

### [Social Media Creatives](https://kriztianbeltran.com/work-category/social-media-creatives/) (5)

- [The Fifth](https://kriztianbeltran.com/work/the-fifth/): Social campaign featuring the property and apartment layouts. 4 views.
- [Goli](https://kriztianbeltran.com/work/goli/): Concept posts exploring two product and color directions. 3 views.
- [ESB Advertising](https://kriztianbeltran.com/work/esb-social/): Social campaign graphics and Meta ads for agency clients. 3 views.
- [Le Pont Residences](https://kriztianbeltran.com/work/le-pont/): A residential campaign visual showcasing the architecture at dusk. 2 views.
- [Thrive Homes](https://kriztianbeltran.com/work/thrive-homes/): Digital campaign creative for new home construction. 2 views.

### [Print-Ready Layouts](https://kriztianbeltran.com/work-category/print-ready-layouts/) (5)

- [Herb DC Print](https://kriztianbeltran.com/work/herb-dc-print/): Promotional collateral created through ESB Advertising. 2 views.
- [Sun-Dried Tomatoes](https://kriztianbeltran.com/work/tomatoes/): Product flyers using food photography and editorial typography. 3 views.
- [UniWatch](https://kriztianbeltran.com/work/unitech/): Exterior and interior panels of a six-page folded brochure. 3 views.
- [Co-extruded HDPE Pipe](https://kriztianbeltran.com/work/hdpe-pipe/): A technical brochure for industrial piping. 5 views.
- [Perth Range](https://kriztianbeltran.com/work/perth-range/): A materials catalogue pairing architectural photography with finish samples. 5 views.

### [Apparel & Merchandise Graphics](https://kriztianbeltran.com/work-category/apparel-merchandise-graphics/) (5)

- [Radical Faith](https://kriztianbeltran.com/work/radical-faith/): Apparel concept. AI-assisted studio presentation followed by the original design. 2 views.
- [Good Habits](https://kriztianbeltran.com/work/good-habits/): Apparel concept. AI-assisted studio presentation followed by the original design. 2 views.
- [ACTS Basketball](https://kriztianbeltran.com/work/acts/): Apparel concept. AI-assisted studio presentation followed by the original design. 2 views.
- [Serve One Another](https://kriztianbeltran.com/work/serve-one-another/): Apparel concept. AI-assisted studio presentation followed by the original design. 2 views.
- [MINC](https://kriztianbeltran.com/work/minc-employee-welcome-pack-concepts/): Three employee welcome pack concepts. Product visualizations, not manufactured products. 18 views.

### Software and applications (1 distinct)

- [NestBalance](https://kriztianbeltran.com/work/nestbalance/): existing prototype, nine device views across desktop, tablet and mobile. Listed under both Web Applications and Software Development.

## Presentation details

- All ten website and landing projects have a combined device presentation plus individually selectable desktop, tablet and phone mockups. TCPI is a proposal, not a public demo. Historical responsive compositions are labeled concepts where applicable, not evidence of implemented breakpoints.
- Identity presentations use supplied guideline elements and stationery compositions. Social presentations use phones and campaign cards. Print presentations include promotional collateral, flyers, a folded brochure, a technical brochure and catalogue sheets with source art. These are digital presentations, not physical production proofs.
- Four apparel presentations pair AI-assisted studio visualizations with the original artwork. Minor typography, seam or trim differences in simulations are possible; originals remain authoritative.
- MINC: three directions, six individually labeled views each. Each shows closed packaging, open packaging, tote, notebook with pen in its original gift set, a drinkware view and a pen detail. Made to Belong uses the vacuum bottle, Unbox Your Imagination the vacuum cup, Good Things Grow Together the double-wall cup. These are concept crops from original presentation materials, not manufactured merchandise or standalone photographs of loose notebooks.
- V3 optimizes the new published assets and reuses existing responsive derivatives. It does not destructively recompress the entire historical WordPress Media Library.
