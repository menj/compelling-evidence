# SSOT: Single Source of Truth
## Compelling Evidence theme: system design, naming conventions, configuration rules

**Version:** 2.25.3  
**Location:** `doc/ssot.md`

This document is authoritative. When any other file conflicts with a rule stated here, this document is correct and the other file should be updated.

---

## 1. Theme Identity

| Property | Value |
|---|---|
| Theme Name | CE Theme |
| Theme URI | https://github.com/menj/compelling-evidence (always this repository) |
| Author / Author URI | MENJ / https://menj.blog |
| Folder name | `compelling-evidence` (always the zip root; never renamed) |
| Text Domain | `compelling-evidence` |
| Parent Theme | `twentytwentyfive` (Template field in style.css) |
| Version source | `style.css` — the only place version is set |
| Licence | GNU GPL v3 or later (`style.css`, `readme.txt`, the full text in `LICENSE`), set by the owner on 2026-11-05 |
| Site URL | https://compelling-evidence.com |
| WP minimum | 6.7 (Twenty Twenty-Five 1.5 requires it) |
| Parent version tested | Twenty Twenty-Five 1.5 (`CE_PARENT_TESTED_VERSION`) |
| PHP minimum | 8.4 |
| Author for schema | Mohd Elfie Nieshaem Juferi, https://menj.bio, fixed in `inc/ce-seo.php` whatever the Author Name field holds |
| Settings screen | Appearance > CE Theme Options (`themes.php?page=ce-theme-options`), 13 tabs; one `ce_*` option per setting |
| Content | 145 articles in 10 batches (`inc/articles/`, manifest 2.8.4), 11 topics, 14 journeys, 93 glossary terms |
| `.htaccess` markers | `Block xmlrpc.php` (shared) and `Compelling Evidence: block direct file access` (`CE_SEC_FILES_MARKER`) |
| Drop-in marker | `Compelling Evidence error page drop-in` (`CE_ERR_MARKER`); static copies in `wp-content/compelling-evidence-errors/` |
| wp-config switches | `CE_SECURITY_LOCK` (false), `CE_KEEP_DEV_FILES` (true), `CE_BLOCK_DIRECT_FILES` (false) |
| Served documents | `readme.txt` at the theme root stays publicly reachable. No Markdown file is served: the theme `.htaccess` refuses every one, and the live-server clean-up removes `doc/`. The Theme Options footer links `readme.txt` on GitHub |

---

## 2. Documentation Structure

All theme documentation is in `/doc/`:

| File | Purpose |
|------|---------|
| `doc/readme.md` | Theme overview, quick start, architecture |
| `doc/changelog.md` | Version history and release notes |
| `doc/upgrading.md` | Migration guides for each version |
| `doc/ssot.md` | This file — naming conventions and system design |
| `readme.txt` | WordPress.org standard (remains in root) |
| `.claude/CLAUDE.md`, `.claude/FARUQI.md` | Working rules for coding agents; export-ignored |

---

## 3. Custom Post Type

**Slug (registered):** `ce_article`  
**Archive slug:** `articles` (registered as `['slug' => 'articles']` in `register_post_type`)  
**Article URL pattern:** `/articles/{post-name}/`  
**Taxonomy:** `ce_topic`  
**Taxonomy URL pattern:** `/topic/{term-slug}`

These slugs are permanent. Changing either requires:
- Updating the rewrite rule registration in `functions.php`
- Updating the template file names (WP naming mandates underscores: `single-ce_article.php`, `archive-ce_article.php`, `taxonomy-ce_topic.php`)
- Flushing rewrite rules
- Updating all crosslink base URLs in `ce-crosslinks.php`

**Template naming rule:** WordPress mandates underscores in CPT/taxonomy template file names where the registered slug contains an underscore. `single-ce_article.php` is correct. `single-ce-article.php` would not be recognised by WordPress. This is a WordPress rule, not a project preference.

---

## 4. Article Data — Source of Truth (JSON-Based)

**Security Update (v2.3.0):** Article data is now stored in JSON format instead of PHP files to prevent code injection attacks. JSON files cannot execute code — they are pure data.

The JSON data files are the authoritative source for article content:

```
inc/articles/
├── manifest.json             # Registry with SHA256 checksums (version-matched)
├── batch-001.json            # 24 articles
├── batch-002.json            # 24 articles
├── batch-003.json            # 24 articles
├── batch-004.json            # 24 articles
├── batch-005.json            # 24 articles (including order 120, added v2.3.1)
├── batch-006.json            # 3 articles
├── batch-007.json            # 8 articles
├── batch-008.json            # 6 articles
├── batch-009.json            # 6 articles
└── batch-010.json            # 2 articles (145 in all)
```

**The WordPress database follows the bundle, safely (since 2.18.22).** `ce-content-sync.php` updates an article the sync created while you have not edited it. An article you edited is never overwritten: it is listed under Tools with a diff, and you take the bundled text or keep your own. See section 28c.

**Security Features:**

| Feature | Purpose |
|---------|---------|
| SHA256 Checksums | Detect file tampering before loading |
| JSON Only (No PHP) | Zero code execution risk |
| Graceful Failures | Invalid JSON/checksum = skip batch, don't crash |
| `wp_kses_post()` | Sanitize content before database insert |

**Loading Mechanism:**

```php
// Secure JSON loading (v2.3.0+)
$loader = new CE_Article_Loader();
$articles = $loader->load_all_articles(); // Verifies checksums automatically

// Legacy PHP loading (DEPRECATED — removed in v2.3.0)
// $articles = ce_get_articles_data(); // No longer works
```

**JSON Batch File Structure:**

```json
{
  "meta": {
    "batch": "001",
    "generated": "2026-04-21T00:00:00Z",
    "source_file": "inc/articles-data.php",
    "article_count": 20,
    "checksum": "sha256:abc123..."
  },
  "articles": [
    {
      "slug": "why-does-anything-exist",
      "title": "Why Does Anything Exist Rather Than Nothing?",
      "topic": "Does God Exist?",
      "order": 1,
      "excerpt": "...",
      "content": "<p>...</p>"
    }
  ]
}
```

**Required keys per article:**

```
slug    // string — URL-safe, hyphenated, unique across all batches
title   // string — displayed as post_title and <h1>
topic   // string — must exactly match a registered ce_topic term name
'order'   // int — menu_order; determines display sequence within topic
'excerpt' // string — post_excerpt; used in cards and meta descriptions
'content' // string — full HTML article body
```

**No PHP sources (since 2.6.50):** The batch files are edited directly. The old PHP article files in `inc/articles/backup/` and the `build-articles.php` script that converted them were removed in 2.6.50: by then the PHP copies were out of step with the JSON in nearly every article, and a build run would have overwritten the current text with the old. After editing a batch, recompute its SHA-256 over the exact bytes on disk and update its `checksum` in `manifest.json`.

**Security Comparison:**

| PHP System (v2.2.x) | JSON System (v2.3.0+) |
|---------------------|----------------------|
| `require_once` — executes code | `file_get_contents` + `json_decode` — reads data only |
| Parse errors crash admin | JSON errors logged gracefully |
| No tamper detection | SHA256 checksums verify integrity |
| Apostrophe escaping required | Standard JSON encoding |

---

## 5. The 11 Canonical Topic Categories

These are the only valid values for the `'topic'` key in article data. Exact string match required.

| Topic name (exact) | Taxonomy slug |
|---|---|
| Does God Exist? | `does-god-exist` |
| The Problem of Evil | `the-problem-of-evil` |
| Ethics Without God? | `ethics-without-god` |
| Science & Evidence | `science-evidence` |
| The Quran & Its Sources | `quran-and-sources` |
| History, Context & Comparison | `history-context-comparison` |
| Divine Justice & Fairness | `divine-justice-fairness` |
| Islamic Practice & Ritual | `islamic-practice-ritual` |
| Rights & Freedom | `rights-freedom` |
| The Inner Journey | `the-inner-journey` |
| Revelation & Meaning | `revelation-meaning` |

