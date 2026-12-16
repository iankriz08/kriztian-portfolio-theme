# Production release 11a4453 | 16 December 2026

**GO** | [Homepage](https://kriztianbeltran.com/) | [Work](https://kriztianbeltran.com/work/) | [Résumé](https://kriztianbeltran.com/resume/)

Approved runtime: `11a445349eb6663f1559f82dbff66ad2c3d7911c`. Production received the theme archive from this revision. This report is documentation only. Replaces the earlier 31-project deployment inventory in DEPLOYMENT-V3.md.

## Release and rollback

- Created a fresh hosting backup and verified the downloaded files and SQL in isolation. Two copies matched all 595,371 data rows across 68 tables; all 200 original attachment files were present. The local rehearsal used WordPress and ACF with outbound mail, HTTP and scheduled jobs disabled. The production contact plugin was tested live, not on the older local PHP runtime.
- Rehearsed the selective import, returned to 31 published projects and reapplied it. No staging database replacement. Preserved the 31 live project IDs, added 10 projects and published the résumé page. Checked category assignments, exported field values, gallery and case study ID mappings, hashes, captions and alt text for 197 media references (116 reused and 81 imported). Publication scope based on owner confirmation, not an independent contract review.
- Left inquiries, production forms, SMTP, security and SEO settings in place. Removed the temporary import utility after verification. Flushed GoDaddy cache. Confirmed live CSS and downloadable PDF match release files by SHA-256.
- Rollback: retain fresh changes and inquiries first. Restore the prior theme package and use the private migration checkpoint to revert the touched project fields and draft additions. Keep media intact. Use the full pre-release hosting backup only after reconciling any newer data. Purge caches, then retest public pages and email. No production rollback required.

## Live checks

- 53 routes at 390, 820 and 1440 px (159 browser checks): homepage, résumé, privacy notice, work archive, 8 categories and 41 projects. HTTP 200, no horizontal overflow, one H1, canonical and indexable, schema present. 271 image URLs observed; all 173 full gallery images opened. Mobile navigation and contact scroll passed. The résumé download matched the approved PDF byte for byte.
- Automated WCAG A/AA checks on home, work archive, MINC and résumé at all three widths reported no violations. Not a manual certification.
- All 53 routes present in Yoast sitemaps. Another two existing NestBalance recovery pages returned HTTP 200 and were left intact. Résumé has a title, canonical and schema but no dedicated meta description. Search indexing itself was not measured.
- Production inquiry test confirmed in the recipient inbox. No delivery credentials or customer data included.
- Mobile homepage Lighthouse: Performance 98, Accessibility 100, Best Practices 100, SEO 100, LCP 2.0 s, CLS 0. Single lab run, not field metrics.
