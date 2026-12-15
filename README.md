# Kriztian Beltran Portfolio Theme

A custom dark premium WordPress portfolio theme built for Kriztian Beltran, focused on websites, branding, creative services, testimonials, featured work, and project inquiries.

## V3 showcase

[Production verification, project URLs, measurements and rollback notes](DEPLOYMENT-V3.md)

Dark only. The six original category covers are selected by term slug. Use Work Category display order and archive-only settings to manage homepage slots. The Software group switch places future application categories in the library. A category outside the six approved slugs uses its selected media or a project thumbnail.

Use General gallery for the initial presentation, then add Desktop, Tablet and Mobile previews. Mixed collections can use `Direction | Item` captions to generate headings. Supply meaningful Media Library alt text. Only add authorized public links; mark reconstructions, proposals and studio visualizations accurately. WordPress content and uploads are separate from the theme.

## Tech Stack

- WordPress
- PHP
- HTML
- CSS
- Vanilla JavaScript
- Contact Form 7 integration

## Current Features

- Custom dark premium homepage
- Responsive header and mobile navigation
- Hero section
- Business problems section
- Services section
- Why work with me section
- Process section
- Featured work section
- Testimonials section
- Contact / Start a Project section
- Contact Form 7 inquiry form styling

## Contact Form Note

The contact section uses Contact Form 7 shortcode:

```text
[contact-form-7 id="9defb21" title="Portfolio Project Inquiry"]
```

## Local Testing Note

LocalWP is not evidence of email delivery. Configure authenticated domain mail in staging, validate Reply-To and test actual receipt before switching traffic.

## Portfolio maintenance

Use Portfolio Projects and Work Categories with ACF Free. Assign a featured image, category, origin, project description and optional hero. Use Project Gallery for general artwork and ordered Desktop, Tablet and Mobile screenshots. Only populated groups appear. Legacy sections supply images only when no galleries exist. Use separate projects for distinct deliverables, retain original slugs and add public URLs only with permission. Check the draft preview, keyboard lightbox and captions before publishing. Only publish approved work.

Set positive category display orders to prioritize the homepage; exclude archive-only categories as needed. Six populated categories appear at most. The work library groups populated categories separately from software; category pages list the projects. Confirm thumbnails, category descriptions and alt text when adding work.

## Deployment and rollback

Release `1002dc4` is the pre-V2 rollback baseline at [kriztianbeltran.com](https://kriztianbeltran.com/). See [the build log](BUILD_LOG.md) for production verification. A theme ZIP is not a site backup. Retain database content, uploads, ACF, Contact Form 7, authenticated mail, Yoast and the separate KB Portfolio Inquiry Guard and Yoast Defaults plugin. Do not rerun the one-time importer.

For a theme-only rollback, reactivate the retained Divi theme, check the original static homepage, restore the previous privacy setting if appropriate, refresh permalinks and purge managed caches. Verify public pages and mail. Do not restore an old database over new submissions. Full recovery requires reconciling new records and matching the WordPress version to the snapshot.

1. Git contains theme files only. Back up production database, files, settings and DNS separately; prove restoration on an isolated host. Do not overwrite a live WordPress database with LocalWP.
2. In private staging, install this theme and compatible ACF, CF7 and Flamingo. Migrate approved projects, terms, privacy notice, form and uploads together. Preserve or remap attachment IDs in custom metadata including JSON. Use serialization-aware URL replacement with a dry run. Keep production users, inquiries, secrets and mail DNS intact.
3. Check the privacy page setting, site icon, permalinks, sender domain, SMTP, spam protection and real inbox receipt. Remove local mail overrides. Test HTTPS, redirects, navigation, galleries, forms, sitemap, robots and caches. Disable public debugging.
4. Snapshot again before switching. Verify critical public routes and mail before allowing indexing. On failure switch back to the previous site and its matching database/files, reconcile new inquiries, purge caches and repeat smoke tests. Never treat a Git revert as database recovery.