**Deprecated topics — do not use in new article data:**

| Deprecated name | Replaced by | Since |
|---|---|---|
| Examining the Quran | The Quran & Its Sources | v2.3.1 |
| Examining the Sources | The Quran & Its Sources | v2.3.1 |
| History & Context | History, Context & Comparison | v2.3.1 |
| The Bigger Picture | Revelation & Meaning | v2.3.1 |
| Islamic Beliefs & Practice | Islamic Practice & Ritual | v2.3.6 |
| Rights, Freedoms & Hard Questions | Rights & Freedom | v2.3.6 |

`ce-content-sync.php` automatically remaps deprecated topic names during sync. New batch entries should not use deprecated topic names.

---

## 6. Article Ordering Convention

Articles are ordered by the `'order'` integer key, which becomes `menu_order` in
`wp_posts`. The archive template (`archive-ce_article.php`) groups articles by
topic using a hardcoded canonical array, then sorts within each topic by
`menu_order ASC`.

**Order numbers are no longer contiguous per topic.** Earlier versions
(pre-v2.3.6) grouped order numbers in tight ranges per topic — orders 1–14 for
Does God Exist?, 15–22 for The Problem of Evil, and so on. The v2.3.6
redistribution that balanced batches to exactly 24 articles each broke that
contiguity. As of v2.18.15 (manifest 2.8.4) the actual ranges are:

| # | Topic | Count | Order range (non-contiguous) |
|---|---|---|---|
| 1 | Does God Exist? | 12 | 1 to 97 |
| 2 | The Problem of Evil | 9 | 9 to 101 |
| 3 | Ethics Without God? | 5 | 6 to 59 |
| 4 | Science & Evidence | 11 | 5 to 99 |
| 5 | The Quran & Its Sources | 31 | 14 to 145 |
| 6 | History, Context & Comparison | 15 | 16 to 142 |
| 7 | Divine Justice & Fairness | 7 | 28 to 127 |
| 8 | Islamic Practice & Ritual | 8 | 104 to 116 |
| 9 | Rights & Freedom | 17 | 29 to 138 |
| 10 | The Inner Journey | 18 | 30 to 144 |
| 11 | Revelation & Meaning | 12 | 17 to 143 |

**Total: 145 articles.** Reading-sequence ordering on `/articles/` is therefore
determined by the archive template's canonical topic array (groups), then by
`menu_order` within each topic (intra-group sequence). The `'order'` key in
batch JSON is only meaningful relative to other articles of the same topic.

---

## 7. PHP Function Naming Conventions

**Prefix:** `ce_` (Compelling Evidence) — all functions, actions, filters, and option keys.

**File-based grouping:**
- `ce_register_*` — registration functions (CPT, taxonomy, menus)
- `ce_ajax_*` — AJAX action handlers
- `ce_handle_*` — form POST handlers
- `ce_get_*` — data retrieval (pure functions, no side effects)
- `ce_render_*` — HTML output functions (echo/return markup)
- `ce_enqueue_*` — asset registration
- `ce_maybe_*` — conditional one-time runs (guarded by option flags)
- `ce_migrate_*` — database migration routines

**Option keys:** `ce_{descriptor}` — all stored in `wp_options` with this prefix.

---

## 8. CSS Class Naming Conventions

**Prefix:** `ce-` for all theme-specific classes.

| Pattern | Usage |
|---|---|
| `ce-` | Component wrapper (e.g., `ce-nav`, `ce-hero`, `ce-card`) |
| `ce-*-wrap` | Layout wrapper for section |
| `ce-*-inner` | Inner constrained container |
| `ce-*-btn` | Button variants |
| `ce-*-link` | Link variants |
| `ce-*-title` | Heading elements |
| `ce-*-text` | Text content blocks |

No BEM. Single class per element, nested selectors in CSS.

---

## 9. Database Tables

Two custom tables are created on theme activation:

**`{prefix}_ce_analytics`** — Privacy-first analytics storage
- Columns: id, event_type, event_data (JSON), visitor_hash, session_id, page_url, referrer, device_type, created_at
- Indexes: event_type, created_at, visitor_hash, session_id

**`{prefix}_ce_engagement`** — Individual vote/resonance records (for duplicate prevention)
- Columns: id, post_id, user_id, ip_hash, action_type, created_at
- Indexes: post_id + action_type, ip_hash + post_id + action_type

Both tables use `$wpdb->get_charset_collate()` for proper UTF-8 mb4 support.

**Creation rule (since 2.6.21).** Tables are created through `ce_create_table()` in `inc/ce-db.php`, which runs the `CREATE TABLE IF NOT EXISTS` statement directly and confirms the result with `ce_table_exists()`. Theme code must not call `dbDelta()` or require `wp-admin/includes/upgrade.php`; a missing core file there is fatal. Table checks run on `after_switch_theme` and `admin_init` only, never on front-end `init`. A table's version option (`ce_analytics_table_version`, `ce_engagement_db_version`) is written only after the table is confirmed to exist.

**Seeded terms.** The five `ce_qstatus` terms are created by `ce_seed_question_statuses()` on `admin_init` and `after_switch_theme`, gated by the `ce_qstatus_seeded` option. `ce_register_question_status()` registers the taxonomy only and performs no queries.

---

## 10. Version Bumping Checklist

When incrementing the version in `style.css`:

1. [ ] Update `Version:` header in `style.css`
2. [ ] Update version reference in `doc/readme.md`
3. [ ] Update version reference in `doc/ssot.md` (this file)
4. [ ] Add entry to `doc/changelog.md`
5. [ ] Add entry to `doc/upgrading.md` (if migration needed)
6. [ ] Update `readme.txt` version header and changelog section
7. [ ] Update the batch checksums in `manifest.json` if batch files changed (SHA-256 of the bytes on disk)
8. [ ] Test content sync fires on next admin page load
9. [ ] Verify all 145 articles re-sync correctly
10. [ ] Run `for t in tests/*.php; do php "$t" || exit 1; done` and `node tests/analytics-path-test.js`
11. [ ] Update `Stable tag` in `readme.txt` with the version, and add a note to `doc/upgrading.md` when the owner must act

---

## 11. Git Workflow

Main branch is `main`. Version tags follow semantic versioning prefixed with `v`:
- `v2.2.78`
- `v2.3.0`

Distribution zip is built with `git archive`, which honours the `export-ignore` lines in `.gitattributes` (`.claude/`, `bin/`, `tests/`, `phpcs.xml.dist`, `.gitattributes`, `.gitignore`):
```bash
git archive --format=zip --prefix=compelling-evidence/ -o compelling-evidence-2.25.3.zip v2.25.3   # the release tag, as in doc/readme.md
```

---

## 12. Journey File Conventions

**Location:** `/journeys/[slug]-journey.html`

**Slug format:** `{persona}-journey` where persona matches the quiz result key exactly.

**Structure:** Self-contained HTML document, no WordPress template wrapping. Must include:
- `<!DOCTYPE html>`
- `<html lang="en">` (or appropriate lang code)
- `<head>` with inline CSS or link to journey-base.css
- `<body>` with navigation and content
- Progress storage via `localStorage.setItem('ce_journey_progress_{slug}', screenId)`

**Translations:** Place at `/journeys/{locale}/[slug]-journey.html` where locale is WordPress locale string (e.g., `ms-MY`).

---

## 13. Performance Budgets

Hard limits (measured in Chrome DevTools, throttled 4G):

| Metric | Target | Maximum |
|---|---|---|
| First Contentful Paint | < 1.2s | 1.5s |
| Largest Contentful Paint | < 2.0s | 2.5s |
| Time to Interactive | < 3.0s | 4.0s |
| Total Blocking Time | < 100ms | 200ms |
| Cumulative Layout Shift | < 0.1 | 0.15 |

**Asset budgets:**
- CSS (all): < 110 KiB compressed
- JS (all): < 25 KiB compressed
- Fonts: < 180 KiB (6 files × ~30 KiB)
- Hero image: < 150 KiB (WebP with alpha; the verse is 28 KiB)

---

## 14. Font Architecture

All fonts are self-hosted (zero external Google Fonts requests).

### Font Inventory (23 woff2 files, ~1.1MB on disk; browsers download only the families in use)

| Font | Weights | Usage | Size |
|---|---|---|---|
| Playfair Display | 400, 700, 900, 400i | Headings, titles | ~22KB each |
| DM Sans | 300, 400, 500, 600 | UI, labels, body | ~14KB each |
| Cormorant Garamond | 300, 400, 600, 300i, 400i | Article reading body | ~22KB each |
| EB Garamond | 400-800 variable, roman + italic | Optional heading / reading font (OFL) | 69KB + 74KB |
| Special Elite | 400 | Optional typewriter label font (Apache 2.0) | 49KB |
| Sabon Next LT | 400, 700, 400i, 700i | Optional heading / reading font (commercial, licensed by the site owner) | ~100-107KB each |
| CE Hadith | 400 | Arabic text (Noto Naskh Arabic subset) | ~69KB |
| KFGQPC HAFS Uthmanic Script | 400 | Quranic verses only (`--font-quran`), woff2 conversion of the original TTF | 105KB |

**Note:** Amiri font was removed in v2.2.76 (Latin-subset only, useless for Arabic).

### Font Roles (since 2.6.23)

CSS never names a Latin family directly outside `@font-face`. It uses four role variables declared on `:root` in `main.css`:

| Variable | Default | Set by |
|---|---|---|
| `--font-heading` | Playfair Display | Typography → Heading Font (`ce_heading_font`) |
| `--font-reading` | Cormorant Garamond | Typography → Reading Body Font (`ce_reading_font`) |
| `--font-ui` | DM Sans | Fixed |
| `--font-accent` | `var(--font-ui)` | Typography → Label & Eyebrow Font (`ce_accent_font`) |

`inc/ce-fonts.php` holds the registry (`ce_font_registry()`), prints a `:root` override only for roles that differ from their defaults, adds the `ce-accent-typewriter` body class when Special Elite is chosen, and prints the font preload tags in `header.php`. To add a family: add its `@font-face` rules to `main.css`, its file to `assets/fonts/`, its licence to `assets/fonts/licenses/`, and one registry entry naming the roles it may fill.

**Transliteration rule.** Any family offered for the heading or reading role must contain ā ī ū ḥ ṣ ḍ ṭ ẓ ʿ ʾ and their capitals, because titles and article text carry them. The EB Garamond subset was built to include them. Special Elite lacks the dotted consonants and the ʿ ʾ marks, so it is restricted to the accent role, and the accent selector list (end of `main.css` and `templates.css`) must only contain English label elements.

**Sabon Next LT and the fill faces.** Sabon lacks ḥ ḍ ṭ ẓ ʿ ʾ and the capitals Ḥ Ḍ Ṭ Ẓ. The `'Sabon Next LT'` family in `main.css` therefore has two extra `@font-face` rules per style that serve those code points from the EB Garamond files through `unicode-range`. Lowercase letters and ʿ ʾ use `size-adjust: 109.8%` (Sabon x-height 0.439 ÷ EB Garamond 0.400); capitals use `104.8%` (cap height 0.681 ÷ 0.650). The fill rules come after the Sabon rules so they win for their ranges. The Sabon files are format conversions of the licensed TTFs with glyph data unchanged; no licence text ships in `assets/fonts/licenses/` because the licence is held by the site owner. Sabon's x-height is about 14% larger than Cormorant's, so reading text set in Sabon looks larger at the same size; use Font Size Scale to compensate if needed.

**Journey pages.** The static HTML files in `journeys/` declare their own fonts and do not read the role variables.

### Arabic Font Rendering Chain

Quranic text uses `--font-quran` (defined on `:root` in `main.css`), and only Quranic text: `.quran-arabic[data-ce-quran="kfgqpc"]` (a verse the converter below has fitted; an unfitted `.quran-arabic` keeps CE Hadith, so Tanzil text never shows in the KFGQPC face), `.hero-verse-text`, and `.arabic-verse` / `.arabic-large` in the two journey pages that show a verse.
1. **KFGQPC HAFS Uthmanic Script** — Primary. From the King Fahd Glorious Quran Printing Complex, 1,572 glyphs, including the ayah-end sign (U+06DD) and the small high marks. Served as `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2`, never subset. Its licence permits use, copying and distribution free of cost and forbids any modification. The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Its licence text is in `assets/fonts/licenses/`.
2. **CE Hadith** — Fallback for the few code points the Quran face lacks, and the font for all non-Quranic Arabic (hadith, glossary terms, the verse-number ornament).
3. **System fonts** — Noto Naskh Arabic (Android/Linux), Traditional Arabic (Windows), Geeza Pro (macOS/iOS).

### Verse encoding

The KFGQPC face follows the King Fahd Complex's encoding, not Tanzil's: its sukun is U+06E1, its rounded zero is U+0652, U+06DF is a spacing ornament, and Arabic-Indic digits in a verse draw as the ayah-end medallion. The article data is Tanzil-encoded and stays so. `inc/ce-quran-text.php` (`ce_quran_fit_content()`, `the_content` priority 8, before media injection and all link passes) rewrites only the text inside `.quran-arabic` elements: U+0652 to U+06E1, U+06DF to U+0652, and ﴿n﴾ or U+06DD n to n. It skips a verse that already carries U+06E1, and marks each fitted element `data-ce-quran="kfgqpc"` so it never runs twice. Hadith (`.hadith-arabic`), glossary terms and any other Arabic are never touched. The static journey pages carry U+06E1 in their verse markup directly.

### Known Limitation
Ornate brackets ﴿﴾ (U+FD3E-FD3F) are not in the KFGQPC face. They render via CE Hadith.

---

## 15. Accessibility Requirements

All templates must pass these checks:

- `<main>` landmark present (exactly one per page)
- `<nav>` with `aria-label` for navigation regions
- Heading hierarchy correct (no skipped levels). The footer column headings are `h2`, so a page whose only other heading is its `h1` (the 404 page) skips none
- Focus visible on all interactive elements
- Color contrast 4.5:1 minimum for body text
- Color contrast 3:1 minimum for large text/UI components
- Keyboard navigable (Tab order logical, focus traps avoided)
- Alt text on all informative images (decorative images empty alt)
- Form labels associated with inputs

---

## 16. Crosslink Engine Ground Rules

The unified crosslink + tooltip engine (`ce-crosslinks.php`) enforces these rules hardcoded:

1. **Once per keyword** — Any phrase can be linked or tooltipped at most once per article.
2. **No headings** — Never insert links or tooltips inside `<h1>` through `<h6>`.
3. **Paragraph exclusivity** — A crosslink and a tooltip cannot appear in the same paragraph.
4. **Minimum crosslinks** — Every article gets at least 3 crosslinks. Second pass with relaxed rules if needed.
5. **Per-post disable** — `_ce_disable_crosslinks` and `_ce_disable_tooltips` post meta can disable either system.
6. **Per-category disable** — Comma-separated slugs in Theme Options disable both systems for those topic categories.
7. **Post types** — Articles, posts, answered questions and pages (`ce_article`, `post`, `ce_question`, `page`; filter `ce_contextual_links_post_types`), never the front page.
8. **Excluded pages** — Slugs listed under Links & Tooltips → Pages without crosslinks get no crosslinks of either kind; tooltips stay.

### Shared network map and sister-site links (v2.6.39)

`inc/data/network-links.json` is a **shared file, byte-identical in all seven themes** (Compelling Evidence, Abrahamic Religions, Best of Islam, The Injil, Apostle of Doom, Murtadd, Lailatulqadar). It lists each site's base URL and its inner pages with the phrases that lead to them; every phrase belongs to exactly one page across the network. Edit it in one theme, then copy the same file to the other six.

- This site's entries (`"site": "ce"`) join the curated list in `ce_get_default_crosslink_phrases()` and are linked by the unified engine above.
- A curated phrase the map gives to a sister site leaves this site's list and links to that sister page instead.
- `inc/ce-contextual-links.php` links the sister entries at `the_content` priority 21, after the unified engine (20), so its crosslinks and tooltips are already in place and their paragraphs are skipped.
- Sister-link rules: whole phrase, first mention, each address once a page, one added link a paragraph or list item (a paragraph inside a list item counts with the item), never in a paragraph that already has a crosslink or tooltip, never inside headings, links, quotations, citations, Quran or hadith blocks, figures, tables, code, footnotes or any `lang` ar/he/el/syr element. Cap: 3 a page by default (0 to 10), counted apart from the internal cap.
- Markup: `<a class="ce-crosslink ce-ctx-link ce-ctx-link--sister" rel="noopener">`, same tab; it takes the configured crosslink style and colour.
- Extra phrases (Links & Tooltips): `phrase | /articles/slug/` or `phrase | https://<sister host>/path/`, one per line; they win over the map. Any other host or local path is ignored.
- Per-post and per-topic crosslink disables also stop sister links. Filters: `ce_contextual_links_map`, `ce_contextual_links_enabled`.

---

*Last updated: October 2026 (v2.6.39)*
---

## 17. Feed Redirector (`inc/class-ce-feed-redirector.php`)

**Class:** `CE_Feed_Redirector` (singleton)  
**Booted via:** `after_setup_theme` action in `functions.php`  
**Since:** v2.4.9 (stabilised v2.6.2)

Suppresses WordPress RSS/Atom feeds entirely. The site has no use case for syndication feeds.

**What it does:**

| Action | Detail |
|---|---|
| Removes `<link>` autodiscovery | `feed_links` and `feed_links_extra` unhooked from `wp_head` |
| 301 redirects all feed URLs | `/feed/`, `/feed/rss/`, `/feed/atom/`, `?feed=rss2`, author/category/comment variants |
| Noindex header | `X-Robots-Tag: noindex, nofollow` on any feed response that reaches `send_headers` |
| robots.txt rules | 8 `Disallow` lines appended at priority 20 (after CE sitemap rule at priority 10) |
| Sitemap exclusion | Removes `posts` provider from WP core sitemap when no SEO plugin detected |

**Safe contexts:** Skips entirely in WP-CLI, cron, `is_admin()`, and REST API requests.

**SEO plugin detection:** Checks 9 known plugins. If any is active, sitemap exclusion is skipped (the SEO plugin manages that).

**robots.txt priority note:** `ce_robots_txt()` runs at priority 10. The feed redirector appends at priority 20, so the sitemap URL line always appears before the feed disallow block.

**Redirect loop prevention:** If the computed canonical URL still contains `/feed/`, falls back to `home_url('/')`.

**Physical robots.txt conflict:** If a physical `robots.txt` file exists in the WordPress root, the `robots_txt` filter does not run. Feed disallow rules must be added manually in that case.

---

## 18. Retired URLs (`inc/ce-gone.php`)

`ce_maybe_send_gone()` runs on `init` at priority 0 and answers any request whose path begins with a retired prefix with `410 Gone`, `X-Robots-Tag: noindex, nofollow`, and a one-line body, then exits before the main query, the template, or any plugin 404 logging runs.

| Option | Default | Purpose |
|---|---|---|
| `ce_gone_enabled` | `1` | Master switch |
| `ce_gone_paths` | `/shop/manufacturer-site`, `/product-similar-image`, `/product/category/`, and since 2.18.6 the previous owner's shop paths `/f/`, `/etc/`, `/guide/knowledge/`, `/odr/`, `/ctg/`, `/mbr/`, `/iqr/` | Path prefixes, one per line, case-insensitive |

Rules: a blank line or a bare `/` is ignored, so the whole site can never be retired by mistake. A default added in a later version is appended once to a saved list (`ce_gone_merge_defaults()`, which records the defaults it has seen in `ce_gone_defaults_seen`), and one the owner deletes afterwards stays deleted. Admin, AJAX, cron, REST and WP-CLI requests are exempt. Never add a prefix that real content uses.

---

## 19. Directly Drafted Batches and Citation Rules (since 2.6.22)

Every batch is written directly as JSON. When adding a batch: write the file with 2-space indentation and unescaped Unicode, compute its SHA-256 over the exact bytes on disk, add the entry to `manifest.json`, and update `total_articles`.

Citation blocks in new articles follow two rules. Quran Arabic is copied verbatim from a verified Uthmani source, never typed. Hadith Arabic must match the source text of the cited collection, and the batch-007 build script refused to run on any mismatch. From batch-007 onward, `quran-ref` and `hadith-ref` lines carry no leading dash.

---

## 20. Working With the Parent Theme (since 2.6.28)

CE Theme stays a child of Twenty Twenty-Five and is built to coexist with it.

**Template priority.** WordPress gives a block template priority over a PHP template at the same hierarchy level. The parent ships `index`, `home`, `single`, `page`, `page-no-title`, `search`, `archive` and `404` block templates. `ce_prefer_child_php_templates()` in `inc/ce-parent-compat.php` sets aside block templates whose source is a theme file, on the front end only, so CE's PHP templates render. Site Editor customisations (source `custom`) are kept and win, which lets a site owner override a view on purpose. The admin, the Site Editor and the REST API see the parent's templates unchanged. CE ships no block templates; if it ever adds a `templates/` folder, this filter must be narrowed to the parent's files.

**Presets and global styles.** The child `theme.json` keeps every parent preset slug and maps it to CE values, so parent patterns, blocks and any element CE's CSS does not style inherit CE's look instead of Twenty Twenty-Five's white page and Manrope type. Colour: `base` #2a1050, `contrast` #f5f0ff, `accent-1` #e8455a, `accent-2` #0cd4e0, `accent-3` #6b2fa0, `accent-4` #b4a8c7, `accent-5` #1a0a2e, `accent-6` unchanged. Fonts: CE's families are registered for the editor, and the parent's `manrope` and `fira-code` entries are carried over verbatim (their files resolve from the parent folder). Global body and heading styles use `var(--font-ui)` and `var(--font-heading)` with fallbacks, so they follow Theme Options → Typography on the front end. Global styles are emitted with zero specificity, so CE's stylesheets remain authoritative wherever they set a value.

**Parent assets left alone.** The parent's `style.min.css` (611 bytes: link underline thickness, focus outlines, navigation spacing) still loads. CE removes only `wp-block-library-theme`. No CE function uses the `twentytwentyfive_` prefix.

**Parent updates.** `ce_parent_theme_notice()` warns administrators on the Themes screen, the Dashboard and CE Theme Options when the parent is missing or when its major version is higher than `CE_PARENT_TESTED_VERSION`. After testing a new parent release, update that constant and this section.

---

## 21. The 404 Page (since 2.6.29)

`404.php` opens on a random excuse from `ce_404_excuses()` in `inc/ce-404.php`. Each excuse has a headline, a one-line explanation, the argument it riffs on and the slug of the article that treats that argument seriously; the page links to it with "Read the real argument". "Hear another excuse" is swapped client-side by `assets/js/ce-404.js`; without JavaScript its `?excuse=N` link reloads the page on the next excuse. The page sends `noindex, follow` (`ce_404_robots()`, since 2.18.0).

Error pages (since 2.18.0): `inc/ce-error-pages.php` writes `wp-content/maintenance.php` (503, Retry-After 600), `php-error.php` (500) and `db-error.php` (503, Retry-After 600) on activation, on an administrator's admin visit when a file is missing or outdated (since 2.18.3) and from the Install error pages button on Tools & Sync, never over a file without the marker `Compelling Evidence error page drop-in`; `inc/ce-error-page-html.php` builds them and the static pages in `errors/` (`bin/build-error-pages.php`), which assume a site at the domain root. Since 2.18.4 the theme also writes a copy of each static page into `wp-content/compelling-evidence-errors/` with the site's home address, and the `.htaccess` lines on Tools & Sync point there. Every template and include file opens with `defined( 'ABSPATH' ) || exit;`; the drop-ins do not.

**House rules for excuses.** The joke lands on the missing page, the server or the webmaster, never on a faith, a scripture or the reader. Every entry points at a real article (or `''` for a general link to /articles/). Copy follows the site's English rules: no contractions, no em-dashes, no contrastive negation.

---

## 22. Responsive Behaviour (since 2.6.30)

**Test matrix.** Every release that touches layout is checked at 1440, 1280, 1024, 820, 390 and 360px on the home page, the article archive, a single article, a topic page, a plain page, FAQ, glossary, quiz, journeys, a single journey, Ask a Question, Q&A, My Progress, search and 404. Pass conditions: no horizontal overflow, no script errors, tap targets of at least 24px and no text below 12px on phones.

**Article sidebar (901px and up).** Only `.sidebar-sticky` (table of contents + reading progress) is sticky. It sits in `.sidebar-sticky-track`, which fills the sidebar's height, so the group stays in view for the length of the article; the remaining widgets follow the track at the end of the sidebar. A long table of contents scrolls inside its own card. The sidebar itself is never an internal scroll container: that arrangement let the mouse wheel scroll the sidebar and carry the progress card away. Below 901px the sidebar follows the article and the progress card is hidden.

**Top progress bar.** `#ce-reading-progress` sits at the bottom edge of the fixed header (`top: var(--nav-h)`) on all widths and is the progress indicator on phones and tablets.

**Mobile menu.** Closed, `.nav-links` sits wholly above the viewport with `visibility: hidden`, so it neither shows through the header nor takes keyboard focus. Escape closes it; widening the window past 900px closes it.

**Journey pages.** `assets/css/journey-base.css` is the shared responsive layer for all standalone journey HTML files (English and ms-MY). `page-journey.php` injects it after each page's own styles.

---

## 23. Search Guidelines (since 2.6.31)

Reference documents: Google's SEO Starter Guide and Google's list of structured data features it supports.

**Owner rule (3 November 2026).** The owner keeps all schema.org markup, for GEO, AEO and AIO as well as for Google. No type is ever removed, including types Google does not support. Every type and property must describe something visible on the page, or a plain fact about it (language, date, licence). Where the content is absent, the markup is absent.

**One graph per page.** `ce_schema_nodes()` (`inc/ce-seo.php`, with the page parts in `inc/ce-schema.php`) builds every node, each with a stable `@id` (page URL plus `#fragment`), and `ce_schema_finalize()` merges nodes that share one. Without Rank Math, `ce_schema_jsonld()` prints that graph as the page's only JSON-LD block. With Rank Math, `ce_rankmath_json_ld()` merges it into Rank Math's graph (section 27). No template prints its own block. Journey pages print the same graph from `template-parts/journey/document.php`, and the quiz takes it from `wp_head()`. `tests/schema-graph-test.php` checks it.

**What each page carries.**

- Every page: WebSite (with SearchAction for the site search), Organization, and a WebPage node with language, publisher, breadcrumb and main entity where the page has them. Theme pages add WPHeader, WPFooter and a SiteNavigationElement for the main menu and the footer menu.
- Articles: Article (headline, dates, author, publisher, word count, reading time, keywords, accessibility, copyright), BreadcrumbList, the hero image and every `[ce_figure]` and `[ce_diagram]` as ImageObject with the credit and licence from `inc/articles/media.json`, WPSideBar for the contents rail, and speakable on the title and first paragraph.
- Qur'an and hadith blocks (`quran-citation`, `hadith-citation`): two Quotation nodes each, the Arabic and the English shown under it (`translationOfWork`). Qur'an passages sit in a Chapter (the surah) of the Book "The Qur'an". Hadith sit in the collection Books the reference names, with the hadith number as `identifier`. A grading is marked (`additionalProperty` "grading") only where the reference states one. The article cites the English quotations.
- Glossary terms the article links to are `mentions`, by `@id`, of the DefinedTerm on /glossary/.
- The article's own Sources list (the list after a "Sources" heading): CreativeWork nodes in the Article `citation`, beside the Quotations (since 2.18.10).
- An article's FAQ Items (`_ce_faq_items`): an FAQPage (`#faq`, part of the WebPage), only while the same questions show at the foot of the article (since 2.18.10, by the owner decision of 2026-11-03).
- /faq/: FAQPage. /glossary/: DefinedTermSet with every DefinedTerm. Reader questions in the "published" status: QAPage with a Question, and an Answer only when the page shows one, plus the Article node. Topic pages: CollectionPage with an ItemList of their articles in page order. Ask a Question and Contact: ContactPage. About: AboutPage. Search: SearchResultsPage.
- Quiz: Quiz with every Question and its options as suggestedAnswer. The quiz has no right answers and the page reveals none, so no question has an acceptedAnswer.
- Journeys: the nodes in each `journey.json` (Article, BreadcrumbList, WebPage with speakable) and a LearningResource whose steps are the chapters in reading order, each with the articles it points to.

**FAQPage on journeys and the quiz (since 2.13.0).** Each journey and the quiz carry one FAQPage built from `inc/data/standalone-faq.json`, the same file as the visible FAQ section at the foot of the page (section 31, owner decision of 2026-11-03). The old FAQPage nodes in `journey.json` are gone, and `tests/schema-graph-test.php` checks that every question appears on the page.

**Left out.** Course, ClaimReview and anything on the progress page, which holds only one reader's own state.

**Meta descriptions.** Every indexable page type has one, at most 130 characters including a call to action (`ce_meta_description_with_cta()`), unique per page. Topic pages use the term description or a count-based sentence; the old placeholder "Compelling Evidence article topic" is ignored. Search results and 404s carry none.

**Titles.** Article titles add "| Topic" only while the whole title stays within 65 characters; titles over 70 characters drop the site name. Standalone pages lead with the topic, brand last.

**Rank Math.** When Rank Math is active it owns titles, meta descriptions, canonical tags, Open Graph, robots.txt and Article schema; the theme prints none of these, so no page carries two of them.

**Owner decision, 2026-12-17** ("every 301 goes through Rank Math, if RM is off then 301 just doesnot exist with the exception of Wordpress core's own canonical redirects"): the theme sends no 301 of its own. `ce_permanent_redirect()` in `inc/ce-redirects.php` is the only sender and stands down unless Rank Math's Redirections module is on. A new redirect uses it. Admin screens' own redirects are not permanent redirects.

**Owner decision, 2026-12-17** ("build it in, should be enabled by default", about the Abstract Box, CitePress and Endmark plugins, which the owner wrote): the three are built into the theme as the Reading features and are on by default. The citation author is the site name, never a personal name (the owner's rule on names in HTML). The structured data author stays fixed in `inc/ce-seo.php`. CitePress analytics and consent are not carried over.

**Owner decision, 2026-12-31** ("Justify CE too"): running text in reading areas is justified.

**Owner decision, 2026-12-24** ("pullquotes in the theme should be similar to this and match the theme colours and layout accordingly. ensure that an article has at least one pullquote"): every article and post shows a pullquote. The sentence is word for word from the piece, chosen by hand in `inc/data/pullquotes.json`; a new article should get an entry there. A quote never lifts an objection the article answers.

**URLs and crawling.** One URL per piece of content: placeholder pages that duplicate a topic 301 to it. Canonicals must point at the URL actually served, never at a redirect. robots.txt allows /wp-includes/ (CSS and JS Google needs to render) and disallows internal search results. The core XML sitemap excludes redirecting and noindexed pages. My Progress is noindexed.

**On the page.** One h1 per page; topic pages use the topic name. Card links read "Read more" visually but carry the article title as screen-reader text; icon-only card placeholders are not links. Every theme image has alt text.

---

## 24. Coding Standard (since 2.6.32)

`phpcs.xml.dist` in the theme root defines the standard: PHPCompatibilityWP for PHP 8.4 and newer, plus the WordPress Security, PreparedSQL, PreparedSQLPlaceholders, DeprecatedFunctions, DeprecatedParameters, EnqueuedResources and StrictInArray sniffs. Run `phpcs` from the theme root before every release; the target is zero errors.

**Rules the codebase follows.**
- Escape at the point of output (`esc_html`, `esc_attr`, `esc_url`, `esc_js`, `wp_kses_post`), never earlier into a variable that is echoed later.
- Unslash, then sanitise, every value from `$_GET`, `$_POST` and `$_SERVER`.
- Custom tables are named with the `%i` identifier placeholder inside `$wpdb->prepare()`; check that `$table` sits at the argument position matching `%i`.
- Every `in_array()` is strict.
- An intentional exception carries a `phpcs:ignore` naming the sniff and a reason: complete static HTML documents (journeys, quiz), pre-sanitised CSS, the static SVG from `ce-icons.php`, and read-only display flags from the query string.

**Runtime check.** Each release is loaded on a local WordPress install with `WP_DEBUG` and `WP_DEBUG_LOG` on: all front-end page types, every CE Theme Options tab, the analytics dashboard, the article and question admin screens, and the analytics and search AJAX endpoints. The log must contain no PHP notices, warnings or deprecations from the theme.

---

## 25. Article Media (since 2.6.33)

**Three kinds of visual material.** `[ce_figure id="…"]Caption[/ce_figure]` for photographs and scans; `[ce_diagram id="…"]Caption[/ce_diagram]` for SVG diagrams in `assets/diagrams/`; plain HTML `<table class="ce-table">` with a `<caption>` for tables. `inc/ce-media.php` renders all three and wraps every article table in a scrollable, labelled region.

**Registry.** `inc/articles/media.json` holds one entry per image: `source` (`wikimedia-commons`, `pexels`, `flickr`), `file`, `url` (original), `thumb`, `page` (source page), `author`, `license`, `license_url`, `alt`, `width`, `height`, optional `crop` as fractions `[left, top, right, bottom]`, `variant` (`photo` or `light`; `light` puts a scan or calligraphy on a paper panel), and `verified` (the date the licence was checked against the source). A figure cannot render without a registry entry, and the credit line (author, licence, source link) is built from the entry. Rules: Commons images are checked through the Commons API (`extmetadata`) for licence and author before registration; Flickr images must carry a Creative Commons or public-domain licence; Pexels images carry the Pexels licence. Every image needs alt text that describes what is seen.

**Import.** `ce_media_import_pending()` copies registry images into the Media Library (three per admin page load, or all from Theme Options → Media → "Import pending images now"), applying any crop and then re-encoding the file with `ce_media_modernise()` (since 2.20.0: AVIF for photographs where the server can encode it, WebP for the `light` variant and as the fallback, the original format when neither can be made; the `ce_media_formats` filter sets the order), and records ids in the `ce_media_attachments` option. Imported figures get srcset and lazy loading; until import, the figure loads the source thumbnail. Attachment meta: `_ce_media_key`, `_ce_media_source`, `_ce_media_license`.

**Diagrams.** SVGs use classes only (`dg-box`, `dg-title`, `dg-text`, `dg-ref`, `dg-label`, `dg-line`, `dg-step`, `dg-bar`), styled in `assets/css/ce-media.css` from the theme's colour tokens, so they follow Theme Options → Colors. Each carries `<title>` and `<desc>`. Every claim in a diagram or table must already appear in the article's own text; visuals summarise, they never add facts.

**Lightbox.** `assets/js/ce-lightbox.js`, no dependencies: grouped navigation, keyboard and swipe, focus management, inline-SVG diagrams. Theme Options → Media → "Open article images and diagrams in a lightbox". The Lightbox2 plugin is not needed and should be deactivated.

**Links and tooltips** never enter figures, diagrams or tables (`ce-crosslinks.php` skips those elements).

**Coverage, measured at 2.6.33.** All 131 articles of the time open with a lead figure placed after the first paragraph; batch 007 also carries diagrams and tables. Registry: 131 images (124 Pexels, 7 Wikimedia Commons).

**Featured images.** A registry entry's `featured_for` names the article whose featured image it becomes on import (cards, Open Graph, Article schema). An editor's own featured image is never replaced. `ce_media_assign_featured()` backfills once per registry change.

**Choosing images.** No identifiable person on articles about leaving Islam, trauma, honour killings, sexuality, mental illness, prison or cult accusations; use objects and landscapes there. No symbols of another religion unless the article is about that scripture. Captions describe what the picture shows; alt text comes from the source's own description where it is accurate. Every pick is reviewed by eye before registration.

**API keys.** The Pexels API key lives only in the `ce_pexels_key` option (Theme Options → Media), never in the theme files or the registry.

**Automatic images (since 2.6.35, `inc/ce-media-auto.php`).** Hourly cron `ce_media_auto_cron`, plus Theme Options → Media → Run now. Each run imports up to ten registered images, then, when "Find and publish lead images" is on, places images on up to five published articles that have no featured image and no `[ce_figure]`.
- *Query:* the two most specific words of the title (stop words and question words removed); then the article's topic; then a safe fallback. On the title query the photograph's own description must mention one of those words.
- *Rules:* `ce_media_auto_banned_words()` (other faiths' symbols, alcohol, pork, weapons, blood, protests, revealing clothing, gambling, tattoos, skulls) rejects any candidate whose description contains them; on sensitive articles (`ce_media_auto_sensitive_words()`: leaving, doubt, trauma, abuse, violence, honour, sexuality, mental illness, jinn, prison, cult, control, fear, anger, terror, hijab, women, slavery, marriage) any candidate describing people is rejected and searches add "landscape". Both lists are filterable. Images narrower than 1,600 pixels and photographs already used or rejected are skipped.
- *Publication:* the entry goes to the `ce_media_auto_registry` option (merged into the registry), is imported, becomes the featured image, and is shown after the first paragraph by a `the_content` filter (`_ce_auto_figure`, `_ce_auto_caption` post meta), so article sync never overwrites it. The caption is the first sentence of the photograph's own description.
- *Corrections:* Replace deletes the image, records the Pexels id in `ce_media_auto_rejected` and picks the next acceptable photograph; Remove deletes it and adds the article to `ce_media_auto_skip`, so it is not filled again. Articles for which no acceptable photograph exists are also skipped.
- *Limits:* the rules read the stock site's own description, which can miss what is in the picture; captions are descriptive, never argumentative. Review the list in Theme Options → Media after each new batch.

## 26. Plugins: native or not (since 2.6.33)

- **Lightbox2** → replaced by the theme's own lightbox.
- **Pretty Search Permalinks (wp-seo-search)** → replaced by `inc/ce-search-permalinks.php` (Theme Options → Links & Tooltips → Search URLs); the theme steps aside if the plugin is still active.
- **Reading Progress Bar** → replaced by `inc/ce-reading-progress.php` (Theme Options → Engagement → Reading progress bar); the theme bar steps aside while the plugin is active (since 2.16.0).
- **Unlist Posts & Pages** → replaced by `inc/ce-unlist.php` (editor sidebar box, Quick Edit, Bulk Edit); off while the plugin is active. The IDs live in `ce_unlisted_posts`, copied once from the plugin's `unlist_posts` (since 2.16.0).
- **Minimalist Social Icons Pack 2.8** → ten of its SVGs ship in `assets/images/social/`, printed by `inc/ce-social-icons.php` (since 2.16.0). Bundle a further icon only when a profile field needs it, and never the two CC BY icons (LinkedIn, Scribd) without adding their credit.
- **Contact Form 7** and **Contact Form CFDB7** → stay plugins (forms and stored messages must survive a theme change). The theme styles CF7 forms (`assets/css/ce-cf7.css`) and loads CF7 scripts only on pages containing a form (`inc/ce-plugin-compat.php`).
- **WPS Hide Login** → stays a plugin: the login URL is a security control and must not depend on the active theme.
- **Login screen plugins** (LoginPress, Custom Login, Login Logo, Branda and the like) → the theme's own login design (`inc/ce-login.php`, `assets/css/ce-login.css`, Theme Options → Security → Login screen: `ce_login_design` default on, `ce_login_logo_url`, `ce_login_message`) steps aside while one is active (`ce_login_plugin_active()`, filterable). It never builds the login URL, so WPS Hide Login keeps working. Body classes `ce-login` and `ce-login--interim`; title through `ce_title_build()` (since 2.17.0).

---

## 27. Rank Math (since 2.6.36)

**Precedence.** Where Rank Math and the theme overlap, Rank Math wins; the theme supplies a value only where Rank Math's is empty (`inc/ce-rankmath.php`). Rank Math ignores `wp_robots` and the core sitemap filters, so `inc/ce-search-hygiene.php` repeats the rules for it: My Progress is noindexed; the redirecting pages, My Progress, the sample page and unreviewed questions stay out of its sitemap.
- Title, meta description, canonical: printed by Rank Math. Empty values are filled through `rank_math/frontend/title`, `rank_math/frontend/description` and `rank_math/frontend/canonical` from `ce_get_meta_description()` and `ce_get_canonical_url()`.
- JSON-LD: Rank Math's graph is the only block. `ce_rankmath_json_ld()` (`rank_math/json_ld`) merges the theme graph into it. A theme node whose `@id` Rank Math already has fills that node's empty properties. For the families Rank Math builds (Article, Organization, WebSite, BreadcrumbList, WebPage and its subtypes) the theme adds no second node: it fills the empty properties of Rank Math's (citations, figures, mentions; a plain WebPage takes the page's subtype, such as QAPage), and theme references are pointed at Rank Math's `@id`. Every other theme node is added under its own `@id`. `ce_schema_jsonld()` prints the theme graph only without Rank Math.
- robots.txt, sitemaps, Open Graph: Rank Math only.

**Article SEO data.** `inc/articles/seo.json` holds, per article slug, `focus_keyword` (primary keyword first, then related terms already present in the text), `title` and `description` (130 characters including a call to action). `ce_rankmath_fill_empty_fields()` writes them to `rank_math_focus_keyword`, `rank_math_title`, `rank_math_description` only where empty, after every content sync and once whenever seo.json changes. Editor changes in Rank Math are never overwritten.

**Keyword rules.** The primary keyword is a contiguous part of the slug (Rank Math's URL test), starts the SEO title or sits in its first half, appears in the description and within the first 10 percent of the text (the lead figure caption carries the SEO title where the opening paragraph does not), and in the lead image's alt text. Related keywords bring the combined density between 1.0 and 2.5 percent. No keyword is used twice.

**Content analysis.** Rank Math scores editor text. `assets/js/ce-rankmath-admin.js` hooks `rank_math_content` and, while the editor text matches the saved article, gives the analysis the published article body (figures, links, lead image), then calls `rankMathEditor.refresh('content')`. `rank_math/metabox/post/values` declares the theme's table of contents (`assessor.hasTOCPlugin`) for articles with two or more H2 headings.

**Scores (Rank Math 1.0.279, all 131 articles of the time, analysed in the block editor).** With the Content AI module off: 90 to 95. With it on: 85 to 90, because its 5 points are earned only by using Rank Math's paid Content AI. Points still lost by design: content length (articles are 650 to 1,700 words; Rank Math wants 2,500), number in title, and on some titles the sentiment or power-word tests. Two slugs exceed Rank Math's URL length; slugs are not changed.

**Images.** Each article now has three in-body figures (lead, middle, late), plus the featured image: 393 registered images. Rank Math's media test needs four images (counting the featured image) for full marks.

## 28. Content Sync Safety (since 2.6.36)

The orphan pass (trashing articles no longer in the JSON) runs only when the loader reports no errors. Before 2.6.36, one batch failing its checksum removed that batch from the article list and the orphan pass trashed every article in it. After editing any batch file, recompute its checksum in `manifest.json`.

Since 2.18.19 the pass also trashes only posts the sync wrote: each article the sync creates or updates carries `_ce_seed_key` (its bundled slug) and `_ce_seed_hash` (the md5 of the text, title, excerpt and FAQ items it wrote). An article without the key, or whose text, title or excerpt no longer matches the hash, is kept and logged in debug mode.

## 28c. Bundled articles follow the bundle (since 2.18.22)

`inc/ce-sync-review.php` decides what the content sync may touch. The sync records two fingerprints when it writes an article: `_ce_seed_hash` (the text, title, excerpt and FAQ items it wrote, as stored) and `_ce_seed_bfp` (the fingerprint of the bundled entry). An article counts as edited when its stored text differs from `_ce_seed_hash`, or when no record exists.

| Event | Untouched article | Edited article, or no record |
|---|---|---|
| The bundle text changes | Takes the new text, logged | Stays. Listed under Tools with a diff: Take the bundled text, or Keep mine |
| The bundle drops it | Moved to the Trash | Stays, listed |
| A `supersedes` pair names it as old, and the new one is published | redirect (through Rank Math) to the new article at any address, hidden from lists, search, feeds and sitemaps, noindex, then moved to the Trash | Stays, listed |

Only posts that carry `_ce_seed_key` are ever trashed, and nothing is deleted. A bundled article in the Trash is not created again. `inc/data/supersedes.json` is `{ "ce_article": { "old-slug": "new-slug" } }` and ships empty; the `ce_supersedes` filter can add pairs. The Tools tab has a dry-run card, a log of the last 100 changes and a "Run the review sync now" button. `CE_DISABLE_CONTENT_SYNC` in `wp-config.php` switches off updates, removals, the redirect and the hiding; the button handlers check it straight after the nonce. Removals also stop when a batch fails its checksum or the bundle lists more than 10 percent fewer articles than at the last good sync.

**A failed item is retried (since 2.18.25).** `ce_sync_article_content()` writes the option `ce_content_sync_<version>` only when no article failed to create or update and every batch passed its checksum. A failed run also deletes the option, so a forced run that fails after an earlier success is tried again by normal loads. After a run with a failure it sets the transient `ce_content_sync_<version>_retry` for 15 minutes, so the next attempt waits and a persistent failure does not rerun the whole sync on every admin load. A forced run (Tools, `?ce_force_sync`) ignores the wait.

The sync runs when the theme version, a batch checksum, the supersedes map or the guard state changes, so a corrected batch needs no version bump. `inc/articles/manifest.json` is the live manifest. `manifest-clean.json` (version 2.3.5, five batches) is read by no code.

## 28b. Visible FAQ from the bundled files (since 2.18.22)

A bundled article may carry `faq`, a list of `{q, a}` pairs. The loader sanitises them, the sync saves them as `_ce_faq_items`, and `ce_anatomy_faq_section()` shows them under the text. The FAQPage markup is built from the same meta, so it describes only what the page shows (the owner's decision of 2026-11-03).

## 28a. Accessibility (since 2.18.19)

The theme meets WCAG 2.2 AA. Form fields take `--field-edge` and `--focus-ring` from `assets/css/main.css`, so an edge reads at 3:1 and the focus ring never relies on a border tint. `tests/axe-check.js` runs axe-core on the main templates and exits 1 on a serious or critical violation. A release does not ship with one.

## 29. Home Page Arc (since 2.18.5)

`front-page.php` reads as one story from top to bottom. Keep this order, and give a new section a step in it.

| Order | Section | Label | Role |
|---|---|---|---|
| 1 | `.hero` | none | The hook: a verse of the Qur'an, the promise of honest inquiry, and a search box |
| 2 | `.articles` (#articles) | Step 1 · Key Questions | The questions and the evidence: the strongest objections to belief, each with its article |
| 3 | `.journey-entry` | Step 2 · Your personalised path | The argument fitted to the reader: the quiz and the 14 paths |
| 4 | `.quick-access` | Step 3 · Read Further | Where to go next: top questions, reader Q&A, what is new, and Ask a Question |
| 5 | `.cta` (#contact) | Step 4 · Still Searching? | The reader's own next step: get in touch |

The Top Questions and What's New cards open the article archive with `?orderby=popular` (most read in 30 days, from the theme's analytics) and `?orderby=date` (newest articles and answers). `ce_archive_lens()` reads the parameter and the archive prints that list above its topic sections.

The step number comes from `ce_home_step()`, a translatable string of its own, so the section labels keep their translations. The quick-access cards have their own section heading (`.qa-head`, `h2`), and the card titles under it are `h3`.

The order follows `.claude/FARUQI.md`: conviction is reached through evidence, so the questions and their answers come before the invitation, and the page ends by asking the reader to send the questions it has not answered.

---

## 30. Live-Server Hardening (since 2.18.6)

The owner uploads the theme over FTP, and on 4 November 2026 the upload carried `.git` (503 files) to the live site. The server logs showed 500s from direct requests to `wp-settings.php`, `wp-config-sample.php` and `wp-includes/blocks/*.php`.

- **Development files.** `ce_remove_dev_files()` (`inc/ce-housekeeping.php`) deletes every `.git*` entry, `.claude`, `tests`, `bin`, `tools` and `doc` (since 2.18.8) from the theme folder on activation and once per version. It does nothing while `wp_get_environment_type()` is `local` or `development`, or `CE_KEEP_DEV_FILES` is true. It also runs on the first front-end request of a new version, since an FTP update fires no switch hook. A symbolic link is removed, never what it points to.
- **Direct file access.** `ce_sec_sync_htaccess()` keeps a "Compelling Evidence: block direct file access" section in `.htaccess` beside "Block xmlrpc.php". Under `<IfModule mod_rewrite.c>`, with `[F]`, it refuses any path segment starting `.git` or `.claude`, the theme's `tests`, `bin`, `tools` and `doc` (since 2.18.8), PHP in `wp-includes` (except `js/tinymce/wp-tinymce.php` and `ms-files.php`), `wp-admin/includes` and the themes folder, `wp-config.php` (also one folder up, since 2.18.7), `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php` and `readme.html`. `CE_BLOCK_DIRECT_FILES` false leaves it out. `tests/htaccess-files-test.php` checks the lines. The theme folder also ships its own `.htaccess` (mod_alias `RedirectMatch 403` for `.git*`, `.claude` and theme PHP; mod_rewrite for `tests`, `bin`, `tools` and `doc`; a `FilesMatch` for every `.md` file by name, since 2.18.8), and `tests/`, `bin/`, `tools/` and `doc/` each carry one that refuses everything in them; Apache applies them before WordPress runs (since 2.18.7). No page links to `doc/`; the Theme Options "Documentation" link goes to the repository.
- **CLI only.** Every PHP file in `tests/` and `bin/` exits unless it runs from the command line.
- **Users.** A visitor who is not logged in gets no `/wp/v2/users` routes and a 404 for `?author=N` (`ce_sec_hide_user_routes()`, `ce_sec_block_author_query()`). The users sitemap has been off since 2.11.0.
- **Sitemap aliases.** `/sitemap.xml` and `/sitemaps.xml` answer 301 with the index in use: Rank Math's `/sitemap_index.xml` when its sitemap module is on, otherwise `/wp-sitemap.xml` (`ce_sitemap_alias_redirect()`).
- **Links.** Theme links to pages end in a slash (`/articles/`, `/journeys/`, `/quiz/` and the rest), so they no longer cost a 301 each. The footer's Privacy Policy link comes from `get_privacy_policy_url()` and is left out when no privacy page is published.

## 31. Owner decisions and contributor rules

Owner decisions, copied word for word from `.claude/CLAUDE.md`:

- The journey and quiz pages carry FAQPage markup, with a visible FAQ section built from the same data. The owner decided this on 2026-11-03, reversing an earlier note the same day. Structured data still describes only what a page shows, so the questions must appear on the page.

Article anatomy (since 2.18.10): a next step on these pages is only ever keep reading, check the sources, the quiz or a journey, or ask a question. No price, buy button or sales wording. No visible byline (since 2.20.1, owner request of 2026-12-10: "i dont want my name to be visible in html"; the structured data author stays, "schema is fine, dont touch that"). Templates print no author name.

Browser icons (since 2.18.13, at the owner's request of 2026-11-05: "make sure you have favicon too"): every icon is rendered from `assets/images/ce-icon.svg`. Until the owner sets a Site Icon, the theme serves its own set and answers `/favicon.ico`; a Site Icon set by the owner always wins (`ce_owner_site_icon()`).

Image formats (since 2.20.0, owner request of 2026-12-10: "images should be in either AVIF or WEBP format, depending on type and suitability" and "remove the old images which are neither of these formats"): raster images are AVIF for photographs and WebP for line art, scans and graphics with transparency. SVG stays, because it is vector. These files stay PNG or ICO because browsers, phones and WordPress require those formats: `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon-96x96.png`, `apple-touch-icon.png`, `icon-192.png`, `icon-512.png`, `icon-maskable-512.png`, `ce-admin-icon-20.png`, `ce-admin-icon-40.png` and the theme `screenshot.png`. The hero verse is `assets/images/al-rahman-transparent.webp`.

Bible references (since 2.21.0, owner request of 2026-12-17: "if there are Bible verses cited, the verse reference should be linked to https://thebible.exposed site, the source code is the TBE Github"): every Bible reference in article text links to the verse on The Bible Exposed, in the form `https://thebible.exposed/bible/<book>/<chapter>/#v<verse>`, whose book slugs come from the TBE theme's `data/esv` folders. A range links to its first verse. `inc/ce-scripture-links.php` adds the links as the content renders (`the_content`, priority 19, before the cross-site links) never links inside a heading, and never changes the stored text; `tests/scripture-links-test.php` covers it. Qur'an references are never linked this way.

Contributor rules:

- Read `.claude/FARUQI.md` first. Every page, excerpt and design choice answers to it.
- Every title reads `<page> | Compelling Evidence` and stays under 60 characters (`CE_TITLE_MAX`, 59; `tests/title-builder-test.php`). A page whose own title is too long gets a short one in `inc/data/seo-titles.json`.
- English prose follows the anti-AI writing style: no contractions, no em dashes, no banned words, no negative parallelisms, short paragraphs.
- Links to other sites are cross-links. Public text, `readme.txt` included, never calls those sites related, sister sites or a network.
- Article text changes in the JSON batches, with the manifest checksum updated. An edit in WordPress stays; the owner reviews the bundled change under Tools (section 28c).
- A release follows the checklist in section 10.
