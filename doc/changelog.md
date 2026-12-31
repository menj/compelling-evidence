# Changelog: Compelling Evidence theme

All notable changes to this theme are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [2.25.3] - December 2026

### Changed
- Running text in articles, pages, answers and the glossary is justified, with hyphenation. Headings, cards and sidebars keep their alignment.

---

## [2.25.2] - December 2026

### Changed
- The Islamic dilemma article (`islamic-dilemma-quran-and-bible`, `inc/articles/batch-007.json`) links to the full answer on islamicdilemma.info. After the 10:94 paragraph in the muhaymin section, one new paragraph points to the site's reading of 5:48 (`/muslim-response/#muhaymin`). After "What remains of the Islamic dilemma", another points to the whole reply (`/muslim-response/`). No other text changed; the batch-007 checksum in `manifest.json` is updated.

---

## [2.25.1] - December 2026

### Fixed
- Fixes to pullquotes: the automatic picker passes over more reported claims and nested lists, the card keeps clear of the paragraph it quotes, and a WordPress Pullquote block now shows both quote marks. Card styles follow the text direction, and the Compelling Evidence card takes its tint from the theme purple.

---

## [2.25.0] - December 2026

No option key renamed, no stored article text changed.

### Added
- Every article and post shows a pullquote: a sentence taken word for word from the piece, in a card with a thin frame and two large quote marks. The 145 shipped articles have hand-chosen sentences in `inc/data/pullquotes.json`. A piece without one, or whose sentence was edited away, gets a plain statement from its own paragraphs; questions, quotations and reported objections are passed over. New files `inc/ce-pullquote.php` and `assets/css/ce-pullquote.css`.
- A WordPress Pullquote block takes the same design, and a piece that has one gets no second quote.
- Theme Options, Reading, Pullquotes: `ce_pullquote_enabled` (on by default) and `ce_pullquote_color`.

---

## [2.24.0] - December 2026

Fixes from a search audit of the live site. No option key renamed, no stored article text changed.

### Fixed
- Pages were sent with `Cache-Control: public, max-age=31536000, immutable`, so a returning browser could show a year-old copy. Both cache-header functions are removed from `functions.php`; they never reached the static files they were written for.
- With Rank Math active, `/journey/`, the Rights & Freedom placeholders, My Progress and reader questions that answer 404 were in the sitemap.
- With Rank Math active, My Progress was indexable.

### Changed
- The unedited WordPress sample page is moved to draft once, on the first admin page load by an administrator.

### Added
- `inc/ce-search-hygiene.php`, `tests/search-hygiene-test.php`.

## [2.23.0] - December 2026

Three reading features join the theme, on by default. No option key renamed, no stored article text changed.

### Added
- `inc/ce-reading.php`, `inc/ce-abstract-box.php`, `inc/ce-citation.php`, `inc/ce-endmark.php`: the abstract box (`[abstract]`, eight styles, structured data), the citation box (`[cite]`, 20 styles from `inc/data/ce-citation-formats.json`, a copy button and six exports) and the end mark. Each began as a plugin of the owner's (Abstract Box 2.2.9, CitePress 3.0.1, Endmark 4.4.0) and steps aside while that plugin is active. The owner asked for them built in and on by default on 2026-12-17.
- A Reading tab in CE Theme Options, the thirteenth. Options: `ce_abstract_*`, `ce_cite_*` (one checkbox per style and per export) and `ce_endmark_*`. Colours start at the theme palette.
- `assets/css/ce-abstract-box.css`, `ce-citation.css`, `ce-endmark.css` and `assets/js/ce-citation.js`, loaded only on a page that uses them.
- `tests/reading-test.php`.

### Changed
- `single-ce_article.php`, `single.php` and `single-ce_question.php` print the citation box. The author is the site name; no personal name appears.
- The Abstract Box plugin's schema filters in `inc/ce-seo.php` stay for a site that still runs the plugin.

### Not carried over
- CitePress's analytics and consent table, its inline and bibliography shortcodes and its extra meta tags; Abstract Box's block-editor block.

## [2.22.0] - December 2026

Every 301 goes through Rank Math. No option key renamed, no setting removed, no stored article text changed.

### Changed
- `inc/ce-redirects.php` (new) holds the one place a permanent redirect is sent, `ce_permanent_redirect( $url, $from )`. It sends the 301 only while Rank Math is active with its Redirections module on, and first adds the pair to Rank Math's own list so Rank Math serves it from then on. With Rank Math off it returns false and the request carries on. Owner's rule of 2026-12-17.
- These now use it: the legacy purpose-of-life and does-god-exist map and the `/sitemap.xml` and `/sitemaps.xml` aliases (`functions.php`), the `rights-freedom` placeholders (`functions.php`), a bare `/journey/` (`page-journey.php`), renamed article slugs (`inc/ce-content-sync.php`), replaced articles, trashed or not (`inc/ce-sync-review.php`) and feed addresses (`CE_Feed_Redirector`).
- `/?s=term` is no longer redirected to `/search/term/`. One redirect per search term does not belong in Rank Math's list; the search form and the theme's links use the readable address.

### Added
- `tests/redirects-test.php`: nothing is sent without Rank Math, no file outside `inc/ce-redirects.php` sends a 301, and the gate holds the only 301.

### Removed
- `ce_pretty_search_redirect()` and its cases in `tests/search-permalinks-test.php`.

## [2.21.0] - December 2026

Bible references link to The Bible Exposed. No option key renamed, no setting removed, no stored article text changed.

### Added
- `inc/ce-scripture-links.php`: `ce_link_bible_references()` on `the_content` at priority 19 turns each Bible reference into a link to the verse on https://thebible.exposed, in the form `/bible/<book>/<chapter>/#v<verse>` (for example John 14:16 goes to `/bible/john/14/#v16`). A range ("1 John 5:7-8", "Matthew 25:31 to 46") links to its first verse, and a later "; 12:32" in the same book links to its own verse. It matches the sixty-six books and their usual abbreviations, and only when a chapter:verse follows, so the Qur'an, plain names and times are untouched. Text inside links, headings, code, pre, script, style and textarea is skipped, so a heading's text and anchor never change; cite lines and table cells are linked. The links open in a new tab (`target="_blank" rel="noopener"`), carry `class="ce-scripture-ref"` and an `aria-label` holding the full reference and "(opens in a new tab)", so a bare "12:32" is announced with its book. Whitespace, `&nbsp;` and a newline are all accepted between the book and the chapter, and a ">" inside a quoted attribute no longer breaks the tag split.
- The book slugs are the ones the site's own data uses (the 66 folders under the TBE theme's `data/esv`), checked against that list.
- `CE_BIBLE_BASE_URL` (default `https://thebible.exposed/bible/`) and the `ce_scripture_links_enabled` filter.
- `tests/scripture-links-test.php` (21 checks): the address of a verse, a range, a continuation, entities and abbreviations, the cite line, headings and table cells, links and code left alone, the Qur'an left alone, the off switch, and a scan of the 28 references in the article data outside headings (every one links and no text changes).

### Fixed
- `doc/readme.md` listed 43 modules and left out `ce-sync-review`; it now lists all 45.

### Changed
- Verse references now link before the cross-site phrase links run (priority 21), so a reference such as "John 3:16" always goes to the verse.
- Owner request of 2026-12-17 recorded in `doc/ssot.md`, section 31.

---

## [2.20.1] - December 2026

The author name no longer shows on pages. No option key renamed, no setting removed.

### Changed
- `single-ce_article.php` and `single.php` no longer print the "By <name> — <title>" line under the title, and its `.article-byline*` rules are gone from `assets/css/templates.css`. Before, the line appeared whenever the Author Name option held a value.
- The Author Name and Author Profile URL help text says the fields are not shown on pages.
- The Person and Organization structured data is unchanged: the author is still fixed in `inc/ce-seo.php`.

## [2.20.0] - December 2026

Raster images move to AVIF and WebP. No option key renamed, no setting removed.

### Changed
- Registry images are re-encoded on import (`ce_media_modernise()` in `inc/ce-media.php`). Photographs become AVIF when the server can encode it, then WebP; the `light` variant (scans, calligraphy) becomes WebP. Animated GIF, SVG, AVIF and WebP sources, and any image the server cannot encode, keep their original format. The `ce_media_formats` filter changes the order.
- The hero verse is `assets/images/al-rahman-transparent.webp` (28 KB, from a 68 KB PNG), and `front-page.php` points to it.

### Removed
- `assets/images/al-rahman-transparent.png` and the unused `assets/images/al-rahman.png`.
- `assets/images/ce-icon-source.png`, replaced by `ce-icon-source.webp` (lossless).

### Unchanged
- The favicons, app icons, admin menu icons and `screenshot.png` stay PNG or ICO, because browsers, phones and WordPress require those formats. Section 31 of `doc/ssot.md` lists them.
- Images already in the Media Library keep their format.

## [2.19.1] - December 2026

One article loses its box of outside links. No feature removed, no option key renamed.

### Changed
- `islamic-dilemma-quran-and-bible` (`inc/articles/batch-007.json`): the box at the end, headed "Further reading on the Islamic dilemma" with the line "Six angles, one question" above it, is removed. It listed six outside sites, which presented them as one set. The article text and its sources are unchanged. The batch checksum in `inc/articles/manifest.json` is updated; the version bump runs the article sync on the next admin page load.
- The per-article murtadd card (`inc/ce-murtadd-counterparts.php`) and the "If the question is personal" boxes are unchanged.

## [2.19.0] - December 2026

The minimum PHP version is now 8.4. No feature removed, no option key renamed, no article or setting changed.

### Changed
- `Requires PHP` in `style.css` and `readme.txt` reads 8.4, in place of 8.0. WordPress refuses to install or update the theme on an older PHP and shows the reason on the Themes screen.
- `phpcs.xml.dist` checks for PHP 8.4 and newer (`testVersion` `8.4-`), in place of 8.0 to 8.4.
- `tests/schema-graph-test.php` no longer defines its own `array_is_list()`, because PHP has had one since 8.1.
- A scan found no implicitly nullable parameter types, the pattern 8.4 deprecates, and no version checks for an older PHP, so no theme code needed a change.

### Notes for owners
- Check the PHP version your host runs before you update (Tools, Site Health, Info, Server). Ask the host to switch the site to 8.4 first.

## [2.18.25] - November 2026

The content sync retries what failed. No feature removed, no option key renamed.

### Fixed
- `ce_sync_article_content()` recorded a theme version as synced even when an article failed to create or update, so later admin loads skipped it and the article stayed out of date or missing. The version is now recorded only when every item went through. After a failure the sync tries again, at most every 15 minutes (transient `ce_content_sync_<version>_retry`). A forced run ignores the wait. A batch that fails its checksum counts as a failure, and a failed run deletes the version option, so a forced run that fails after an earlier success is also tried again. The Force re-sync tools also clear the retry wait, so a requested sync is never held back by it. Reported by CodeAnt on #47 and #48.

## [2.18.24] - November 2026

Documentation only. No theme code, article text, data or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page load after the files are replaced runs the normal upgrade steps.

### Changed
- Counts match the bundle: 145 articles (31 in The Quran & Its Sources), batches 001 to 010 listed in `doc/ssot.md`, and the quiz described as three modes of 5, 10 and 15 questions.
- `doc/readme.md` lists `tests/axe-check.js` among the checks.

## [2.18.23] - November 2026

Documentation only. No theme code, article text, data or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page after the update runs the theme's version-gated steps, among them the content sync (which leaves articles you edited alone, since 2.18.22).

### Changed
- The two hadith cited in `why-people-leave-honour-fate-home` have been read in the text of Sahih al-Bukhari (the Sultaniyya edition, shamela.ws, book 1681) on 2026-11-17: **5136** is the report that a previously married woman is not married until she is consulted and a virgin not until she gives her permission, which is her silence; **5138** is the report of the woman whose father married her against her will and whose marriage the Prophet rejected. Both match what the article says. This replaces the 2.18.15 note that they had not been checked against a hadith collection.
- Not covered by this check: any other hadith in the bundled articles, and every hadith grading.

## [2.18.22] - November 2026

The content sync follows the bundle, safely. No feature removed, no option key renamed.

### Changed
- The sync updates an article it created only while the owner has not edited it. An article with no fingerprint record counts as edited. A post that is not a `ce_article` is left alone. Before, every bundled slug was overwritten once per version.
- An article in the Trash that the sync created is not created again.
- Removals stop when a batch fails its checksum, the bundle lists more than 10 percent fewer articles than at the last good sync, or the loader reports errors.
- The sync runs when the theme version, a batch checksum, the supersedes map or the guard state changes.
- The redirect and the hiding for a superseded article stand behind the same guards as its removal. A slug-only rename of an untouched article applies even when its text is unchanged. Taking the bundled text also clears a bundled FAQ the bundle dropped. The 404 redirect needs a trashed article the sync created. A loader error at the last sync holds the redirect and the hiding like a failed checksum. The automatic and manual runs respect a running sync's lock.

### Added
- `inc/ce-sync-review.php`: fingerprints (`_ce_seed_hash`, `_ce_seed_bfp`), the review card on Theme Options, Tools (dry run, diff, Take the bundled text, Keep mine, run now, a log of the last 100 changes), the `supersedes` map with a 301 at any address, hiding through the unlist module and the Trash, and the `CE_DISABLE_CONTENT_SYNC` switch.
- `inc/data/supersedes.json`, empty.
- `tests/sync-review-test.php`.

## [2.18.21] - November 2026

Canon sections. No feature removed, no identifier renamed.

### Added
- `islamic-dilemma-quran-and-bible` (batch-007): a section "How the New Testament was gathered", three answers added to its FAQ, and the sources, all citing Davidson by printed page.
- `which-old-testament-islamic-dilemma` (batch-010, order 145, topic The Quran & Its Sources, 145 articles in all): the Hebrew, Greek, Catholic, Protestant, Orthodox and Ethiopian lists, with its short title and description in `seo.json`.
- An optional `faq` list on a bundled article. The loader sanitises it and the sync saves it as `_ce_faq_items`, so the article shows the questions and carries FAQPage markup for the same questions. The sync marks such an article with `_ce_faq_bundled` and clears the items only if the bundle later drops the list; FAQ items an editor added to other articles are never touched.

## [2.18.20] - November 2026

Admin settings UI audited against the owner's design system. Presentation only.

### Fixed
- Scroll padding under the sticky Save bar, so a focused field is never hidden by it (2.4.11).

The screen already met the other criteria: cards, no form tables, 12 keyboard-operable tabs, 30 toggle switches, labelled controls, no horizontal scroll at 782 or 375 pixels.

## [2.18.19] - November 2026

WCAG 2.2 AA pass and a content sync fix. No feature removed, no identifier renamed.

### Fixed
- Content sync (`inc/ce-content-sync.php`): the orphan pass trashed every published `ce_article` that was not in the bundled JSON, owner-made articles included. It now trashes only posts that carry `_ce_seed_key`, which the sync sets when it creates or updates an article, and only when its text, title, excerpt and FAQ items still match `_ce_seed_hash`. An owner-made article, or one edited after the sync wrote it, stays.
- Form fields use `--field-edge` (3.8:1 on the card, was 1.3:1), a 4.5:1 placeholder and a visible focus ring (1.4.11, 1.4.3, 2.4.7).
- The consent text on the Ask a question page read at 4.2:1 and now inherits the muted text colour; the required marker uses `--accent-text` (1.4.3).
- The consent box is 24 pixels (2.5.8).

### Added
- `tests/axe-check.js`: axe-core on the main templates at 375 and 1280 pixels.

## [2.18.18] - November 2026

Mobile-first audit at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels on 19 page types. No article text changed, no feature removed and no public identifier renamed.

### Fixed
- Long titles, links and excerpts no longer widen the page. Before, a long article title pushed the page 408 to 2,674 pixels past the screen at every width, and the Ask a question sidebar did the same from 768 pixels up. After, nothing overflows at any of the nine widths (`main.css`).
- The home and 404 search fields shrink to fit a 320 pixel screen, and use 16 pixel text on phones so iOS does not zoom when they are tapped. They ask the keyboard for a Search key.
- Links in cards, the footer and the home journey strip, and the quiz mode boxes (now 24 pixels), meet the WCAG 2.2 target size.
- The glossary entries sit inside a `<dl>`, which fixes 186 axe `dlitem` errors. The unanswered-questions heading and the Ask a question sidebar headings are `h2`, which fixes the heading order.
- Colour contrast: the glossary Arabic, the empty-search text, the suggestion pills, the Browse all articles button and the question topic list are brighter.
- The topic grid minimum is `min(300px, 100%)`.

## [2.18.17] - November 2026

The quiz follow-up routes to the hard texts. No article text changed, no scoring changed, no feature removed and no public identifier renamed.

### Added
- Follow-up (`w`) answers `war` ("Verses on fighting, slavery or people of other faiths"), `women` ("Rules on women: inheritance, testimony or polygamy") `prophet` ("The Prophet's marriages or conduct") and `hell` ("Being told good people of other faiths will burn"), in `journeys/quiz.html`. They answer questions that recur across accounts of leaving Islam, which the follow-up had no answer for. The two scored questions and `SCORING` are untouched, so the path distribution stands.
- `READ_W` entries for the four, and for the existing `text` answer, which had none: `war` (`sword-verse-jizya`, `slavery-in-islamic-sources`, `muhammad-and-warfare`), `women` (`women-in-islam`, `hijab-male-control-or-divine-command`), `prophet` (`aisha-age-marriage`, `prophet-marriages-zaynab-safiyyah-mariyah`), `hell` (`do-good-non-muslims-go-to-hell`, `why-hellfire`) and `text` (`meccan-medinan-abrogation`, `hadith-reliability`).
- `war`, `women`, `prophet` and `hell` in `PICKS` of `bin/build-quiz-murtadd-links.py`, with the matching murtadd pages (`islam-and-violence`, `captives-and-slavery`, `womens-testimony-half`, `the-inheritance-shares`, `the-age-of-aisha`, `polygamy-and-the-condition`, `good-friends-were-never-muslim`, `are-all-non-muslims-damned`), checked against murtadd's seed data. `inc/data/quiz-murtadd-links.json` is rebuilt: 24 pages, up from 18.

### Changed
- `readNext()` in `assets/js/quiz.js` takes at most two articles from the follow-up answer, so one slot of the three always shows the path's own reading. Before, an answer with three entries (such as `war`) filled the list and hid the path's reading. The first two entries of each `READ_W` list are the ones shown.
- The quiz FAQ entry on why the quiz asks about family, free will or life at home also names the texts and rulings people find hardest (`inc/data/standalone-faq.json`; the visible FAQ and the FAQPage node share it).
- The material behind this release is used as anonymous patterns only. No person, family, place, book or quotation is named or used, and the polemical framing of any source is not adopted: the site answers the questions and does not repeat the charges against a community.

## [2.18.16] - November 2026

The counterpart data follows murtadd 1.56.2. No feature removed and no public identifier renamed. No article text changed.

### Changed
- `inc/data/murtadd-counterparts.json` rebuilt with `bin/build-murtadd-counterparts.py` from murtadd's merged `main` (6132ed0): 38 articles, 82 links, up from 74. The eight new links (four doubts and four rebuttals) point to the 1.56.0 doubts and rebuttals on violence at home, honour, the women's space at the mosque and a wife's right to end a marriage, under their reworded 1.56.2 titles.
- `inc/data/quiz-murtadd-links.json` rebuilt from the same data: no change.

## [2.18.15] - November 2026

The quiz meets more of the reasons people give for doubting or leaving, and the follow-up answer now picks articles on this site and the murtadd.org pages that pair with them. One new article; no existing article text changed and no public identifier renamed.

### Added
- Q4 option `H` ("How women and girls are treated, or what is expected of them") and Q10 option `H` ("If God already knows everything, how is my choice free?"), scored in `SCORING` (`4H`, `10H`) towards the Questioning Muslim and the Ex-Believer. In `bin/quiz-sim.js` (200,000 runs) no path moves by more than 1.6 points in any mode, and every path is still reachable.
- Follow-up (`w`) answers `honour`, `fate` and `home`, set in `journeys/quiz.html`.
- `READ_W` in `journeys/quiz.html` and `readNext()` in `assets/js/quiz.js`: the follow-up answer puts up to 3 articles on this site ahead of the path's own reading (`honour`, `fate`, `home` and `law`). No repeats. Every slug is checked against the article batches.
- A "If you are not safe" note on the result (`#res-safety`, `.res-safety` in `assets/css/quiz.css`), shown only for the `home` answer.
- A quiz FAQ entry on why the quiz asks about family, free will or life at home (`inc/data/standalone-faq.json`; the visible FAQ and the FAQPage node share it).
- `honour`, `fate` and `home` in `PICKS` of `bin/build-quiz-murtadd-links.py` and in `inc/data/quiz-murtadd-links.json`, rebuilt from murtadd's seed data. Each pair matches the article `READ_W` shows for the same answer, because the murtadd page names it in `ce_slug`: `i-cannot-bear-to-disappoint-my-parents` and `married-off-without-consent` (honour), `if-it-was-all-written` (free-will-predestination), `i-was-hurt-and-nobody-helped` and `quran-wife-beating-verse` (home).
- New article `why-people-leave-honour-fate-home` (batch-010, order 144, topic The Inner Journey, 144 articles in all). It weighs three questions that recur across accounts of leaving Islam: family honour, free will and fear at home. It is anonymous aggregate material only: no person, family, place, book or quotation from those accounts is named or used. Quran verses are cited by reference. The hadith (al-Bukhari 5136, 5138) are taken from the cited text of the murtadd.org page that carries them, and have not been checked against a hadith collection from this session. Links to six articles here and four murtadd.org pages. `manifest.json` gains the batch and its checksum, and `seo.json` its entry.
- `inc/data/murtadd-counterparts.json` rebuilt from murtadd 1.55.12's seed data: the new article lists two murtadd.org doubts (`i-cannot-bear-to-disappoint-my-parents`, `the-community-let-me-down-as-a-convert`), which carry its slug in `ce_slug`. 38 articles, 74 links. The links go live when murtadd 1.55.12 is deployed. `inc/data/network-links.json` is byte-identical in both themes.

## [2.18.14] - November 2026

The theme speaks of "the other sites" in its settings and readme, and the docs name the subfolder favicon step. No feature removed and no public identifier renamed.

### Changed
- The Links & Tooltips tab (section "Links to the Other Sites", the two switches' labels and descriptions), the tab summary, `readme.txt`, `languages/compelling-evidence.pot` and the code comments say "the other sites". The `ce_sister_links_*` option names and the `ce-ctx-link--sister` class keep their names.
- `readme.txt` and `doc/readme.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.

## [2.18.13] - November 2026

The browser icon set is complete. No feature removed.

### Added
- `assets/images/icon-192.png`, `icon-512.png`, `icon-maskable-512.png`, `favicon.svg` (a copy of `ce-icon.svg`) and `site.webmanifest`, rendered from `ce-icon.svg`.
- `ce_favicon_tags()` prints the SVG icon, the 16px PNG, `favicon.ico`, the manifest link and `theme-color` (#180d2e) on the site (from `header.php`), the login screen and the admin.
- `ce_serve_favicon()` answers `/favicon.ico` with the icon: a day's cache and an ETag, with a 304 while it is unchanged, and HEAD requests get the same headers.
- The error pages and drop-ins carry the CE mark as their tab icon, as a `data:` address, so it shows on any path and in a subfolder install.
- The quiz and journey pages, which never call `wp_head()`, print the same icon tags before `</head>` (`ce_standalone_assets()`).

### Changed
- `favicon.ico` holds 16, 32 and 48px, rendered from `ce-icon.svg`, in place of a single 16px image.
- `favicon-16x16.png`, `favicon-32x32.png`, `favicon-96x96.png` and `apple-touch-icon.png` are rendered again from `ce-icon.svg`. They showed a white C and a coral E, where the SVG, the header wordmark, the login logo and the error pages show a coral C and a white E. The touch icon now sits on a solid background.
- `ce_site_icon_url()` steps aside when the owner sets a Site Icon (`ce_owner_site_icon()`). Before, it replaced the owner's icon with the theme's on every size. It also answers 192 with `icon-192.png` and 270 and up with `icon-512.png`, where it gave the 96px and 180px files before.
- `header.php` no longer hard-codes five icon tags, which WordPress then repeated through the filter; it calls `ce_favicon_tags()`.
- The Organization `logo` falls back to `assets/images/icon-512.png`, a 512px square, in place of `screenshot.png`, which is 880 by 660 but was declared 512 by 512.

## [2.18.12] - November 2026

Documentation only. No code, setting or public identifier changes.

### Changed
- The Nginx theme lines in `doc/readme.md` match `compelling-evidence[^/]*`, so they also refuse the private paths of the `-new` and `-old` folders during an FTP update.
- The FTP update steps in `readme.txt` and `doc/upgrading.md` tell Nginx sites to add those rules before the first FTP update.
- `.claude/skills/theme-docs/SKILL.md` says to do the two renames straight after each other with the admin closed.

## [2.18.11] - November 2026

Documentation only. No code, setting or public identifier changes.

### Changed
- The FTP update steps in `readme.txt`, `doc/upgrading.md` and `doc/readme.md` upload the new folder into `wp-content/themes/` under a temporary name with its `.htaccess` files first, then rename it into place.
- `.claude/skills/theme-docs/SKILL.md` carries the same rule: stage inside `wp-content/themes/`, deny files first, then rename.

## [2.18.10] - November 2026

The article anatomy for `single-ce_article.php` and `single.php`. No section or feature removed and no public identifier renamed.

### Added
- Visible dates in `.article-meta`: Published, and Updated when the article changed a day or more after it was published (`ce_anatomy_dates()`).
- Breadcrumbs on `single.php`, the trail the BreadcrumbList already described: Home, Articles, the topic, the post (`ce_anatomy_breadcrumbs()`).
- "In short" at the top of the text (`ce_anatomy_answer_box()`, `.ce-answer`): the excerpt as the summary, and the key points from a new Key points box (`_ce_takeaways`). The WebPage `speakable` names `.ce-answer` when it shows. The sticky contents leave it out.
- The visible FAQ: the `_ce_faq_items` saved in the FAQ Items box show at the foot of the article as "Questions readers ask" (`ce_anatomy_faq_section()`). The article's FAQPage (`ce_aeo_get_faq_schema()`, `#faq`, part of the WebPage) is emitted only when they show, as the owner decided on 2026-11-03.
- The sources section (`ce_anatomy_sources_section()`): every Qur'an and hadith card the article quotes, in order, each linked to its card (`id="passage-N"`). When the article has its own Sources list, that list stays in place and the section is headed "Passages quoted". The items of that Sources list now join the Article `citation` as CreativeWork nodes, beside the Quotations.
- `inc/ce-article-anatomy.php`, `assets/css/ce-article-anatomy.css` and `tests/article-anatomy-test.php`.

### Changed
- The theme is licensed GNU GPL version 3 or later (`style.css`, `readme.txt`), and the full text ships in a new `LICENSE` file. Bundled fonts and images keep their own licences.
- The sticky contents (`assets/js/ce-toc.js`) show from three sections up, as on the other themes, and skip the "In short" heading.

### Fixed
- The article sidebar was an `aside` inside the `article`, which axe reports as a nested landmark. It is a `div` with the same class.
- The "Did this article help?" heading was an `h4` after `h2` sections. It is an `h3`.
- The hadith reference under each card was too faint for its size (axe colour contrast). It is brighter.

### Already in place
- The sticky contents (`#ce-toc`), the table style and its scrolling region (`.ce-table-wrap`), the quiz and journeys, the sidebar Ask a Question link and the Continue Reading cards.
- The Qur'an and hadith Quotations in the Article `citation` (`ce_schema_scripture()`).
- The byline shows only when the Identity tab has an author name, as before.

## [2.18.9] - November 2026

Documentation release. No code, setting or address changed beyond the version.

### Changed
- `readme.txt` gains a `Stable tag`, update steps by the dashboard and by FTP (show hidden files, upload to a temporary folder and rename it into place, never upload WordPress without `wp-config.php`), the error pages on Tools & Sync, and three questions on the development files, the Security locks and the error pages. Its public text no longer calls the linked sites sister sites or a network, and its version headings lose their em dashes.
- `doc/readme.md` is rewritten for developers and hosts: requirements and hosting, the build, test and release commands, the boot sequence and load order, a complete file map, the content model, every settings tab with its code, the filters and constants, the security layers, both root `.htaccess` sections with their Nginx equivalents, error pages, multisite, and SEO.
- `doc/ssot.md` gains identity facts (schema author, settings screen, content counts, markers, switches, served documents), the owner decision from `.claude/CLAUDE.md` word for word, and contributor rules. The version checklist names the tests and `Stable tag`, and the zip is built with `git archive`.
- `doc/upgrading.md` replaces its general procedure, which switched to another theme and deleted the folder, with update steps that keep the error pages and `.htaccess` sections in place; adds notes for 2.18.5 to 2.18.9; and gains a roadmap.
- This changelog gains the entries for 2.13.0 and 2.14.0, which were only in `readme.txt`.

### Fixed
- Stale facts in the documentation: 143 articles (the files said 131), 93 glossary terms (85), twelve settings tabs (8), JSON batches as the article source (five PHP files), the topic counts and order ranges, the lowercase document names in `doc/`, and a Quick Start step that merged a `.htaccess-performance` file the theme no longer ships.

## [2.18.8] - November 2026

No section or feature removed and no public identifier renamed.

### Fixed
- axe reported a moderate `heading-order` item on the 404 page: its only heading is the `h1`, and the footer's column headings (Topics, Navigate, About) were `h3`. They are now `h2` in `footer.php`, and `.footer-col h2` takes the same style in `assets/css/main.css` (still 0.62rem, uppercase), so nothing looks different. A level-2 heading can follow any heading, so no other page changes.
- `assets/js/ce-analytics.js` matched the page type and cut the article slug from the full address path. With WordPress in a subfolder (`/blog/`) the path is `/blog/articles/<slug>/`, so no article was typed "article" and no `article_view`, scroll depth or completion event was sent. The tracker now strips the home path, read from `CE.homeUrl` (`home_url('/')`), before it matches; with no home address it uses the full path, as before. The pageview's `path` is the path below the home address too. Only the leading `/articles/` is cut from the slug. `tests/analytics-path-test.js` runs the script in a sandbox for a site at the domain root, in `/blog/`, in `/blog` without the slash and in `/sites/ce/`.

### Security
- A live Apache 2.4 check (mod_php, the site at the domain root and in `/blog/`, each with and without mod_alias) of the theme folder's `.htaccess`, the deny files and the two synced `.htaccess` sections found `doc/changelog.md`, `doc/readme.md`, `doc/ssot.md` and `doc/upgrading.md` answering 200. `doc` joins `tests`, `bin` and `tools` in the theme folder's rewrite rule, its `<If>` for a server without mod_rewrite and the site's "Compelling Evidence: block direct file access" section, and `doc/` carries its own deny file. `ce_dev_paths()` lists `doc` too, so the production cleanup deletes the folder, which keeps it off a server that ignores `.htaccess` (nginx). The docs stay in the repository and in a local or development install. A `FilesMatch` on `(?i)\.md$` refuses Markdown files by name with no module beyond the core. Nothing links to them: the Theme Options "Documentation" link goes to the repository. After the change all 73 request paths in each of the 4 setups answered as expected, and `tests/htaccess-files-test.php` treats `doc/` as refused.

### Tested
- `for t in tests/*.php; do php "$t" || exit 1; done` and `node tests/analytics-path-test.js`: all pass. axe on the 404 page at 1280 and 375 pixels: `heading-order` before the change, no violations after.

## [2.18.7] - November 2026

No section or feature removed and no public identifier renamed. These carry over the fixes the review of the sister theme's same code found after 2.18.6 was merged.

### Security
- A theme caught half uploaded answers 503 instead of a fatal error, for every file `functions.php` loads. (`functions.php` itself is parsed before any of it runs, so it cannot guard itself; it is one of the first files an upload sends.) `functions.php` reads its own list of `inc/` files, checks every one is readable before any loads, and loads them inside a `try`, so a missing file or a half-written one (a `ParseError`) gives visitors a short "Back shortly" page with `Retry-After: 300` and `noindex`. The error log gets one line per problem every ten minutes. The login screen (by its path), AJAX, cron and WP-CLI go on, and the admin sees the notice only when a file broke part-way through loading (`ce_incomplete_theme()`). Checked on the scratch site with a file moved away and with a truncated file: 503 for the home page, 200 for `wp-login.php`.
- The theme folder carries its own `.htaccess`, which Apache reads before WordPress starts. In 2.18.6 the site-level rules and the cleanup ran only inside WordPress, so a direct request for a static file such as `.git/config` could arrive first. With `mod_alias` the new file answers 403 for every dot entry anywhere in the theme (`.git`, `.claude`, `.env`, `.vscode` and the like; `.well-known` stays open), with a `FilesMatch` for dot files, a rewrite rule and an Apache 2.4 `<If>` for dot folders where mod_alias is missing, and for any PHP file in the theme. With `mod_rewrite` it also refuses the `tests`, `bin` and `tools` folders, matching the path below the theme folder, whatever that folder's address (`RewriteOptions Inherit` keeps the site's own rules for requests into the folder); without mod_rewrite, an Apache 2.4 `<If>` on the file's own path does the same. `tests/`, `bin/` and `tools/` carry an `.htaccess` of their own that refuses every request into them (`Require all denied`, with the Apache 2.2 form), for a server without mod_rewrite. Styles, scripts, fonts, images and journey files are untouched.
- `wp-config.php` joins the refused core files, in the core folder and in the folder above it, where WordPress also looks. When `wp-config.php` sits above WordPress and the managed `.htaccess` is WordPress's own folder, no rule there can reach it, so the Security tab says so and asks for a server-level denial (`ce_sec_parent_config_uncovered()`).

### Fixed
- The dev-file cleanup and the front-end `.htaccess` sync took their locks with a transient check, which two requests could pass together. Both now use the new `inc/ce-lock.php`. `ce_lock_take()` wins with one `INSERT IGNORE` (`add_option()` is no lock, since it reads first and then inserts with `ON DUPLICATE KEY UPDATE`). Each holder writes its own token, a stale lock is taken over with an `UPDATE` that succeeds only while the old token is still there, and `ce_lock_release()` deletes the row only while it holds the releaser's token. `tests/lock-test.php` checks this against a real SQL table, from two connections. On a multisite network the lock lives in the main site's options table, so every site running the theme shares it. The holder renews the lock while it works (every 200 entries the cleanup deletes, and at least every 30 seconds), so a long run is never taken for a dead one; a holder that finds its lock gone stops at once, leaves every folder above the one it was in, and records nothing, and the callers leave the lock alone until `inc/ce-lock.php` has arrived whole (its last line defines `CE_LOCK_READY`), and the notes between requests (a sync asked for, a removal asked for) live beside the lock, where every site of a network sees them. Each write reads the settings afresh, and a deferred removal also takes out the shared "Block xmlrpc.php" section when the theme switched to is not a sister theme. A request that started before a theme switch does not write this theme's section back after the switch took it out: the stored theme, read past the request's cache, decides. The `.htaccess` lock sits inside `ce_sec_sync_htaccess()`, so admin page loads, theme switches and settings changes all take it. A sync that finds it taken leaves a note, and the holder writes once more before letting go; a sync that still finds a note after three rounds reports itself unfinished, so the next request writes again. A theme switch that finds it taken asks the holder to remove the sections, and the holder does so before releasing. Both the note and the removal request try the lock once more after leaving it, and the holder checks for notes again after it lets go, so a request that arrives in between is not lost.
- The two completion records, `ce_dev_files_removed` and `ce_sec_htaccess_version`, are autoloaded, and the front end reads the record before anything else. In 2.18.6 they cost a database query on every page view.

### Tested
- `for t in tests/*.php; do php "$t" || exit 1; done`: all 10 pass. The housekeeping test covers a held and a stale lock, and the `.htaccess` test covers `wp-config.php` in both places and the theme folder's own file.

## [2.18.6] - November 2026

No section or feature removed and no public identifier renamed.

### Fixed
- axe reported a moderate `region` item on every page: the featured strip (`#featured-strip`, "Read first") in `header.php` sat outside any landmark. It is now a `nav` element named "Read first" (`aria-label`, translated as "Baca dahulu" in `ms_MY`). Its id, classes, links and the hide-on-scroll script are unchanged.
- `ce_archive_lens_posts()` returned an empty list for `?orderby=popular` when every cached article ID had since been unpublished or unlisted, so the lens printed nothing for up to an hour. It now falls back to the reading order under "Where to begin", as it does when there are no figures.

### Security
- Development files go from a live theme folder. On 4 November 2026 the FTP upload carried `.git` (503 files) to the live site. The new `inc/ce-housekeeping.php` deletes every `.git*` entry, `.claude`, `tests`, `bin` and `tools` on activation and once per version, except while `wp_get_environment_type()` is `local` or `development` or `CE_KEEP_DEV_FILES` is true. `functions.php` loads it like every other file, behind the upload guard (2.18.7). Because an FTP update fires no switch hook and may see no admin visit for days, the cleanup also runs on the first front-end request of a new version, behind a one-minute lock. The version is recorded only once every path is gone; a path PHP cannot delete is tried again an hour later from the front end, and on every admin page load. `tests/housekeeping-test.php` covers the environments, the constant, a symbolic link and the once-per-version record.
- A second `.htaccess` section, "Compelling Evidence: block direct file access", sits beside "Block xmlrpc.php" and goes on a theme switch. Under `<IfModule mod_rewrite.c>` it answers 403 for any path segment that starts with `.git` or `.claude`, the theme's `tests`, `bin` and `tools`, PHP files in `wp-includes` (except `js/tinymce/wp-tinymce.php` and `ms-files.php`), `wp-admin/includes` and the themes folder, `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php` and `readme.html`. From 17 October to 4 November those requests gave 77 of the site's 83 HTTP 500s. The rules carry the site's own folder prefixes. `CE_BLOCK_DIRECT_FILES` false leaves the section out. The section is written on the first request of a new version too (`ce_sec_sync_htaccess_once()`), not only on an admin visit, and again on the next request after `CE_BLOCK_DIRECT_FILES` changes; a failed write is retried a minute later. `tests/htaccess-files-test.php` checks the lines and runs them over the paths that must stay open: the admin, `admin-ajax.php`, `wp-cron.php`, `wp-login.php`, the REST API and the editor's assets.
- Every PHP file in `tests/` and `bin/` exits unless it runs from the command line.
- `/wp-json/wp/v2/users` listed the site's accounts to anyone. A visitor who is not logged in now gets no `/wp/v2/users` routes (404), and `?author=N` gives a 404 where WordPress redirected to the author's address and so named the login. Logged-in editors keep both.

### Fixed
- The footer linked `/privacy-policy`, which 404s. Both links now use `get_privacy_policy_url()` and are left out when no privacy page is published.
- `/sitemap.xml` and `/sitemaps.xml` answered 404 with Rank Math active. They now redirect (301) to the sitemap index in use: `/sitemap_index.xml` with Rank Math's sitemap module, otherwise `/wp-sitemap.xml`.
- Retired URLs: the previous owner's shop paths `/f/`, `/etc/`, `/guide/knowledge/`, `/odr/`, `/ctg/`, `/mbr/` and `/iqr/` join the 410 defaults. `ce_gone_merge_defaults()` appends a new default once to a saved list, on the first request after the update, so live sites get them too, and a default the owner deletes stays deleted.
- Links to `/articles`, `/journeys`, `/quiz` and the other pages had no trailing slash, so each click or crawl cost a 301 (418 in the logs). Every `home_url()` page link in the templates, the journey screens and the FAQ answers now ends in a slash.

### Tested
- axe (WCAG 2.0 to 2.2 A and AA, and best practices) on the home page at 1280 and 375 pixels: the `region` item before the change, no violations after.
- On the scratch site: `/wp-json/wp/v2/users`, `?rest_route=/wp/v2/users` and `?author=1` give 404 to a visitor, and `/wp/v2/users` gives 200 to an administrator. `/sitemaps.xml` gives a 301 to `/wp-sitemap.xml`, and `/f/x` gives 410. The home page footer links the privacy page at its own address.
- `for t in tests/*.php; do php "$t" || exit 1; done`: all 9 pass.

## [2.18.5] - November 2026

No section or feature removed and no public identifier renamed.

### Changed
- The home page tells one story, at the site owner's request. The quick-access cards move from straight under the hero to after the journey entry, so the page now runs: hero; Step 1, Key Questions (the article grid); Step 2, Your personalised path (the quiz); Step 3, Read Further (the quick-access cards); Step 4, Still Searching? (the contact invitation). Before, the four cards sat between the hero and the questions, and pointed the reader away before the argument began.
- Each section label carries its step number, from the new `ce_home_step()`. The number is a separate translatable string ("Step %d"), so the existing translations of the labels still apply.
- The quick-access cards have a section head of their own (`.qa-head`): the label, the heading "Where to go next", and one bridging line, "Your path is one way in. These four open the rest of the site, and the last one takes a question of your own." The card titles become `h3` under it; `.qa-card h3` already had the same style as `h2`. The section is labelled by its heading (`aria-labelledby="qa-heading"`).
- On wide screens the quick-access section has 4rem of space below it, now that it sits above the divider and the call to action.
- `doc/ssot.md` section 29 sets out the arc. `doc/readme.md` and `doc/ssot.md` give the current version, which they still gave as 2.18.0.

### Fixed
- The Top Questions card linked to `/articles?orderby=popular`, and the What's New card to `/articles`. The archive ignored the parameter and always lists articles by topic in reading order, so neither card showed what it promised. The archive now honours two lenses, set out by `ce_archive_lens()` and `ce_archive_lens_posts()`, as a short list (`.archive-lens`, `#lens`) above the topic sections, which stay as they were. `?orderby=popular` lists the 10 articles with the most `article_view` events in the theme's analytics over the last 30 days, cached for an hour (`ce_lens_popular`); until there are figures it lists the first 10 in reading order under the heading "Where to begin" and says why. `?orderby=date` lists the 10 newest articles and published reader answers together, each answer marked as one. What's New now links to `/articles/?orderby=date`.
- The Malay catalogue had no entry for the new strings, so the step labels read half in English. `languages/ms_MY.po` and `ms_MY.mo` now carry them, and the lens strings too; the `.mo` keeps its 82 earlier entries.
- `doc/readme.md` said the theme deletes its marked error files when another theme is activated. On a network it leaves them, because `ce_error_remove()` returns early there; the readme now says so.

### Tested
- Home page rendered before and after at 1280 and 375 pixels: sections in the new order, no horizontal overflow, no script errors. axe reports the same single moderate item before and after, the featured strip in the header sitting outside a landmark.

## [2.18.4] - November 2026

No feature removed and no public identifier renamed.

### Changed
- `CLAUDE.md` and `FARUQI.md` moved from the theme root to `.claude/CLAUDE.md` and `.claude/FARUQI.md`. `.gitattributes` export-ignores `/.claude` in place of the `CLAUDE.md` line, so `FARUQI.md`, which had no entry, no longer ships in `git archive` zips either.
- The static 403, 500, 502, 503 and 504 pages now work when WordPress is installed in a subfolder. `ce_error_install()` also writes a copy of each into `wp-content/compelling-evidence-errors/` with the site's name and home address (`ce_error_static_files()`, `ce_error_file_source()`); the automatic install, the admin check, the status table and `ce_error_remove()` cover them like the drop-ins. `ce_error_htaccess_snippet()` points at that folder. `errors/` stays as the copy for a site at the domain root.

### Fixed
- `ce_error_install()` puts a new file in place with a hard link, which fails when a file has appeared since the check, and checks an existing file again just before the swap, so a file someone else wrote in the meantime is never replaced.
- `doc/ssot.md` said the drop-ins were written only from the button; since 2.18.3 they are also written on activation and on an administrator's visit. `doc/readme.md` says what happens on a network.

### Added
- `tests/error-pages-test.php` covers the static copies: written, refreshed for a subfolder home with the `.htaccess` lines under `/blog/`, a foreign file kept, removed on switch.

## [2.18.3] - November 2026

No feature removed and no public identifier renamed.

### Changed
- The error drop-ins no longer wait for the button. `ce_error_auto_install()` runs `ce_error_install()` on `after_switch_theme`, and `ce_error_maybe_install()` runs it on `admin_init` for a user with `edit_theme_options` when a file is missing, is another theme's leftover, or was written for another version, site name or home address (option `ce_error_pages_fingerprint`). **Install error pages** stays.
- A drop-in another theme left behind, marked "Written by the ... theme; safe to delete", is replaced at install (`ce_error_is_other_theme()`, state `theme`). A file without such a mark is still never touched.

### Added
- `ce_error_remove()` on `switch_theme` deletes the drop-ins that carry the theme's marker, and only those.
- `errors/504.html` (gateway timeout), in the design of the 502 page, and an `ErrorDocument 504` line in the tab and `doc/readme.md`.
- `tests/error-pages-test.php` covers the automatic install, the replacement, the removal and the 504 page.

---

## [2.18.2] - November 2026

No feature removed and no public identifier renamed.

### Added
- `does-islam-teach-salvation-by-works` (`inc/articles/batch-007.json`) gains three sections before its closing summary.
  - "Muhammad is in hell": ask for the source. Quran 19:71 to 72, with *wurūd* read as the crossing of the *ṣirāṭ* in al-Ṭabarī and Ibn Kathīr (the report of Ibn Masʿūd), and the texts that say the opposite: Muslim 2278, Muslim 196, Bukhārī 4712.
  - Uthmān ibn Maẓʿūn and "how do you know?": Bukhārī 3929 (and 1243) read as a rebuke to swearing to another person's fate; 46:9 is Meccan and 48:1 to 2 came after al-Ḥudaybiyah; *al-maqām al-maḥmūd* (17:79).
  - Assurance: hope with fear (*khawf* and *rajāʾ*), Quran 39:53, Muslim 26, Bukhārī 7510. It concedes that Sunni Islam gives no personal guarantee of the Protestant kind, and sets beside it Philippians 2:12, 1 Corinthians 9:27, Matthew 7:22 to 23 and the Council of Trent, session 6, canon 16.
- The batch checksum in `inc/articles/manifest.json` is updated; the version bump runs the article sync on the next admin page load.

---

## [2.18.1] - November 2026

No feature removed and no public identifier renamed.

### Changed
- The front end no longer presents other sites as related to this one. Every link stays.
  - `islamic-dilemma-quran-and-bible` (`inc/articles/batch-007.json`): the box at the end is headed "Further reading on the Islamic dilemma", with the same `aria-label`, in place of "The Islamic dilemma across the network". Its six links are unchanged. The batch checksum in `inc/articles/manifest.json` is updated; the version bump runs the article sync on the next admin page load.
  - Journey FAQ (`inc/data/standalone-faq.json`): "on murtadd.org, a sister site of this one." reads "on murtadd.org."; "on murtadd.org, a sister site, with pieces on family, law, prayer and hurt." reads "on murtadd.org, in pieces on family, law, prayer and hurt."
- The structured data names one author: the Person `#author` is "Mohd Elfie Nieshaem Juferi", with `url` `https://menj.bio`, whatever the Author & Identity tab holds (`ce_get_author_person_schema()`). The Author Profile URL and profile links stay in its `sameAs`, then `https://menj.bio`. Job title, bio and `worksFor` are kept. Every Article, Answer, journey Article and page node points to it by `@id`; before, journey Articles and question Answers named the Organization. The Organization's `founder` is a reference to it, and its `sameAs`, where it has one, ends with `https://menj.bio`.
- `ce_schema_one_author()` (`inc/ce-schema.php`) runs on the theme's graph, the stand-alone journey graph and, through `rank_math/json_ld`, Rank Math's. It repoints every `author`, drops the Person Rank Math made for the WordPress user (its references repointed, its `sameAs` kept), and adds the author Person where missing. The publisher stays the site.
- The visible byline still reads the Author Name field. Its help text, and the Author Profile URL's, say what the structured data now does.
- TechArticle and Report nodes get the author reference like other articles, and an Author Profile URL that `esc_url_raw()` empties is left out of `sameAs`, as is any empty entry.
- `tests/schema-graph-test.php` checks all 189 graphs: one author Person with that name, url and sameAs, every `author` pointing to it, and an author on every article and page node, with no other top-level Person.

---

## [2.18.0] - November 2026

Error pages for the moments WordPress cannot build a page. No feature removed and no public identifier renamed.

### Added
- `inc/ce-error-pages.php` writes `wp-content/maintenance.php`, `php-error.php` and `db-error.php` when an administrator presses **Install error pages** on CE Theme Options > Tools & Sync (`admin_post_ce_install_error_pages`, nonce and `manage_options`). Each is written to a temporary name and renamed into place; on a network only the main site writes. The theme never writes them on its own.
- Each file carries the marker `Compelling Evidence error page drop-in` and its kind. A missing file or one with the marker is written; any other file is left alone. The status table reads not installed, installed, outdated or another file left alone.
- `maintenance.php` sends 503 with `Retry-After: 600`; `php-error.php` sends 500, "Something went wrong"; `db-error.php` sends 503 with `Retry-After: 600`, "We cannot reach our database". All three send `X-Robots-Tag: noindex`, the robots meta tag and `no-store`.
- `inc/ce-error-page-html.php` builds the pages in the site's deep purple, coral and cyan, Playfair Display and DM Sans, the CE mark inline, with a light version. Inline style and no WordPress function, so the pages work with the theme half uploaded or the database down.
- `errors/403.html`, `500.html`, `502.html`, `503.html` for `ErrorDocument`, built by `bin/build-error-pages.php`.
- `tests/error-pages-test.php`.

### Fixed
- A direct request to a theme file such as `index.php` ran it outside WordPress and stopped with "Call to undefined function get_header()". Every template and include file without one now opens with `defined( 'ABSPATH' ) || exit;` (22 files). The drop-ins carry no such guard.
- The 404 page sends `noindex, follow` (`ce_404_robots()` in `inc/ce-404.php`).

---

## [2.17.0] - November 2026

A login screen in the site's design. No feature removed and no public identifier renamed.

### Added
- `inc/ce-login.php` and `assets/css/ce-login.css`. Every screen wp-login.php serves takes the night palette: the CE mark (or the custom logo, or a URL set in Theme Options) above the nav wordmark, which links home; a card in the deep tone with a red top edge; a pill button with deep text on the accent (4.9:1); teal focus rings on every field, button and link; 24px or larger targets; a full-width button on phones; and a plain column in the session-expired box. The stylesheet loads only through `login_enqueue_scripts` and every rule is scoped to `body.ce-login` (`ce-login--interim` in that box).
- Colours follow the Colors tab and fonts the Typography tab, printed as custom properties beside the stylesheet. The site is dark only, so the screen declares `color-scheme: dark`.
- The title tag goes through `ce_title_build()`: "Log In | Compelling Evidence", "Lost Password | Compelling Evidence" and so on, under 60 characters.
- Theme Options › Security › Login screen: `ce_login_design` (on by default), `ce_login_logo_url` and `ce_login_message`, a line shown above the log-in form only.
- While a plugin that styles the login screen is active (LoginPress, Custom Login, Login Logo, Branda, Admin Custom Login, Login Designer, Erident), the theme leaves the screen alone; the `ce_login_plugin_active` filter adds others. The module never builds or reads the login address, so WPS Hide Login keeps moving it and the design follows.
- `tests/login-test.php`.

---

## [2.16.0] - November 2026

Four plugins built into the theme: Minimalist Social Icons Pack 2.8, Reading Progress Bar, Unlist Posts & Pages and Pretty Search Permalinks. The progress bar, unlisted posts and search URLs turn themselves off while their plugin is active; the icon pack has no code to clash with. No feature removed and no public identifier renamed. Analytics stays opt-in.

### Added
- Social icons (`inc/ce-social-icons.php`, `assets/css/ce-social-icons.css`, `assets/images/social/`). Ten inline SVG icons from the pack, stripped to one path each and marked `aria-hidden`. Each link has an `aria-label`, a visible focus ring and a 40px target. Colours come from `--ce-social-color` and `--ce-social-hover`, which default to the palette. The row prints in the footer, from the `[ce_social_icons]` shortcode and from the "Social icons" block pattern. X, Facebook and YouTube reuse the existing site fields; Instagram, TikTok, Threads, Bluesky, Mastodon, Telegram and WhatsApp are new URL fields under Author & Identity > Social icons, with a footer switch. The stylesheet loads only when a profile is set.
- Unlisted posts (`inc/ce-unlist.php`, `assets/js/ce-unlist-admin.js`). Every behaviour of the plugin: an "Unlisted" box in the editor sidebar, Quick Edit, Bulk Edit, the Unlisted column, post state and "Unlisted (n)" view, exclusion from listings and adjacent links and `wp_list_pages()`, noindex through `wp_robots` (Yoast's robots array emptied) and through `rank_math/frontend/robots`, and the admin-referer AJAX rule. The theme also drops unlisted posts from the core sitemap, the Rank Math sitemap (`rank_math/sitemap/entry`), the image sitemap, related articles and REST collections for visitors. It works on `pre_get_posts`, so `get_posts()` calls are covered. Each post carries a flag (`_ce_unlisted` meta), and `ce_unlisted_posts` is rebuilt from the flags on every change, so two saves at once cannot drop each other. The plugin's `unlist_posts` is kept equal to it. A list the plugin saved is imported on the first request, front end included, and mirrored again whenever the plugin changes it. While the plugin is active the theme still drops its IDs from the core and Rank Math sitemaps, which the plugin leaves alone.
- `tests/unlist-test.php` and `tests/search-permalinks-test.php`.

### Changed
- The reading progress bar under the header, on articles and posts since 2.6, is now printed by `ce_rpb_render()` on `wp_body_open` (`inc/ce-reading-progress.php`) and driven by `assets/js/ce-reading-progress.js`, one passive scroll listener painting once per animation frame, and a ResizeObserver that repaints when the page height changes. Engagement > Reading progress bar sets it on or off, its colour, height (2 to 8px), top or bottom, and the post types: articles, posts, pages on the default template and reader questions. It stays `aria-hidden`: it repeats the scroll position, and a live progressbar would talk on every scroll. Articles keep the labelled `role="progressbar"` card in the sidebar. Transitions stop under `prefers-reduced-motion`. At the top it sits under the fixed header, clear of the admin bar.
- Pretty search URLs (since 2.6.33) gain the Search base field in Settings > Permalinks, as the plugin had, writing the same `ce_search_base`. A base saved by the plugin is the fallback. `?s=term&paged=2` redirects to `/search/term/page/2/`, and other arguments, arrays such as `post_type[]` included, stay on the address. The base goes through `sanitize_key()` and may not take a slug the theme already uses (`ce_search_reserved_bases()`). Rewrite rules flush when the theme version changes; the marker `ce_rewrite_version` is written only once the stored rules hold the search rule, so a failed flush is retried and a good one never repeats.
- Theme Options fields accept a `url` type, saved through `esc_url_raw()`.

---

## [2.15.1] - November 2026

A schema check on the live site found Articles with no `image` on /articles/is-islam-false/, /journey/agnostic/ and /quiz/, and no `datePublished` on the journey. The live site runs an older theme. On this code, articles already carry an image; the journey's Article (from `journey.json`) still had no image and no dates, and Rank Math's Article on the quiz page had no theme Article to fill it from.

### Fixed
- `ce_schema_article_backfill()` runs at the end of `ce_schema_nodes()` and of `ce_rankmath_json_ld()`. Each top-level Article-family node without `image` gets `ce_schema_article_image()`: the featured image as an ImageObject (the 1200×630 `og-share` size, with width and height), else the Organization logo when `ce_org_logo_width` is 1200 or more, else `screenshot.png`, the fallback articles already use.
- On a single view, a missing `datePublished` or `dateModified` comes from the post (`ce_schema_article_dates()`). Other views get no date. Fields already set stay.
- `tests/schema-graph-test.php` checks every journey's Article for an image and both dates, and the backfill on its own.

---

## [2.15.0] - November 2026

Upgrade to the owner's theme rules of 4 November 2026. No feature removed and no public identifier renamed.

### Changed
- Analytics is opt-in. `ce_analytics_enabled` now defaults to `0`; `ce_theme_analytics_enabled()` gates the tracker enqueue, the quiz and journey tracker injection and the `ce_analytics` endpoint. A stored `1` is kept. `ce_analytics_track_scroll` and `ce_analytics_track_search` reach the tracker through `CE_ANALYTICS`. The daily purge runs whether tracking is on or off.
- Theme Options rebuilt on the admin design system: cards, ARIA tabs with arrow-key, Home and End support, toggle switches, selector cards, live-value sliders, a wp-color-picker grid, a usage card per tab, stacked layout at 782px. `assets/css/ce-theme-options-admin.css` and the new `assets/js/ce-theme-options-admin.js` load on `appearance_page_ce-theme-options` only. Saving goes through `ce_theme_opts_sanitize()` (type, min and max, allowed choices). Option keys, the `manage_options` check and the per-tab nonce are unchanged.
- Security tab assets load with the page, since every tab is in it.
- Template strings, options page strings and the parent-theme notice are translatable; both global admin notices are dismissible.

### Added
- `automatic-feed-links` support (the feed redirector still removes the links), `post_class()` on all post loops, licence header in `style.css`, a Resources section in `readme.txt`, OFL texts for four bundled faces, `.gitattributes`.

### Fixed
- `REQUEST_URI` unslashed and sanitised before parsing in two redirects; `wp_safe_redirect()` for the journey, feed and analytics purge redirects.

## [2.14.0] - November 2026

A mobile and accessibility pass, done to two owner briefs of 4 November 2026: the mobile-first audit and the WCAG 2.2 AA policy. Pages were measured at 9 widths from 320px to 1280px with axe-core. No page scrolled sideways before or after.

### Fixed
- Small labels, counts and excerpts on the purple and dark grounds reach 4.5:1. They sat between 1.3:1 and 4.4:1 on the article index, search, articles, the journey list and every journey chapter. Same hues, higher alpha, so the colours shift a little on desktop as well.
- The journey Continue button had no styles and stood 23px high. It matches the site's teal button at 44px. The closing links on each journey are no longer browser blue.
- The menu button is 44px square and names the menu it opens (`aria-controls`). Mobile menu links, footer links, topic filters and the hero chips are 44px high below 1025px. The home search field uses 16px text, so iOS stops zooming into it.
- The vote buttons under articles have names (Helpful, Not helpful). Collapsed FAQ answers and the hidden scroll hint on the home page no longer take keyboard focus. The current chapter dot carries `aria-current`.
- Every page starts with a Skip to content link, which moves keyboard focus into the content (each `main` element takes `tabindex="-1"`). The journeys had no `main` landmark; the chapters and the FAQ sit inside one.
- Anchor jumps stop below the fixed header and the featured strip. `main.js` sets the offset from their real height, so it shrinks when the strip hides on scroll.
- On phones, a focused quiz option clears the sticky Back and Next bar.
- The journeys and the quiz preload Playfair Display 900 and DM Sans 400. The heading reflowed when they arrived (layout shift up to 0.4 at 768px).

---

## [2.13.0] - November 2026

### Added
- The 14 journey pages and the quiz end with a short FAQ section, 4 or 5 questions each, in native `details` and `summary` elements. Styles are in `assets/css/standalone-faq.css` and use each page's own colours.
- Each of those pages carries a FAQPage built from the same file as the visible section, `inc/data/standalone-faq.json`. It joins the page's one graph by `@id`. The standalone pass no longer strips FAQPage, and the old FAQPage nodes in four `journey.json` files are gone.

### Changed
- The site FAQ says what the quiz records: a start, the suggested path and mode on completion, and how far you got if you leave early. The answers stay in the browser.
- `tests/schema-graph-test.php` requires one FAQPage on every journey and on the quiz, and checks that each question and answer appears in the page's visible HTML.

---

## [2.12.0] - November 2026

The owner keeps all schema.org markup (rule of 3 November 2026). This release adds markup for what the pages already show and gives every page one graph. No type was removed.

### Changed
- One graph per page. `page-faq.php`, `page-glossary.php` and `template-parts/journey/document.php` printed JSON-LD blocks of their own, outside `ce_schema_nodes()`, so with Rank Math active those pages carried a second block. The FAQPage, the DefinedTermSet and the journey nodes are now built in `inc/ce-schema.php` and go into the theme graph. The FAQ questions moved from the template to `ce_faq_sections()`.
- Every node has a stable `@id`: the page URL plus a fragment (`#webpage`, `#article`, `#breadcrumb`, `#faq`, `#quiz`, `#learning`), and the home URL for site-wide nodes (`#website`, `#organization`, `#author`, `#header`, `#quran`). `ce_schema_finalize()` merges nodes that share an `@id`. The Article refers to the author, publisher and page by `@id` in place of nested copies.
- Rank Math merge (`ce_rankmath_json_ld()`): a theme node whose `@id` is in Rank Math's graph fills its empty properties. For Article, Organization, WebSite, BreadcrumbList and WebPage, Rank Math's node stays the only one and takes the theme's missing properties (citations, figures, mentions; a plain WebPage becomes QAPage, CollectionPage or ContactPage as the page is). References to theme `@id`s are pointed at Rank Math's. Before, the theme added one node per missing type, keyed by type, so two nodes of one type overwrote each other.
- Journey pages print one block. Their `journey.json` nodes keep every type (Article, BreadcrumbList, WebPage with speakable, FAQPage); the Organization is the site's own node. `ce_standalone_html_seo()` still removes the FAQPage at serve time.
- WebSite carries a SearchAction again, for the site search at `/?s=`.
- `doc/ssot.md` section 23 records the owner rule and lists what each page carries. Its old list of types never to emit (QAPage, ItemList, Speakable, SearchAction) is gone.

### Added
- Page frame: a WebPage node on every page (CollectionPage, QAPage, ContactPage, AboutPage or SearchResultsPage where the page is one) with language, publisher, breadcrumb, main entity and hero image. Theme pages add WPHeader, WPFooter, a SiteNavigationElement for the main menu and one for the footer menu, and WPSideBar on articles. Articles get speakable on the title and the first paragraph.
- Reader questions in the "published" status: QAPage with a Question. The Answer is marked only when the page shows one; a question still waiting has `answerCount` 0. The Article node stays.
- Quiz: a Quiz node with all 16 questions and their options as `suggestedAnswer`, multiple choice or checkbox as the quiz asks. The quiz says it has no right answers and shows none, so there is no `acceptedAnswer`.
- Journeys: a LearningResource with an ItemList of its chapters in reading order, each with the articles it points to. The Volume II preview is not a step.
- Topic pages: an ItemList of their articles in the order shown.
- Figures: the hero image and every `[ce_figure]` as ImageObject with credit, creator, licence and source page from `inc/articles/media.json`; every `[ce_diagram]` as an SVG ImageObject by the site. 430 figures across the 143 articles.
- Qur'an and hadith: each `quran-citation` and `hadith-citation` block gives two Quotation nodes, the Arabic and the English (`translationOfWork`). Qur'an passages sit in their surah (Chapter) of the Book "The Qur'an" (Wikidata Q428). Hadith sit in the collections the reference names, with the hadith number as `identifier`, and a grading only where the reference states one. The article cites them. 423 blocks across the 143 articles.
- Glossary links in an article (the `[glossary]` shortcode and the tooltip links) are `mentions` of the DefinedTerm on /glossary/, by `@id`. Each DefinedTerm carries its anchor URL and its set.
- `tests/schema-graph-test.php`: renders the graph for the home page, all 143 articles, the FAQ, glossary, quiz, all 14 journeys (before and after the standalone pass), reader questions with and without an answer, a topic page, Ask a Question, About, search and 404, and the Rank Math merge for an article, a question and the FAQ. It checks that the JSON parses, that top-level `@id`s are unique, that every reference resolves and that each type has its properties. With `CE_SCHEMA_VOCAB` set to the schema.org vocabulary file it also checks every type and property name.

---

## [2.11.0] - November 2026

- Journey and quiz pages keep their speakable markup, following the owner's rule to keep all schema.org markup. FAQPage blocks there are still left out, because their questions do not appear on the page as questions and answers.

### Changed
- One title builder (`ce_title_build()` in `inc/ce-seo.php`). Every title tag reads `<page part> | Compelling Evidence` and is 59 characters or fewer. With " | Compelling Evidence" at 22 characters, the page part has 37. The site name is never dropped, and the separator is `|` instead of WordPress's en dash.
- The page part comes from the short title in `inc/articles/seo.json` for articles and from `inc/data/seo-titles.json` for pages (`__front` is the home page). Anything else uses its own title, cut at a word boundary if it runs past 37 characters. Paged archives add "(Page 2)". So does page 2 or later of a post split with `<!--nextpage-->`, and the short title is cut to leave room for it.
- `seo.json` "title" is now the short title for all 143 articles, 37 characters at most. 105 were rewritten as keyword-led short titles, 20 take the article title as it is and 18 kept their old value. Before this release 106 of the 143 article titles went past 59 characters with the site name, and the old builder allowed up to 70 or dropped the name. Now none does.
- Journey and quiz pages run their `<title>` through the same builder.
- Rank Math: the theme stops writing `rank_math_title`. Its title runs through the builder in the `rank_math/frontend/title` filter. Wording an editor typed into the Rank Math title field is kept as the page part, with Rank Math's variables resolved. The bare titles that earlier versions wrote into that field are listed in `inc/data/rankmath-legacy-titles.json`. The admin clears a field once if it still holds exactly that text, and the front end ignores it.
- The users sitemap is off (`wp_sitemaps_add_provider`). Author archives still answer, since the article byline can link to one.
- The Article node of a published reader question moved from `single-ce_question.php` into `ce_schema_nodes()` (`ce_question_article_node()`). Without Rank Math it sits in the theme graph. With Rank Math it is added only when Rank Math's graph has no Article, so a page carries one. A question with no answer yet takes the pending-answer line the page shows as its description, in place of an empty one or the bare question.
- Glossary DefinedTermSet: terms with no Arabic leave out `termCode` instead of printing `null`, the publisher URL follows `home_url()`, and the set carries its page `url`.
- Registry figures shown from the remote file print width and height also when the registry entry has a crop. The remote file is the uncropped original, so its own size is the right one.

### Added
- `/image-sitemap.xml` (`inc/ce-image-sitemap.php`): every published article, post and page with its featured image and each `[ce_figure]` image. Posts are read in batches of 200. Each batch primes its own meta, and its featured images through `update_post_thumbnail_cache()` on a query that holds that batch. robots.txt names it. It stands down while Rank Math, Yoast, All in One SEO, SEOPress, The SEO Framework, SEO by 10Web or Squirrly is active. The last two come from the plugin list in `CE_Feed_Redirector::seo_plugin_active()`, which both files now read.
- `tests/title-builder-test.php`: a plain PHP check of every seeded title (articles, pages, journeys, quiz, topics, home) through the builder, with and without Rank Math.

### Removed
- `ce_hreflang()`. It printed `en` and `x-default` alternates on every page, both pointing at the home page. The site has one language at one set of addresses, so it has no alternates.

All schema types stay, by the owner's rule of 3 November 2026. No article content changed, so the content manifest keeps its version.

---

## [2.10.1] - November 2026

### Changed
- Links to the sister sites follow their new addresses. The owner ruled on 3 November 2026 that no address carries a verse number, a count or a year, and each site now answers its old addresses with a 301.
- `inc/data/network-links.json` is the same file in all seven themes again. It now lists `/articles/sword-verse-jizya/` for this site, where the article moved in an earlier release. It also lists `/journal/prophet-like-moses/` on Abrahamic Religions, the Best of Islam articles without counts, `/rebuttals/quran-wife-beating-verse-in-context/` on murtadd.org and the injil.help paths from its 3.11.0.
- `inc/data/murtadd-counterparts.json`, rebuilt with `bin/build-murtadd-counterparts.py`, links `/doubts/quran-wife-beating-verse/` and `/rebuttals/quran-wife-beating-verse-in-context/`. `bin/build-quiz-murtadd-links.py` was run too and changed nothing.

No content on this site changed, and none of its addresses moved.

## [2.10.0] - November 2026

### Added
- Quiz modes: Quick (5 questions), Standard (10) and Full (15), chosen on a two-column start screen. The order of each is `ORDER` in `journeys/quiz.html`. Quick is questions 8, 10, 3, 5 and 6, the 5-question set from the gentle questions whose result agreed most often with Standard in `bin/quiz-sim.js --pick-quick`. A Quick result offers the rest of Standard (5 more questions, 6 when the follow-up applies) and carries on with the answers kept. The Quick questions stay first in the order, so none is asked twice.
- Full mode adds 5 questions (ids 11 to 15): what would settle a big question, how the Quran struck you, what makes something wrong, how much community matters, and what you feel about death. They help separate the Agnostic from the Freethinker, the Scientist from the Materialist, the Secular Humanist from the Apatheist, and the Questioning Muslim from the Ex-Believer.
- "Not sure, or rather not say" on every question. A skipped question is left out of the scores, and the total is scaled by the weight of the questions answered against the weight of the Standard set. When every question is skipped, the result suggests no path: it links to all 14 paths and offers to answer a few questions, and `quiz_complete` records the persona as `none`.
- A follow-up in Standard and Full, asked only when the leading path is the Questioning Muslim or the Ex-Believer: "Is there one thing that weighs on you most?" Eligibility is checked again on every step, so a revised answer that moves the leader elsewhere drops the follow-up and its answer. It leaves the path as it is and picks the murtadd.org pages in the new "You are not alone" list, shown for the Questioning Muslim, the Ex-Believer and the Committed Muslim.
- `bin/build-quiz-murtadd-links.py` writes `inc/data/quiz-murtadd-links.json` from murtadd's `doubts.json`, `guides.json` and `rebuttals.json`, using the `/doubts/`, `/guides/` and `/rebuttals/` rewrite slugs from its CPT files. It stops on any slug the seed data lacks. `page-quiz.php` prints the data as `CE_MURTADD` with the base URL from the `ce_murtadd_base_url` filter (default `https://murtadd.org`). The two murtadd links that were written into `READ_NEXT` are gone.
- `?from=murtadd` selects Quick and shows "Welcome from murtadd.org. Take your time." Nothing about the answers goes anywhere.
- `bin/quiz-sim.js`: random visitors through each mode, the spread of paths, the Ex-Believer share among Muslim answers, agreement between modes, and a check that each path wins on its own best answers.

### Changed
- All 10 questions are reworded to make disclosure easier, carry a topic label, and run easiest first: 8, 10, 3, 5, 9, 7, 1, 4, 2, 6. Question ids stay the same, so `SCORING` keeps its keys.
- Q4 has a seventh option, "Nothing really; my questions lie elsewhere", scored to the Committed Muslim (3) and the Questioning Muslim (1).
- Q6 ("How does faith sit in your life right now?") is single choice with 6 options. "It has never really been part of my life" merges the old D and F, scored at 0.6 of their sum, and still counts as both for the signal rules.
- The Ex-Believer is dampened with the other paths when Q6 is a Muslim answer, and its boosts all need "It used to matter a great deal" (6C). With random answers, the share of Muslim answers that ended on the Ex-Believer path falls from 44.5% (multi-select) and 1.5% (single) to 0%.
- The result shows "Closest path", the name and description, "Also close to:" with the next 2 paths as links, "Read next", "How this works", share, retake and "Try another path". The percentage bars and the overlap note are gone.
- Analytics: `quiz_start` carries `mode`, `quiz_complete` carries `persona` and `mode`, `quiz_abandon` carries `mode`. `quiz_answer` is no longer sent.
- Progress is stored under `ce_quiz_v2`. Progress saved by 2.9 and earlier is cleared once, since its question numbers no longer match.
- Five path descriptions are reworded for the house style.
- `assets/css/quiz.css` is rewritten: plain surfaces, thin rules, one accent colour, all colours as custom properties.

### Fixed
- Options are native radio buttons and checkboxes inside a `fieldset`, so state, focus and announcements come from the browser. The question heading takes focus after Next, the progress label is an `aria-live` region, and Next is a real `disabled` button until there is an answer.
- `--dimmed` and the hint text pass 4.5:1 on the background.
- Ties on the top score go to the first path in `TIE_ORDER`, a fixed list in the quiz data.
- The quiz `<title>` reads "Find Your Path | Compelling Evidence".

## [2.9.0] - November 2026

- Body text in the journeys is regular weight (400) instead of light (300), so Cormorant Garamond and DM Sans read more clearly on the dark background.

- In the New Atheist journey, three sentences pointed to a chapter whose name had dropped out ("examined in .", "We saw this in .", "touched on in ."). They now read "in the Constant chapter" and "earlier".

### Changed
- The 14 hand-copied journey pages are now 1 template and 14 data folders. `template-parts/journey/` prints the document: head (title, meta and JSON-LD from data, still passed through `ce_standalone_html_seo()`), header with the progress dots, one wrapper per chapter, the Volume II preview, and the scripts. `inc/ce-journey-template.php` loads the data and renders it.
- Each persona lives in `journeys/data/<key>/`: `journey.json` holds the SEO fields, JSON-LD, header label and dots, chapter ids and names, "Go deeper" links, badge name, the resonance switch and the Volume II preview text and links; `style.css` holds the rules only that persona uses; `screens/<id>.html` holds each chapter body exactly as it was written. The hero, reading text, sidebar and closing sections stay in those bodies, since their markup differs from persona to persona.
- The Committed Muslim journey (8 chapters, no Volume II, no resonance widget, no badge) uses the same template. Its `journey.json` simply lists fewer chapters and dots and leaves out `shareName` and `v2_preview`.
- The New Atheist journey now loads `journey.css` like the others. 65 of its rules matched the shared file and are gone from its `style.css`. 16 shared selectors keep the New Atheist version as an override, because they are its own design: `.nav-logo`, `.nav-logo::after`, `.art-hero`, `.choice-body`, `.qb-label`, `.qb-body`, `.npn-btn`, `.npn-btn:hover`, `.evidence-block`, `.eb-label`, `.eb-body`, `.two-col`, `.tc-col`, `.tc-header`, `.tc-title`, `.tc-body`. Where the shared rule sets a property the New Atheist rule did not, the override resets it with `unset`. Its two `.nav-prev-next` rules, its `:root` block and its own rules stay as they were. Its `@font-face` copy is dropped, and 2 short rules undo the shared `sup` and `.tc-col` header colours it never had. Every element has the same computed style as before.
- `page-journey.php` asks `ce_journey_source()` for the journey. The order is data for the locale, an HTML file for the locale (`ms-MY`, then `ms`), English data, English HTML. `ce_get_journey_file()` stays for code that wants the HTML file.
- Interface text is in `journeys/i18n/en.php`: the logo words, the Volume II status, chapter cards and back link, and the strings `journey.js` prints (resume banner, "Go deeper", badge, share buttons, persona names). The theme prints the script strings as `window.CE_JOURNEY_STRINGS`. A locale file such as `journeys/i18n/ms-MY.php` overrides any of them.
- `tests/security-detector-test.php` checks each data folder as one page.

### Fixed
- `journey.css` declares every face the journeys use: DM Sans 300 to 600, Cormorant Garamond 300, 400 and 600 with the 300 and 400 italics, and Playfair Display 400, 700, 900 and 400 italic. Before, only Playfair 400 was declared, so body text, labels and the reading text fell back to system fonts. This changes how every journey looks, as intended. The reading text in Cormorant Garamond 300 is lighter and narrower than the fallback serif.
- The choice cards, the reading-path steps that lead somewhere, the header dots, the logo, the persona name in the header and the completion badge are keyboard-operable. `journey.js` gives them `role="button"` and `tabindex="0"`, Enter and Space press them, and `journey-base.css` draws a focus outline. The badge reports `aria-expanded` for the share row, and the resume banner's close button has a label.
- The New Atheist and Freethinker conclusions were missing one closing `</div>`. The Volume II preview chapter ended up inside the conclusion and showed blank since 2.8.7. Both are closed now.
- 13 transmission chapters had a broken `<p` tag with no content. It is removed; the page looks the same.
- On screens up to 700 px the meta row under each chapter title wraps, and two-column cards may shrink below their text width. The Scientist path badge ran past the right edge, and one Classical Atheist card ran 6 px over.
- The quiz sends `quiz_abandon` with `navigator.sendBeacon()` and, when the browser returns `false`, with `fetch()` and `keepalive`. Before, a refused beacon lost the event.
- The resume banner names the chapter with its label from `CE_JOURNEY`.
- `Version` is 2.9.0 in `style.css`, `readme.txt` and `doc/readme.md`.

---

## [2.8.7] - November 2026

### Fixed
- Each persona journey now shows one chapter at a time. The stylesheets never hid the inactive chapters, so every journey rendered all of them as one long page, and Next or a sidebar step only jumped back to the top. `journey-base.css`, which every journey loads, now hides every `.screen` except the one `goTo()` marks active.
- When a keyboard user presses a button that moves to another chapter, focus now moves to the new chapter. Before, the button was hidden with its chapter and focus fell back to the page.
- The Freethinker journey's completion badge and share text said "The Agnostic" and now say "The Freethinker".

## [2.8.6] - November 2026

### Changed
- The CSS and JS that every journey carried inline now load from the theme. `assets/css/journey.css` holds the 92 rules the journeys shared and `assets/js/journey.js` holds navigation, progress and resume, the resonance widget, "Go deeper" and the completion badge. Each journey keeps its prose, the styles only it uses and a `window.CE_JOURNEY` object with its chapters, sidebar symbol and article links. A journey page is 15 to 31 KB smaller, and the browser caches the shared files between journeys.
- The quiz loads `assets/css/quiz.css` and `assets/js/quiz.js`. Its questions, scoring table, personas and reading list stay in `journeys/quiz.html`.
- `inc/ce-journey-assets.php` registers these files and `journey-base.css` with `wp_register_style()` and `wp_register_script()`, versioned by file time, and prints them in place of the `<!-- ce:... -->` markers. The pages never call `wp_head()`, so plain enqueuing would print nothing.
- Links to other journeys in the resonance widget come from `home_url()`, printed as `window.ceHomeUrl`, since the shared script sits outside the URL rewrite in `page-journey.php`.
- The New Atheist journey keeps all of its styles inline. It styles its nav, hero, sidebar and cards with other declarations for 22 of the shared selectors, and the shared file would change how it looks.
- Where the copies had drifted, the shared script uses the version 11 or more journeys had. The Ex-Believer and Questioning Muslim pages had a shorter resonance script, and the Committed Muslim page had a resume banner without the blur and the `nowrap` on its button.
- A Playwright run over all 15 pages at 375 px and 1280 px, before and after, found the same text, the same sidebar results, the same saved progress, no console errors, and the same computed style on every element.

### Fixed
- The analytics snippet on the journeys and the quiz reads and writes `sessionStorage` inside `try`/`catch`. Where storage is blocked, `ceTrack()` is defined and events are sent.
- Six stray `</nav>` lines in the New Atheist journey are gone.
- `Version` is 2.8.6 in `style.css`, `readme.txt` and `doc/readme.md`.

## [2.8.5] - November 2026

- The progress figures on the progress page, the front page and the article templates use the same Constant-then-Entropy order, so chapter V no longer shows a higher percentage than chapter VI.
- In the New Atheist journey, "Notice the echo of ." named nothing and now reads "Notice the echo."

- Journey and quiz titles read `<page> | Compelling Evidence` again. 2.8.4 changed the source titles to `Compelling Evidence: X`, which the rewrite in `ce_standalone_html_seo()` no longer matched; it now accepts a dash, colon or pipe and puts the brand last after a pipe.
- A stray `<p.` tag in the closing section of 12 journeys is removed, and the one in the Deist sidebar is now `<p>`.

### Fixed
- In the thirteen persona journeys, a click on chapter V in the sidebar opened Entropy, and a click on VI opened Constant. The chapter order is now Constant (ethics), then Entropy (theodicy), as the sidebar, the chapter list on the first screen, the "next chapter" cards and the closing summary already had it. The `screens` and `labels` arrays, the top progress dots, the order of the two screens in the page and the sidebar on the Resonance and Transmission screens follow that order. Next walks the chapters in the same order.
- The closing Resonance screen opened a `<strong>` after "every single one points in the same direction" and never closed it, and a few lines below it had a broken `<p</strong>` tag. The `<strong>` now closes after "Creator." and the broken tag is a plain `<p>`. No text changed.
- `Version` is 2.8.5 in `style.css`, `readme.txt` and `doc/readme.md`. The journeys are static files with no version key, and the article manifest stays at 2.8.4 because no article changed.

## [2.8.4] - November 2026

### Fixed
- The rest of the content the 2.8.2 style pass had cut is back: about 330 more qualifiers and contrasts, most of them in the journeys ("genuinely wrong, and not merely widely disliked", "It seems tolerant, too", "This does not prove that materialism is false"). A second pairing of every old and new sentence finds no claim, qualifier or citation missing. What remains are synonym rewordings and a few negated halves that added nothing ("That is not small." before "That is the largest thing conceivable").
- Some broken sentences from the first rewrite are fixed ("And because it can that can produce", "The figures are shared.").
- `inc/articles/manifest.json` carries the new batch checksums and reads 2.8.4. `Version` is 2.8.4 in `style.css`, `readme.txt` and `doc/readme.md`.

## [2.8.3] - November 2026

### Fixed
- A sentence-by-sentence check of the 2.8.2 style rewrite against the previous text. About 315 sentences had lost a claim, a qualifier or a denial when a reframe was cut ("these words were from Satan" had dropped "and not from God"). Each claim is back, stated directly or split into two sentences.
- About 95 reframes the rewrite missed are rewritten, including the "not X, not Y, but Z" form and "Not a refutation: a complication."
- Punctuation left by em dash removal is fixed where a colon or semicolon broke a sentence: "the very same surah (An-Najm) in which", "In a world of rigid hierarchies (Roman, Persian, Hindu caste)".
- 98 edits inside quotations, pull quotes, objection boxes and Quran translations are reverted, so quoted words match the sources again.
- Question headings read naturally ("Why does the question not matter to you?", "Should theism not carry the evidential burden?"). The quiz links and an article link use the new article titles. Journey meta descriptions spell out their contractions.
- `inc/articles/manifest.json` carries the new batch checksums and reads 2.8.3. `Version` is 2.8.3 in `style.css`, `readme.txt` and `doc/readme.md`.

## [2.8.2] - November 2026

### Changed
- All article text in `inc/articles/batch-*.json` and the journey pages in `journeys/` follow the owner's anti-AI writing style (v2). About 5,700 em dashes became commas, colons, semicolons, parentheses or full stops. About 1,250 contractions are spelled out, and question titles read "Is Religion Not Just A Tool Of Political Control?" and the like.
- Around 300 banned words are replaced with plain ones, most of them in the stock photo captions ("showing" for "showcasing", "detailed" for "intricate"). Some 830 negated reframes ("X is not A. It is B.") now state the claim directly, and 60 runs of sentences that opened with the same words have varied openings.
- Quotations, Quran and hadith translations, testimonies and the quoted sources keep their wording. Proper names and titles stay as published: the New Testament, David Foster Wallace, and Frank Jackson's "What Mary Didn't Know".
- Citation lines under Quran and hadith blocks drop their leading dash. Journey share text and social titles use " | " before the site name.
- `inc/articles/manifest.json` carries the new batch checksums and reads 2.8.2. `Version` is 2.8.2 in `style.css`, `readme.txt` and `doc/readme.md`, so live sites re-sync every article on the next admin page load.

## [2.8.1] - November 2026

### Fixed
- Security: the spam gate exempts a post only when it carries the theme's `_ce_seeded` or `_ce_journey_key` marker, or is written by the theme's own seeding run. A title or slug no longer counts, so a deleted seeded slug grants nothing. Existing seeded posts get the marker once.
- Security: WP-CLI counts as outside the editor for the remote hold; the theme's seeding functions stay exempt when run through WP-CLI.
- Security: private posts are logged as flagged but no longer changed to Pending.
- Security: gambling patterns use the `i` flag, so upper-case Cyrillic is caught without mbstring.
- Security: the daily tally fold deletes only the value it read; the report keeps 30 days including today.
- Security: failed logins older than 24 hours are ignored in the notice and report, and a row restarts its count when its first failure is a day old.
- Security: .htaccess state reads "written" only when `insert_with_markers()` succeeded.
- Security: trashed spam answers 410 at `/?p=ID` too.
- Security tab: "Move selected to Trash" stays disabled while a scan or a trash run is going.
- The detector self-test fails on a missing or invalid JSON file.
- The rights-freedom-N redirect works under a subdirectory install.
- `inc/articles/manifest.json` version reads 2.8.1. `Version` is 2.8.1 in `style.css`, `readme.txt` and `doc/readme.md`.

## [2.8.0] - November 2026

This release gathers the work drafted on a branch as 2.6.49 (slugs), 2.7.0, 2.7.1 and 2.7.2, merged after main released 2.6.49 and 2.6.50.

### Drafted as 2.7.2

- Failed logins are counted with `ce_sec_tally()` instead of rewriting `ce_security_counts` on every attempt, so password guessing (including XML-RPC logins refused while XML-RPC is on) costs one small row write.

### Drafted as 2.7.1

#### xmlrpc.php blocked in .htaccess, cheaper XML-RPC counting

- One switch: `ce_sec_xmlrpc_off` ("Turn off XML-RPC") now controls the WordPress-level block and a server-level block. On Apache, `ce_sec_sync_htaccess()` writes a `Block xmlrpc.php` marker section into the site's `.htaccess` with `insert_with_markers()` (Apache 2.4 `Require all denied` and 2.2 `Deny from all`, each inside `IfModule`). The marker name matches the Abrahamic theme and the other sister themes, so switching between them never writes the block twice.
- The section is checked at most once an hour on `admin_init` (transient `ce_sec_htaccess_checked`) and repaired if missing or changed; it is re-synced when the switch is saved and on `after_switch_theme`, and removed on `switch_theme` or when the switch is off. State is kept in `ce_security_htaccess` (`written`, `off`, `unavailable`) and shown on the Security tab, with a warning when the file cannot be written.
- Refused XML-RPC requests (and forged Jetpack agents) are no longer counted by rewriting the thirty-day `ce_security_counts` array on every request. `ce_sec_tally()` does one atomic upsert on a small non-autoloaded row per event and day (`ce_security_tally_{key}_{Ymd}`); `ce_sec_counts()` folds past days into `ce_security_counts` once a day when the reports are shown. Abrahamic's `abr_sec_count()` still does the full read and rewrite per request; this is the lighter form.
- `Version` is 2.8.0 in `style.css`, `readme.txt` and `doc/readme.md`.

### Drafted as 2.7.0

#### Security tab against remote-publishing spam

Ported from the Abrahamic theme (2.87.0), which was built from the access logs of the October 2026 attack on the sister site abrahamic-religions.com: password guessing through xmlrpc.php from 701 rotating addresses under forged "Jetpack by WordPress.com" user agents, a correct password found, then a casino post every 18 to 20 minutes through wp.newPost under the owner's own account.

- New `inc/ce-security.php`, `inc/ce-security-detector.php`, `assets/js/ce-security.js` and `assets/css/ce-security.css`. A Security tab (`dashicons-shield`) joins Appearance > CE Theme Options, with its five switches in `ce_get_tab_fields( 'security' )` and saved like every other tab. The tools and reports render under the form on that tab only, and the JS and CSS load only there.
- Options `ce_sec_xmlrpc_off`, `ce_sec_app_passwords_off`, `ce_sec_rest_lock`, `ce_sec_spam_gate` and `ce_sec_gone`, all `'1'` by default. `define( 'CE_SECURITY_LOCK', false );` in wp-config.php turns the first three off without touching the options.
- Remote-publishing lockdown: xmlrpc.php answers 403, counted per day and not logged per request (forged Jetpack agents counted apart); application passwords are off; a logged-in REST request that writes must come from a cookie session with a valid `wp_rest` nonce. Anonymous requests and reads are unchanged, so Contact Form 7, the Ask a Question form (admin-post), the quiz, journey progress, votes and analytics (admin-ajax), the block editor and Rank Math work as before. The theme registers no REST routes of its own.
- A correct password sent through XML-RPC is refused even with XML-RPC switched back on, logged, and raises an admin notice to change it. Failed logins are counted by account name over a rolling day; ten or more on a real account raise a notice.
- Spam gate: a post, page, `ce_article` or `ce_question` going public whose title, slug or text reads as gambling spam is saved as Pending and logged; so is anything published from outside the editor. Questions from the Ask a Question form are saved as Pending exactly as before, and the gate leaves them alone until someone makes one public. `ce_topic` and `ce_qstatus` terms are never touched.
- Exempt from the gate and the scan: every article slug in `inc/articles/batch-*.json` (and the old and new slugs in `ce_get_slug_rename_map()`), the pages the theme creates (secondary pages, quiz, progress, journeys, every journey page and its `_ce_journey_key`, `rights-freedom` and its old `-N` copies). The topic names and the 2.2.0 migration terms are never offered for deletion.
- Clean-up: a scan in batches of 100 lists suspected spam with its reasons; selected items move to the trash after a second check, never deleted for good. Trashed spam addresses answer 410 Gone. Empty spam categories are deleted only on request. Buttons revoke every application password and end every session. The existing retired-URL 410 under Performance is unchanged.
- Reports: attacks seen per day, accounts being guessed, administrators with last login, sessions and application passwords, posts and articles per day with burst publishing, seeded content carrying gambling links, and a security log of the last 200 events.
- Detector tuned for this site: weak terms alone ("bet", "betting", "odds", as in Pascal's wager in the Scientist journey) stay below the threshold unless a casino-game word joins them. `tests/security-detector-test.php` scores all 143 articles, their topics, `seo.json`, `media.json`, every journey, the seeded pages and the page templates (3,749 items, no false positive) and catches all 53 attack samples.
- `Version` is 2.8.0 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync as usual.

### Drafted as 2.6.49

#### Verse numbers out of article URLs

- Three article slugs carried verse numbers. Each post is renamed in place by the content sync (same ID, edits and history):
  - `/articles/sword-verse-jizya-9-5-9-29/` is now `/articles/sword-verse-jizya/`
  - `/articles/quran-4-34-wife-beating/` is now `/articles/quran-wife-beating/`
  - `/articles/crucifixion-quran-4-157/` is now `/articles/crucifixion-of-jesus-quran/`
- The old slugs are in `ce_get_slug_rename_map()`. WordPress stores `_wp_old_slug` on rename, and the new `ce_redirect_renamed_article_slugs()` sends a 301 from any old address in the map, so no old URL returns 404.
- The internal links in batches 007 and 009, the crosslink keyword map, the archive grouping, `seo.json` and `media.json` use the new slugs. Titles and text are unchanged. `inc/data/network-links.json` is untouched.
- Rights & Freedom duplicates: the seeding guard was fixed in 2.6.31, so no new copies are made. On existing sites, published `rights-freedom-N` pages that nobody edited move to draft once, from `admin_init`. `/rights-freedom/` and `/rights-freedom-N/` still 301 to `/topic/rights-freedom/`, now also when the page is a draft.
- `manifest.json` checksums updated for batches 007 and 009. `Version` is 2.8.0 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync.

---

## [2.6.50] - October 2026

### Seed data as JSON

- The pages the theme creates are data in `inc/data/seed-pages.json`, read with `json_decode()` by `ce_seed_pages_data()` and never executed. The file holds About, Editorial Policy, Privacy Policy, Contact and Ask a Question (`ce_create_secondary_pages()`, and the About refresh in `ce_update_about_page_v2()`, which used a second copy of the same text), FAQ and Glossary (`ce_create_v2_pages()`), the fourteen journeys and the quiz, progress, journeys and placeholder pages (`ce_get_journey_paths()`, `ce_create_journey_pages()`), and the question statuses (`ce_seed_question_statuses()`).
- If the file cannot be read, nothing is created and the run-once flags stay unset, so the pages are made on a later load.
- Checked against the old code with stubbed WordPress calls: every insert, meta write and option is the same, so nothing on a live site changes.
- Removed the PHP article sources in `inc/articles/backup/` and `build-articles.php`. They no longer matched the batches: the text differed in every one of the 98 articles they shared, and 25 articles had no PHP copy at all. A build run would have written the old text over the current one. The batch files are now the only copy, edited as JSON. The `source` fields pointing at the old files are gone from `manifest.json` and `manifest-clean.json`; `doc/ssot.md` and `doc/readme.md` match.

---

## [2.6.49] - October 2026

### Wording: the two claims of the Islamic dilemma

- `islamic-dilemma-quran-and-bible` calls the two parts of the argument its two claims ("the two claims of the Islamic dilemma are total reliability and total corruption", "its first claim", "the two-part modern form"), the term the sister sites use.
- `euthyphro-dilemma` names the two options of Euthyphro's question its first and second answers, in the body and in the backup source `inc/articles/backup/articles-data-3.php`.
- `FARUQI.md` sets out the Faruqian core, al-tawḥīd as al-Fārūqī set it out in *Al Tawhid: Its Implications for Thought and Life*, which every site in the network rests on. `CLAUDE.md` points contributors to it first.
- `manifest.json` checksums updated for batches 003 and 007. `Version` is 2.6.49 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync.

---

## [2.6.48] - October 2026

### Coverage review of the articles (TF*IDF)

- I ran a TF*IDF comparison over the 143 articles, 14 journeys, the quiz, the FAQ and the glossary, and fixed what it found with the smallest edits that help a reader. No existing sentence, fact or source was changed.
- Three articles never used their focus term in the text, only in a figure caption. Each gains one sentence after the lead: `argument-from-reason` ("the argument from reason"), `quran-written-by-humans` ("written by humans") and `religion-of-your-birth` ("the religion of your birth").
- `no-compulsion-in-religion` never mentioned apostasy, which its three nearest articles all discuss. One sentence now names it and points to the apostasy article.
- The closest pair of articles, `anger-at-religion` and `the-anger-is-real`, is left as it is. One describes the anger phase and the research on it; the other asks what anger can tell you about God. Telling them further apart needs new material from the owner.
- `manifest.json` checksums updated for batches 001, 002 and 005. `Version` is 2.6.48 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync.

---

## [2.6.47] - October 2026

### Quiz reviewed against the new content

- `journeys/quiz.html`: questions 1, 6, 8 and 10 gain a seventh option (G) for readers who met arguments online, follow another faith and are comparing it with Islam, compare religions side by side, or ask whether Islam is true. Each G option has scoring weights, and 6G lowers the two Muslim paths unless 6A or 6E is also chosen. The owner's existing question, option and persona wording is unchanged.
- The result screen shows a "Read next" list of one or two links per path (`READ_NEXT`). They include `is-islam-false`, `islamic-dilemma-quran-and-bible`, the retitled `quran-contradictions-method` and `why-islam-not-christianity`, and two murtadd.org pages already linked from the articles. Every slug was checked against `inc/articles/batch-*.json`, and each label is the current article title.
- Four journey files (`new-atheist`, `antitheist`, `muslim-doubts`, `ex-believer`) linked the retired slug `if-god-answers-prayer-why-cant-you-prove-it`. They now link `does-god-answer-prayer` directly, without the redirect.
- The canonical, `og:url` and structured-data URLs of the Questioning Muslim and Committed Muslim journeys now use `/journeys/muslim-doubts/` and `/journeys/true-muslim/`, to match the other journeys.
- `journeys/readme.txt` describes the G options and `READ_NEXT`, and says there are no Malay journey files yet.
- No article batch changed, so `manifest.json` checksums stay as they are. `Version` is 2.6.47 in `style.css`, `readme.txt` and `doc/readme.md`.

---

## [2.6.46] - October 2026

### New article "Is Islam False? The Arguments Weighed"; three articles retitled for their search clusters

- New article `is-islam-false` (batch-009, order 143, topic Revelation & Meaning). It targets "is islam fake", "is islam false", "is islam a fake religion", "islam fake religion", "why islam is false" and "reasons why islam is false/fake" in the title, excerpt, `seo.json` title and description, and the first 100 words. It states nine common arguments (human authorship, borrowing from the Bible, contradictions and errors, preservation, the Prophet's conduct, hadith, science, morality, the cult comparison), answers each briefly and links to the article here that answers it in full. An FAQ covers six question variants. A "Struggling with doubt yourself?" card (existing `ce-murtadd-card` classes) links six murtadd.org doubt pages, checked against murtadd `inc/data/seed/doubts.json`. Quran text and translation (2:23, 2:111, 4:82, 15:9; 17:36 cited) checked against api.quran.com (`text_uthmani`, Sahih International). No hadith quoted.
- I checked for duplicates first. No existing article asks whether Islam is true or false. Articles that overlap in part (`why-islam-not-christianity`, `quran-written-by-humans`, `was-muhammad-who-he-claimed-to-be` and the single-objection articles) are linked from the new one.
- Three articles are retitled, with slugs unchanged. The title, H1, excerpt, `seo.json` and opening sentence change: `quran-contradictions-method` → "Islam Contradictions: Are There Errors and Problems in Islam?" (SEO title "Islam Contradictions: How to Test the Claims"); `is-islam-a-cult` → "Is Islam a Cult? The Cult Religion Claim Examined"; `why-islam-not-christianity` → "Islam or Christianity: Which Is True? The Evidence".
- Rank Math fills `seo.json` values only into empty fields, so the three retitled articles keep any SEO title or description already saved in Rank Math until those fields are cleared.
- Prose revised to the house style.
- `manifest.json` checksums updated for the edited batches (143 articles). `Version` is 2.6.46 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync.

---

## [2.6.45] - October 2026

### laʿnat Allāh after the name of Paul of Tarsus

- A new `[ce_lanah]` shortcode (`inc/ce-media.php`) sets لعنة الله, "the curse of God", after Paul's name as a calligraphic mark. `.ce-lanah` (`assets/css/main.css`) draws `assets/images/lanat-allah.svg` (copied from injil.help) as a mask in `--accent`, the palette's red, so it follows the Theme Options colours; in forced-colours mode it is drawn in `CanvasText`. The words "laʿnat Allāh, the curse of God" stay inside, visually hidden, for screen readers, search and a copy and paste, and show as written where the browser cannot draw a mask. The sister-link engine (`ce-contextual-links.php`) and the crosslink and glossary engine (`ce-crosslinks.php`) skip `.ce-lanah`.
- There is one placement, in `islamic-dilemma-quran-and-bible` (batch-007), in the paragraph on Paul's letters: "yet the Quran never mentions Paul لعنة الله or any letter". No other article is substantially about Paul. Passing mentions (Paul's revision of Jewish law, Paul's letters as historical sources, the physicist Paul Davies) carry none.
- The mark is placed by hand and kept rare. It never goes in titles, headings, excerpts, SEO descriptions, menus, alt text, structured data or quotations. The article has its own excerpt, so the description fallback that reads raw content is not used.
- The calligraphy is drawn from the outlines of Dubidam Arabic (NamelaType), whose metadata names a free personal-use licence. A web licence is the site owner's to hold.
- `manifest.json` checksum updated for batch-007. `Version` is 2.6.45 in `style.css`, `readme.txt` and `doc/readme.md`; the version change runs the content sync.

---

## [2.6.44] - October 2026

### Islamic dilemma article revised for search, network block added

- `islamic-dilemma-quran-and-bible` (batch-007) keeps its slug, which is already the network's canonical URL and carries the keyword. The title is now "The Islamic Dilemma: Does the Quran Confirm the Bible It Contradicts?". The excerpt and the `seo.json` title (54 chars) and description (144 chars) lead with the focus keyword. The Rank Math focus keyword is `islamic dilemma, tahrif, muhaymin`.
- New sections: where the argument comes from (James White, David Wood), the proof-texts 3:3, 5:68 and 10:94, *taḥrīf al-maʿnā* and *taḥrīf al-lafẓ* (Ibn Ḥazm, Ibn Taymiyya), the classical exegetes on *muhaymin* (Ibn Kathīr 3:128, citing Ibn Jurayj and al-Ṭabarī, Arabic copied from shamela.ws/book/8473/1393), the revelation and the later texts, a step-by-step table, an FAQ and a Sources list. Quran text from api.quran.com (`text_uthmani`).
- A new box, "The Islamic dilemma across the network" (styled with the existing `ce-murtadd-card` classes), links the six sister pieces on abrahamic-religions.com, injil.help, bestofislam.org, apostleofdoom.org, murtadd.org and lailatulqadar.guide. The body also links to four of them and to three related articles here.
- Body: 3,671 words, 75 uses of "Islamic dilemma" (2.04% by count, 4.09% counting the phrase as two words).
- `manifest.json` checksum updated for batch-007. `Version` is 2.6.44 in `style.css`, `readme.txt` and `doc/readme.md`.

---

## [2.6.43] - October 2026

### Added (cross-links with murtadd.org)

- Articles that murtadd.org rebuttals or doubts name as their counterpart (their `ce_slug`) now end with a "Read this on murtadd.org" card. It is rounded and lists those entries as pill links (type badge, title, `target="_blank" rel="noopener"`), placed after the article text and before the share and vote row. `inc/ce-murtadd-counterparts.php` renders it with escaped output; styles are in `assets/css/templates.css`. 36 articles get the card, 67 links in all.
- The data file is `inc/data/murtadd-counterparts.json` (read with `json_decode()`, data only), generated by `bin/build-murtadd-counterparts.py` from murtadd's `inc/data/seed/rebuttals.json` and `doubts.json`. URLs follow murtadd's rewrites: `/rebuttals/<slug>/` and `/doubts/<slug>/`. The script drops and reports any `ce_slug` with no article here; none are missing today.
- The card has a switch in CE Theme Options → Links & Tooltips → "Link to murtadd.org counterparts" (`ce_murtadd_counterparts_enabled`, on by default).
- Topic-level links between the two sites are left out because murtadd's topics and CE's `ce_topic` terms do not correspond one to one.

### Content review fixes (High findings H1–H10)

- H6 and H7 fix the author credits on the journey pages. A find-and-replace had credited C.S. Lewis's books to Thomas Nagel, Alvin Plantinga's to David Chalmers and Sam Harris's to Christopher Hitchens. The Key Thinkers lists and the prose now name the right author: Lewis for *Mere Christianity*, *The Problem of Pain*, *Miracles*, *Surprised by Joy* and *The Abolition of Man*; Plantinga for the Free Will Defence, the Evolutionary Argument Against Naturalism, *Warranted Christian Belief*, *The Nature of Necessity*, *God, Freedom and Evil* and *Where the Conflict Really Lies*; Harris for *The End of Faith*, *Waking Up* and *The Moral Landscape*. Victor Reppert's book is *C.S. Lewis's Dangerous Idea*. The new-atheist page's *Moral Landscape* section and its consciousness note now name Harris (the note drops an unverified quotation), and stray "Plantinga" substitutions for "philosopher" are undone.
- H1 regrades Sunan al-Tirmidhī 2460. It was graded "ḥasan" before; it now gives al-Albānī's grading (very weak, though its line on remembering death is sound) and al-Tirmidhī's own *gharīb*. The Arabic matches the Bashshār edition (`إِنَّمَا الْقَبْرُ…`), and the prose in `near-death-experiences` and `what-does-islam-say-happens-after-death` no longer builds on it as proof.
- H2 moves Musnad Aḥmad 11149 to 11133. The "one of three things" report is no. 11133 in the Risāla edition (chain *jayyid*), also *al-Adab al-Mufrad* 710; the Arabic follows that entry.
- H3 moves Musnad Aḥmad 17999 to 18001. The long Wābiṣa wording is no. 18001; the Arabic and translation now follow it (`اسْتَفْتِ نَفْسَكَ…`), with the Risāla editors' grading (very weak chain) and al-Nawawī's *ḥasan* (Forty, no. 27).
- H4 removes the "hidden treasure" saying from the hadith boxes, where it appeared as a ḥadīth qudsī. `why-create-knowing-suffering` and the spiritual-seeker journey present it as a Sufi saying with no chain, and cite 51:56.
- H5 completes the Quran blocks. 112:1–4, 53:19–23, 96:1–5 and 11:106–108 now show every verse of the range, verbatim from api.quran.com (`text_uthmani`, the encoding the article data already uses), with the basmala removed.
- H8 corrects the FAQ privacy answer. It now says what `inc/ce-analytics.php` records: quiz answers, persona, journey screens, page and article views, scroll depth and search terms, each with an IP hash, a session ID, the page address and the device type.
- H9 corrects the cosmological constant. "Measured/calibrated to one part in 10^120" now reads that the constant is about 120 orders of magnitude smaller than naive theoretical estimates, a value that appears finely tuned, on every journey.
- H10 removes the Malay journeys. The 13 HTML files in `journeys/ms-MY/` were English (11 byte-identical, 2 stale), so `ce_get_journey_file()` and `ce_get_quiz_file()` now serve the English pages. `ms-MY/README.txt` stays as the guide for real translations.
- `manifest.json` checksums updated for the edited batches. `Version` is 2.6.43 in `style.css`, `readme.txt` and `doc/readme.md`.

---

## [2.6.42] — October 2026

### Quran face served as woff2

- `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2` (105 KiB) replaces the original TTF (291 KiB, removed) in `main.css`, the front-page critical `@font-face` in `functions.php`, the front-page preload in `header.php` (`type="font/woff2"`) and the two journey pages. The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Recorded in `doc/ssot.md`.

### Review fixes

- **Disabled topics now hold for questions.** A `ce_question` keeps its topic as a term name in `_ce_question_topic`, not as a `ce_topic` term, so "Disable crosslinks for categories" never matched an answer page. `ce_ctx_in_disabled_topic()` resolves that name to the topic slug, so both the unified filter and the sister-link pass stand down there.
- **One sister link a list item, however many paragraphs it holds.** A `<p>` inside an `<li>` now shares the item's paragraph id in `ce_ctx_apply_sister_links()`, so a list item with two paragraphs can no longer take two links.
- **Glossary tooltips work on answered questions.** `glossary-tooltip.css` and `.js` load on every type the unified filter processes (`ce_ctx_post_types()`), where they loaded only on articles and posts while `ce_question` pages already received tooltip anchors.
- **The hero ayah number follows Theme Options.** `front-page.php` printed a fixed ١٣; it now prints `ce_hero_verse_number()`, the General tab's Verse Number as bare Arabic-Indic digits (brackets, U+06DD and spaces saved in the old style are dropped, Western digits mapped). The field's help text no longer mentions brackets.
- **Pages get contextual links.** `page` joins `ce_article`, `post` and `ce_question` in `ce_ctx_post_types()`, so the own-site crosslinks, glossary tooltips and sister-site links all reach pages. The front page stays unlinked: the unified filter and the tooltip assets now check `is_front_page()` as the sister pass already did.
- `readme.txt` `Version` is 2.6.42, matching `style.css`.

### Bug fixes

- **Verse translations and quotations stay unlinked.** The unified filter ended a citation block at its first `</div>`, the one closing `quran-arabic`, so the translation and reference inside a `quran-citation` could take a crosslink or tooltip; and an `</a>` inside a `<blockquote>` ended the quotation's protection. A citation block now runs to its own closing tag, links and quotations are tracked apart, and Rule 4 checks the same zones.
- **The hero verse follows Theme Options.** `front-page.php` printed the Arabic, the translation and the reference as fixed text, so the General tab's Arabic Verse, Verse Translation and Verse Reference fields did nothing although the readme says they set the hero. The hero now reads them through `ce_hero_verse()`; an empty field falls back to Ar-Rahman 55:13 as before, the Arabic is fitted to the KFGQPC face, and every value is escaped. The Verse Reference default is now "Surah Ar-Rahman (55:13)", the text the page has always shown, so an unset site looks the same.
- **Own-site phrases with an apostrophe link again.** The unified filter (20) runs after wptexturize (10), which writes "Muhammad's" as "Muhammad&#8217;s"; its crosslink, Rule 4 and tooltip patterns knew only the straight apostrophe, so "Muhammad's character", "i'jaz", "Ka'b ibn al-Ashraf", "women's rights in islam" and any own-site extra phrase with an apostrophe never linked. They now use `ce_ctx_phrase_alt()`, the apostrophe-tolerant fragment the sister pass already used.
- **No fatal error without mbstring.** The unified filter called `mb_strtolower()`, which WordPress does not polyfill, so a host without mbstring died on every article. It now uses `ce_ctx_lower()`.
- **Accented capitals find their sister link without mbstring.** "IBN ISḤĀQ" matched but missed its key, since `ce_ctx_lower()` lowers only ASCII there; `ce_ctx_find_sister_url()` then compares phrase by phrase.
- **Invalid UTF-8 never empties a paragraph.** A paragraph with one invalid byte made the sister pass's `preg_replace_callback()` return null and the paragraph vanished; matching now leaves such text as it was (`ce_ctx_replace_matches()`). `ce_quran_fit_text()` keeps its text the same way, and the extra-phrases field is split without `/u`, so an invalid byte cannot drop every line.
- **An oversized phrase list never blanks the page.** With enough extra phrases the sister pattern grew past PCRE's limit, failed to compile, and every paragraph rendered empty. `ce_ctx_sister_patterns()` now tests the pattern and splits it until each part compiles; matches from the parts are merged leftmost-longest, as one pattern would.
- **Rule 4 never writes a link into an attribute.** The minimum-crosslinks pass searches the whole content and could place a link inside an `alt` or `data-` value; it now skips a match that sits inside a tag.
- **A sister match passed over no longer hides a phrase that overlaps it.** When the sister pass passed a match over (its page already linked, this page, the limit or the paragraph used), the scan jumped past the whole match, so "Paul of Tarsus" in "Peter and Paul of Tarsus" never linked once "Peter and Paul" had been. `ce_ctx_replace_matches()` now resumes one character after a match it passes over (the callback returns null), and a phrase wholly inside it ("Barnabas" in "Gospel of Barnabas") still stays unlinked. Output on the 142 articles is unchanged.
- **Rule 4 never links inside a quotation or a citation block.** The first pass already skipped `<blockquote>` and the `quran-citation`, `hadith-citation`, `quran-arabic` and `hadith-arabic` blocks; the minimum-crosslinks pass did not, so an article short of three links could get one inside a quoted verse. It now skips the same zones.
- **A ">" inside an attribute value no longer opens a text run.** Both passes split the markup at the first ">", so `title="a > The Ebionites"` left `The Ebionites"` to be read as text and linked inside the attribute. Tags are now split quote-aware (`ce_ctx_split_tags()`, comments kept whole), and Rule 4's inside-a-tag check uses the same rule.
- **Single-quoted `class` and `lang` attributes** now mark a no-link zone in both passes, as double-quoted ones did (`class='quran-citation'`).
- **Several sister patterns merge as one pattern would.** When the phrase list is split into several patterns, each was searched once and the results merged, so a phrase behind another pattern's overlapping match was lost. Every pattern is now searched again from the end of each match (`ce_ctx_replace_matches()`).
- **A `www.` sister address in Extra phrases is accepted.** The host was compared with "www." against the map's bare hosts, so the line was dropped silently; both sides now drop a leading "www.".
- **Percent-encoded addresses survive the save.** `sanitize_textarea_field()` removes every `%XX`, so `/glossary/%D8%A7/` was saved as `/glossary//`; the Extra phrases field is now sanitised with the octets held aside (`ce_ctx_sanitize_extra_lines()`).
- **Phrases with a space match a non-breaking space.** An editor's `&nbsp;`, `&#160;` or U+00A0 between two words ("Islamic&nbsp;Dilemma", "cosmological&#160;argument") never matched a phrase written with a plain space, in either pass. A space in `ce_ctx_phrase_alt()` now matches any run of these, and `ce_ctx_lower()` reads the run as one space. The sister list now compiles as two patterns, which the rescan above merges exactly as one.
- **One invalid byte no longer leaves every verse unfitted.** The verse pattern used `/u`, which fails on the whole post at a single invalid byte; since the KFGQPC face is keyed to `data-ce-quran`, every verse then fell back to the Naskh face. The pattern is now byte-wise.
- **The KFGQPC face only on fitted verses.** `.quran-arabic` uses CE Hadith; `.quran-arabic[data-ce-quran="kfgqpc"]` uses `--font-quran` (also in `print.css`). Text the converter never reached (an element with inner tags, or a post with invalid UTF-8) used to show a round sukun and a stray ornament in the KFGQPC face; it now shows in the Naskh face.

---

## [2.6.41] — October 2026

### Quranic verse text fitted to the KFGQPC encoding

The verses in the article data follow the Tanzil Uthmani encoding; the KFGQPC face follows the King Fahd Complex's own. In the face, U+0652 is the rounded zero (so every Tanzil sukun drew as a circle), the Madani sukun is U+06E1, and U+06DF is a spacing ornament (so the rounded zero over a silent alif drew as a dot beside it). The face also draws the Arabic-Indic digits of an ayah number as the ayah-end medallion by itself, so the ornate brackets round each number drew a second ornament.

**Added**
- `inc/ce-quran-text.php`: `ce_quran_fit_content()` on `the_content` at priority 8 fits each `.quran-arabic` element, and nothing else, as it renders: sukun U+0652 to U+06E1, rounded zero U+06DF to U+0652, and the ﴿﴾ (or U+06DD) round an ayah number removed so the face draws one medallion. A verse that already carries U+06E1 is in the Complex's encoding and keeps its marks. A fitted element gets `data-ce-quran="kfgqpc"` and is never fitted twice. The stored text stays standard; hadith and all other Arabic are untouched. All 290 verses in the article data were checked.

**Changed**
- The front-page verse number is the bare digits ١٣ in the KFGQPC face (one medallion), no longer ﴿١٣﴾ in CE Hadith.
- The two verses in `journeys/muslim-doubts-journey.html`, static HTML that never passes through PHP, carry U+06E1 for sukun.

---

## [2.6.40] — October 2026

### Quranic verses set in KFGQPC HAFS Uthmanic Script

**Changed**
- Quranic verses, and only Quranic verses, use the original KFGQPC HAFS Uthmanic Script TTF from the King Fahd Glorious Quran Printing Complex (`assets/fonts/kfgqpc-hafs-uthmanic-script.ttf`), through a new `--font-quran` token on `:root`: `.quran-arabic`, `.hero-verse-text`, their print rules, and `.arabic-verse` / `.arabic-large` in the two journey pages that show a verse. Hadith, glossary terms and the verse-number ornament keep CE Hadith.
- The face is no longer subset: the full font (1,572 glyphs, with the ayah-end sign and the small high marks) replaces the 608-glyph `uthmani-quran.woff2`, and the `unicode-range` limit is gone. The licence permits use and distribution free of cost and forbids modification, so the TTF ships as issued and is never converted or subset; its licence text is in `assets/fonts/licenses/`.
- The front-page preload and critical `@font-face` now name the TTF. The hero verse line height goes from 1.85 to 2.

**Removed**
- `assets/fonts/uthmani-quran.woff2`.

---

## [2.6.39] — October 2026

### Contextual links across the network

The first mention of a phrase in an article's running text now links to the inner page that treats it, on this site or on one of the six sister sites. No sections or link lists: the links sit in the text.

**Added**
- `inc/data/network-links.json`: one phrase map for all seven sites, byte-identical in every theme. Every phrase belongs to exactly one page across the network.
- `inc/ce-contextual-links.php`: the sister-site pass (`the_content`, priority 21). One link a paragraph or list item, never in a paragraph that already holds a crosslink or tooltip, never in headings, quotations, citations, Quran or hadith blocks, figures, tables or Arabic, Hebrew, Greek or Syriac text. Three a page by default.
- Theme Options → Links & Tooltips → Sister-Site Links: on/off, cap per article (0 to 10), extra phrases (`phrase | /articles/slug/` or `phrase | https://sister/path/`), and pages without crosslinks.

**Changed**
- `ce_get_crosslink_phrases()` adds this site's entries from the shared map to the curated list. 27 curated phrases the map gives to a sister site now link there (for example "Islamic Dilemma" to injil.help, "age of Aisha" and "apostasy" to murtadd.org, "jihad" and "abrogation" to bestofislam.org).
- Crosslinks and sister links now also run on answered questions (`ce_question`); the per-post meta box appears there too.
- Theme Options styles move from an inline `<style>` block to `assets/css/ce-theme-options-admin.css`, loaded only on that screen.

---

## [2.6.38] — October 2026

### Content release: batch 009 and a strengthening pass

**New articles (batch 009, 142 in total)**

| Order | Slug | Claim | Topic / subcategory |
|---|---|---|---|
| 138 | `prophet-marriages-zaynab-safiyyah-mariyah` | C11 | Rights & Freedom / The Harder Accusations |
| 139 | `quran-contradictions-method` | C09 | The Quran & Its Sources / Difficult Passages & Doctrines |
| 140 | `dhul-qarnayn-sun-muddy-spring` | C07 (second half) | The Quran & Its Sources / Difficult Passages & Doctrines |
| 141 | `selective-hadith-embarrassing-reports` | C21 | The Quran & Its Sources / History & Hadith |
| 142 | `crucifixion-quran-4-157` | C18 | History, Context & Comparison / The Specific Charges |

**Strengthening pass (new sections in existing articles)**
- `quran-historical-reliability`: why ʿUthmān burned the other copies (Ṣaḥīḥ al-Bukhārī 4987; Ibn Masʿūd's objection, Jāmiʿ al-Tirmidhī 3104).
- `meccan-medinan-abrogation`: can an eternal word be cancelled? (2:106, 16:101).
- `quran-cosmology-flat-earth-seven-heavens`: the words for "spread out" (88:20, 20:53).
- `islamic-dilemma-quran-and-bible`: whether 15:9 promises to preserve the earlier scriptures (15:6, 15:9, 5:44).
- `was-muhammad-who-he-claimed-to-be`: the biblical tests for a false prophet (Deuteronomy 13:1-3, 1 John 2:22).
- `quran-bible-stories`: stories from outside the Bible (3:49, 19:23, 18:9).
- Reviewed and left unchanged: `aisha-age-marriage` and `gharaniq-satanic-verses` already address the specific forms; `quran-variant-readings-qiraat` is covered by the new section in the reliability article.

**Verification.** 31 further Quran verses from api.alquran.cloud; Ṣaḥīḥ al-Bukhārī 3320, 3849, 4787, 4987, 5086 and 7420 and Jāmiʿ al-Tirmidhī 3104 from the fawazahmed0 hadith API (Arabic and English); Deuteronomy 13:1-3 and 1 John 2:22 from bible-api.com (KJV); Ibn Kathīr and al-Jalālayn on 18:86 checked against published editions online.

**Site integration.** 15 reviewed Pexels images; Rank Math fields in `seo.json`; five crosslink phrases; archive subcategories; long paragraphs split. Rank Math 1.0.279 with Content AI off: new articles 92 to 94, strengthened articles 92 to 95.

---

## [2.6.37] — October 2026

### Content release: batch 008 (six articles, 137 in total)

**Source.** Chosen from the analysis of the Answering Islam corpus (23 claims register) by fit with this site: charges an honest inquirer is likely to meet, not already covered by the existing 131 articles. The articles are original responses; no text from the corpus is reproduced.

| Order | Slug | Claim | Topic / subcategory |
|---|---|---|---|
| 132 | `haman-pharaoh-esther-anachronism` | C07 | The Quran & Its Sources / Difficult Passages & Doctrines |
| 133 | `is-allah-a-moon-god` | C16 | History, Context & Comparison / The Specific Charges |
| 134 | `was-muhammad-possessed-first-revelation` | C14 | The Quran & Its Sources / Authorship & Prophethood |
| 135 | `did-muhammad-order-critics-killed` | C12 | Rights & Freedom / The Harder Accusations |
| 136 | `jesus-word-of-god-spirit-quran` | C22 | History, Context & Comparison / The Specific Charges |
| 137 | `muhammad-in-the-bible-deuteronomy-paraclete` | C15 | The Quran & Its Sources / Authorship & Prophethood |

**Verification.** All 23 Quran verses fetched from api.alquran.cloud (Uthmani text with Sahih International; one typographical slip in the Sahih text of 41:37, "prostate", corrected to "prostrate"). Ṣaḥīḥ al-Bukhārī 3, 4037, 5763 and 6982 fetched from the fawazahmed0 hadith API in Arabic and English; the phrase fīmā balaghanā in 6982 checked in the Arabic. Bible quotations from bible-api.com (King James Version). Scholarly judgements on the Asmāʾ bint Marwān report (Ibn ʿAdī, Ibn al-Jawzī, al-Albānī) and Ibn Ḥajar's comment on al-Zuhrī's addition checked against published secondary sources.

**Candour.** The Haman article declines to rely on the disputed Bucaille inscription; the Bible prophecy article states the Christian reading of Deuteronomy 18:15 and John 14:26 at full strength and concludes that both texts are disputed.

**Site integration.** 18 Pexels images reviewed by eye (three per article, lead image as featured image); Rank Math focus keywords, SEO titles and descriptions in `seo.json`; eight crosslink phrases (moon god, Hubal, Haman, cave of Hira, Kaʿb ibn al-Ashraf, Paraclete, Deuteronomy 18, spirit from Him); archive subcategory map; manifest checksums. Rank Math 1.0.279 scores with Content AI off: 92 to 94.

---

## [2.6.36] — October 2026

### Rank Math integration, content compliance, sync safety

**Fixed (critical)**
- **Content sync could trash articles.** When one batch file failed its checksum, the loader skipped the batch and the orphan pass then moved every article from that batch to the trash (126 of 131 in testing). The orphan pass now runs only when every batch loaded cleanly.

**Rank Math**
- **New `inc/ce-rankmath.php`.** Rank Math is authoritative for title, description, canonical and JSON-LD; the theme fills only empty values through Rank Math's own filters. The theme no longer prints a second JSON-LD block when Rank Math is active, which removes the duplicate WebSite and Organization nodes; theme Article and BreadcrumbList nodes are added to Rank Math's graph only when it has none. Verified: one title, one description, one canonical, one Open Graph set and one JSON-LD block per page.
- **Seeded fields.** New `inc/articles/seo.json` gives every article a focus keyword (with related terms), an SEO title and a description of at most 130 characters including a call to action. They are written to Rank Math's fields only where empty.
- **Accurate content analysis.** `assets/js/ce-rankmath-admin.js` lets Rank Math analyse the article as published (figures, links, images) while the editor text is unchanged, comparing text content so the block editor's re-serialised markup does not break the match. The theme's table of contents is declared to Rank Math.
- **Theme refactor.** `ce_get_meta_description()`, `ce_get_canonical_url()` and `ce_schema_nodes()` return values for reuse; `ce_content_synced` action added at the end of a sync.

**Content (all 131 articles)**
- 64 paragraphs over 120 words split at a sentence break.
- 262 new in-body images from Pexels (two per article), filtered and reviewed by eye: six first picks replaced (an identifiable man praying, a path with a cross, a crowd at prayer on the cult article, a portrait, an ambiguous photograph and a refugee scene). Each article now carries three figures and a featured image.
- Lead-figure captions carry the SEO title where the opening paragraph lacks the keyword (96 articles); lead-image alt text names the article's subject.

**Result.** Rank Math 1.0.279 run on every article in the block editor: 90 to 95 with the Content AI module off (all 131 at 90 or above); 85 to 90 with it on.

---

## [2.6.35] — September 2026

### Automatic lead images

- **New `inc/ce-media-auto.php`.** An hourly WP-Cron task finds published articles with no featured image and no figure, searches Pexels from the two most specific words of the title (then the topic), and takes the first photograph that passes the site's rules, is at least 1,600 pixels wide and has not been used or rejected before. It is imported, credited, set as the featured image and shown after the first paragraph at once. On the title search the photograph's description must mention the subject, which removed off-topic results in testing.
- **Image rules.** Candidates whose description mentions other faiths' symbols, alcohol, pork, weapons, blood, protests, revealing clothing, gambling, tattoos or skulls are rejected. On sensitive articles (leaving Islam, trauma, abuse, violence, sexuality, mental illness, prison, cult accusations and similar) any photograph of people is rejected and searches favour landscapes. In testing the filter caught a Bible photograph and the relevance check replaced a toy-blocks photograph found for a question about hospitals.
- **Captions** are the first sentence of the photograph's own description, without stock-site marketing phrases.
- **Corrections.** Theme Options → Media lists every automatic choice with its thumbnail and caption, with **Replace** (next acceptable photograph) and **Remove** (leave the article without one). Rejected photographs are never chosen again.
- **No clicks after deploys.** The same cron run imports registered images from `media.json`, ten at a time.
- **Settings:** Theme Options → Media → "Find and publish lead images for new articles automatically" (off by default) and "Pexels API key" (password field; stored in the database only). Theme Options gains a password field type.
- Article figures render after shortcode-free content sync, so a batch update never removes an automatic image.

---

## [2.6.34] — September 2026

### Lead images for every article

- **131 of 131 articles** now open with a figure after the first paragraph: 124 photographs from the Pexels API (Pexels License) and 7 images from Wikimedia Commons (licences confirmed through the Commons API), including the Birmingham Quran manuscript, an eighteenth-century Persian astrolabe and Andrea di Bonaiuto's fresco of Ibn Rushd. Each pick was reviewed by eye; four first choices were replaced (a political protest, a path marked with a cross, and two identifiable people on sensitive topics) and fourteen captions corrected to match what the picture shows.
- **Featured images.** Imported images become the article's featured image (cards, social shares, Article schema) unless an editor has already set one. The homepage and archive cards now show photographs in place of the topic icons.
- **Credits** link to the photographer's Pexels profile.
- **Import** runs 20 images per click in Theme Options → Media (about seven clicks for the full set), plus three per admin page load in the background. On the test site the full set with generated sizes took about 118 MB of uploads.

---

## [2.6.33] — September 2026

### Article media, native lightbox, plugin integration

**Added**

- **Figures.** `[ce_figure]` renders an image from the new registry `inc/articles/media.json` with caption and an automatic credit line (author, licence, source). Four images registered from Wikimedia Commons, each checked through the Commons API for licence: the ending of Mark in Codex Sinaiticus (public domain), Medina about 1880 (CC0, cropped to the photograph), the divine name al-Wadūd in calligraphy (CC0), and a Sūrat al-Tawbah page in Qundusi script (public domain). The registry also supports Pexels and Flickr entries.
- **Image import.** Registry images are copied into the Media Library a few at a time on admin page loads, or all at once from the new Theme Options → Media tab, with crops applied and alt text, credit and licence stored on the attachment. Figures then serve responsive local images.
- **Diagrams.** `[ce_diagram]` prints an SVG from `assets/diagrams/` inline, styled from the theme's colour tokens. Three diagrams: the Islamic Dilemma's two options against the Quran's third position; the staged sequence of 4:34 and 4:35; the Pew 2013 figures on violence against civilians.
- **Tables.** Article tables are wrapped in a scrollable, keyboard-focusable region with the caption as its label, styled in `assets/css/ce-media.css`.
- **Lightbox.** `assets/js/ce-lightbox.js`, a dependency-free lightbox for figures and diagrams with grouped navigation, keyboard and swipe control, focus management and an "n of m" counter. Replaces the Lightbox2 plugin (which needs jQuery).
- **Pretty search URLs.** `/?s=term` 301s to `/search/term/` (`inc/ce-search-permalinks.php`), with the base configurable. Replaces the Pretty Search Permalinks plugin, encoding spaces as `%20` rather than `+` and ignoring empty searches. robots.txt follows the configured base.
- **Contact Form 7.** Forms take the theme's design (`assets/css/ce-cf7.css`); the plugin's stylesheet is switched off and its script loads only on pages that contain a form.
- **Batch 007 content.** All eight articles gain visual material: four figures, three diagrams and seven tables, every one drawn from claims already in the article text.

**Changed**

- Crosslinks and glossary tooltips no longer enter figures, diagrams or tables.
- The featured-link strip and the article column can no longer widen a phone page (a table's minimum width had pushed the layout to 541px).

**Decided:** Contact Form 7, CFDB7 and WPS Hide Login remain plugins; see SSOT section 26.

---

## [2.6.32] — September 2026

### Code-standards pass

**Method.** PHP_CodeSniffer 3.13 with WordPress Coding Standards 3 and PHPCompatibilityWP, testing PHP 8.0 to 8.4 (production runs PHP 8.4). Then a runtime pass on WordPress 7.1.2 with `WP_DEBUG_LOG` on across every front-end page type, all CE Theme Options tabs, the analytics dashboard, admin list and editor screens, and the AJAX endpoints.

**Results.** PHP 8.0 to 8.4 compatibility: no issues before or after. WordPress security, database and deprecation sniffs: 115 findings before, 0 errors after (2 warnings for read-only query-string flags on the Ask a Question page). No PHP notices, warnings or deprecations in the runtime log.

**Fixed**

- **Escaping at output** across templates and admin screens: article and question titles in related lists and sidebars, card excerpts, pagination, the search result count, analytics dashboard links, styles and percentages, widget form fields, the footer year and site name (`date()` replaced by the timezone-aware `wp_date()`). Share buttons and social meta now escape at the point of output instead of echoing variables escaped earlier.
- **Input handling.** The Ask a Question nonce, referrer URLs and the 410 request path are unslashed and sanitised. The Ask form's value attributes read `$_POST` on a page that is only ever reached by a GET redirect, so they were always empty; removed. The form's example email address, a real mailbox, is now `name@example.com`.
- **SQL.** Ten queries on the theme's own tables now pass the table name through the `%i` identifier placeholder (WordPress 6.2+). `ce_analytics_count()` loses an unused `$extra_where` parameter that interpolated raw SQL. The live-search query, built entirely from prepared fragments, is annotated.
- **Deprecated and dead code.** A `wp_count_terms()` call using the argument form deprecated in WordPress 5.6, whose result was never used, is removed.
- **Strict comparisons** for the three `in_array()` checks in the article archive.

**Added:** `phpcs.xml.dist` (see SSOT section 24). `Tested up to: 7.1` in `style.css` and `readme.txt`.

---

## [2.6.31] — September 2026

### Search guidelines pass (Google SEO Starter Guide, supported structured data)

**Method.** The local WordPress 7.1.2 install was crawled page type by page type, recording status, title, meta description, canonical, robots directives, heading structure, image alt text, anchor text and every JSON-LD type, before and after the changes. Google's current rules for QAPage, FAQPage and the retired sitelinks search box were checked against Google's own documentation.

**Structured data removed**

- **Front-page FAQPage.** Marked six article titles as questions and article excerpts as answers; none of it is visible as Q&A on the page.
- **Per-article FAQPage** built from `_ce_faq_items` meta, which is never displayed.
- **QAPage on answered reader questions** (`single-ce_question.php`). Google reserves QAPage for pages where users submit answers and names a site-written single answer as an invalid use. Replaced with Article markup.
- **Table-of-contents ItemList and SiteNavigationElement** in `single-ce_article.php` and `single.php` (ItemList is only used for carousels; the ItemList name was also built with `esc_js` inside JSON).
- **Speakable** on articles, the glossary and one journey (Google limits it to news publishers).
- **SearchAction** on WebSite (sitelinks search box retired 21 November 2024). WebSite itself stays.
- **Journey and quiz HTML:** FAQPage and Speakable stripped at serve time.

**Fixed**

- **Duplicate head tags with Rank Math.** The theme printed its own meta description, canonical and Open Graph tags even when Rank Math was active, so live pages carried two of each. It now defers, as it already did for titles, robots.txt and Article schema.
- **Missing and leaked meta descriptions.** FAQ, Glossary, Quiz, Journeys, Q&A and My Progress had none; Ask a Question published "This page uses a custom template. Content is rendered by page-ask-a-question.php."; all eleven topic pages shared "Compelling Evidence article topic". Every page type now has its own description of at most 130 characters with a call to action. Content sync no longer writes the placeholder topic description.
- **Journey canonical pointing at a redirect.** Journeys declared `https://compelling-evidence.com/journeys/{key}/` as canonical, a URL that 301s back to `/journey/{key}/`. Canonical, `og:url` and JSON-LD now use the served URL. Journey titles lead with the path name, meta descriptions are trimmed to the house limit, and only the first of each journey's 8 to 10 `<h1>` elements stays an `<h1>`.
- **Topic pages** all carried the archive heading "The Evidence, Examined"; they now use the topic name and description.
- **Duplicate placeholder pages.** The Rights & Freedom page guard tested one slug and inserted another, so each theme activation added a copy (`rights-freedom-2`, …). Guard fixed; all such pages 301 to `/topic/rights-freedom/` and are excluded from the sitemap.
- **Long titles.** Article titles add the topic only while the whole title stays within 65 characters, and drop the site name beyond 70.
- **Anchor text.** "Read more" card links carry the article title as screen-reader text; icon placeholders are no longer empty links; archive thumbnails get the article title as alt text.
- **robots.txt** no longer disallows `/wp-includes/` (CSS and JS needed for rendering), allows `admin-ajax.php`, and disallows internal search results. The core sitemap excludes the `/journey/` redirect page, the placeholders and My Progress, which is now noindexed.
- **Article schema** gains an image (featured image, else `screenshot.png`) and an author URL.

---

## [2.6.30] — September 2026

### Desktop, tablet and mobile pass

**Method.** A local WordPress 7.1.2 install with Twenty Twenty-Five 1.5, this theme and all 131 articles, driven by headless Chromium across 15 page types at 1440, 1280, 1024, 820, 390 and 360px, checking for horizontal overflow, script errors, tap-target size, text size and menu behaviour. After the fixes: no page overflows at any width, and small tap targets on phones fell from about 30 per page to between 1 and 7.

**Fixed**

- **Journey pages on phones.** The article and its 280px sidebar stayed side by side, and the header breadcrumb pushed the page 219px past the screen edge. `page-journey.php` has always linked `assets/css/journey-base.css`, but the file did not exist (the source of a 404 console error on every journey page). It now does: one column below 960px, sidebar below the article, compact header on phones, and enough top padding that the topic label clears the fixed header (it had been hidden on phones and 4px clear on desktop). Covers all 14 English and 14 ms-MY journeys.
- **Reading progress scrolling out of view.** The whole sidebar was sticky with a capped height and a hidden internal scrollbar, so the mouse wheel over the sidebar scrolled the sidebar itself and carried the progress card away. The table of contents and progress card now form a sticky group (`.sidebar-sticky`) that stays in view for the article; the other widgets follow at the end of the sidebar; a long table of contents scrolls inside its own card. Applied to `single-ce_article.php` and `single.php`. The progress card gains `role="progressbar"` with a live `aria-valuenow`.
- **Top progress bar.** Moved from the very top edge of the window, above the header, to the bottom edge of the header, on all screen sizes. On phones and tablets it is now the only progress indicator; the sidebar card is hidden there because the sidebar sits below the article.
- **Mobile menu showing through.** The closed menu used `translateY(-110%)`, which left its last item ("FAQ") and part of its background over the header and logo. It now sits fully above the viewport, hidden from keyboard and screen readers, on an opaque panel. Escape closes it and returns focus to the toggle; rotating a tablet past 900px closes it.
- **Featured strip chips** were squeezed to "Doe…" and "Why D…" on phones. They keep their width and scroll sideways, with an edge fade.
- **Logo** read "CompellingEvidence": the two words are flex items, so the leading space was dropped. Now spaced with a margin.
- **"Surah Ar-Rahman (55:13)"** on the home page broke at its hyphen on phones; it now stays on one line.
- **Tap targets and text size.** Footer links, breadcrumbs, "Read more" links and the logo reach at least 24px of tap height (WCAG 2.2); labels, verse references and counts that dropped to 9.6 to 11.5px on phones are raised to 12px.

---

## [2.6.29] — September 2026

### A 404 page with a sense of humour

**Changed:** `404.php` rewritten around the site's own subject. The kicker reads "Exhibit 404 · Evidence not found" (in the label font, so it turns typewriter when Special Elite is selected). The headline is one of twelve excuses, each a joke on an argument the site treats seriously: the burden of proof, the cosmological, ontological and fine-tuning arguments, the problem of evil, the God of the gaps, divine hiddenness, Euthyphro, the multiverse, Paley's watch, the hard problem of consciousness and Ockham's razor. Each links to the article that takes the argument seriously.

**Added**

- `inc/ce-404.php`: the excuse list, link resolution through `get_page_by_path()`, and the script enqueue (404 pages only).
- `assets/js/ce-404.js`: "Hear another excuse" swaps the excuse in place with a short fade (instant under reduced motion). Without JavaScript the link reloads with `?excuse=N`.
- "Recent case files": the three newest articles, below the search box.

**Fixed:** the old copy used contractions and an em-dash, and its subtitle sat at 50% opacity (below contrast minimums); the excuse text now sits at 78%.

**Verified** in headless Chromium at 1440px and 390px: layout, the excuse swap and the link update to the matching article.

---

## [2.6.28] — September 2026

### Parent-theme compatibility (Twenty Twenty-Five 1.5)

**Fixed**

- **Parent block templates overriding CE templates.** Twenty Twenty-Five is a block theme, and WordPress gives a block template priority over a PHP template at the same hierarchy level. The parent's `index`, `home`, `single`, `page`, `search`, `archive` and `404` templates could replace CE's `index.php`, `single.php`, `page.php`, `search.php` and `404.php`, and the blog index. New `inc/ce-parent-compat.php` sets aside theme-file block templates on the front end. Site Editor customisations still win; the admin, Site Editor and REST API are untouched.
- **Parent global styles leaking into CE pages.** The parent's `theme.json` styles headings at weight 400 in Manrope and body text in Manrope at the `large` size on a white background. Any element CE's CSS did not style picked these up; the quick-access card titles fixed in 2.6.26 were one case. The child `theme.json` now maps the parent's colour slugs to CE colours and sets body and heading typography to CE's font roles.

**Added**

- CE font families (Playfair Display, Cormorant Garamond, EB Garamond, DM Sans) registered in `theme.json` for the block editor. The parent's Manrope and Fira Code presets are kept so parent patterns still resolve.
- Administrator notice when the parent theme is missing or its major version is newer than the tested version (`CE_PARENT_TESTED_VERSION = '1.5'`).

**Changed**

- Minimum WordPress raised from 6.4 to 6.7 (`style.css`, `readme.txt`), matching Twenty Twenty-Five 1.5.

**Verified:** the template filter keeps Site Editor templates and removes theme-file templates on the front end only; template parts pass through untouched; the notice stays silent on 1.5 and appears for a missing parent or a 2.x parent. `theme.json` validates as JSON and every font file it references exists in CE or in the parent.

---

## [2.6.27] — September 2026

### Table of contents links fixed

**Cause.** The TOC script (inline in `single-ce_article.php` and `single.php`) computed the header offset with `parseInt(getComputedStyle(documentElement).getPropertyValue('--total-offset'))`. Custom properties are returned unresolved, as the string `calc(var(--nav-h) + var(--strip-h))`, so `parseInt` returned `NaN`, the `|| '116'` fallback never applied (the string is not empty), and `window.scrollTo({ top: NaN })` scrolled to the top of the page. The same `NaN` disabled the scroll spy, so no TOC entry was ever highlighted. The script also used `offsetTop`, which is measured from the nearest positioned ancestor, not the document.

**Fixed**

- New `assets/js/ce-toc.js`, enqueued on single articles and posts, replaces both inline copies (51 lines each). It scrolls with `scrollIntoView()`, moves focus to the section heading, and records the section in the address bar so Back and Forward work.
- `main.css`: `#article-body h2 { scroll-margin-top: calc(var(--total-offset, 116px) + 20px); }` keeps headings clear of the fixed nav and featured strip. The script reads this value back as resolved pixels for the scroll spy.
- The scroll spy now highlights the current section and sets `aria-current="location"` on its link.
- Deep links such as `/articles/…#section-3`, which the structured data advertises, now land on the section. Previously the IDs were added after the browser had already given up on the hash.
- `html { scroll-behavior: smooth; }` now applies only under `prefers-reduced-motion: no-preference`; the TOC jumps instantly for readers who ask for reduced motion.

**Verified** in headless Chromium, with and without reduced motion: first, middle and last TOC entries each land with the heading 136px from the top (116px header plus 20px), the correct entry is highlighted, and a `#section-4` deep link lands the same way.

---

## [2.6.26] — September 2026

### Homepage design fixes (quick-access cards and article grid)

**Fixed**

- **Quick-access card titles.** `front-page.php` marks the titles up as `<h2>`, but `main.css` styled only `.qa-card h3`, so the titles fell back to a generic large sans-serif and wrapped onto two lines ("Top / Questions", "Ask a / Question"). The rule now covers `h2` and `h3`: heading font, 1.35rem, weight 700.
- **Quick-access contrast.** Description text raised from 45% to 72% opacity (about 4.0:1 to 8.2:1 on the card), link text from 50% to 85% teal, icons from 60% purple (barely visible) to 80% teal.
- **Quick-access icons.** Reader Q&A and Ask a Question used near-identical single speech bubbles. Reader Q&A now shows two bubbles; Ask a Question shows a bubble with a plus.
- **Quick-access spacing.** Top padding raised from 0.85rem to 2rem so the cards clear the hero's lower edge.
- **Section header alignment.** The intro paragraph beside "What are you searching for?" was vertically centred against the heading block; it now aligns to the heading's baseline.

**Changed**

- **Article card placeholders.** Cards without a featured image showed an emoji chosen by position (the ontological-argument card showed a seedling), rendered differently on every operating system, at 3.5rem inside a 4:3 panel that took over half the card. New `inc/ce-icons.php` supplies a line icon per topic (11 topics plus the static fallback tags), drawn in teal on a 16:9 panel with a faint dot grid. Used by `front-page.php` (live and fallback cards) and `index.php`.
- **Card image ratio.** `.card-img` moves from 4:3 to 16:9 so cards with and without featured images line up.

---

## [2.6.25] — September 2026

### Theme identity

**Changed** (`style.css` header, `readme.txt`, `doc/readme.md`, `doc/ssot.md` §1)

- Theme Name: Compelling Evidence → **CE Theme**.
- Theme URI: https://compelling-evidence.com → **https://github.com/menj/compelling-evidence**.
- Author: compelling-evidence → **MENJ**; Author URI → **https://menj.blog**.
- Unchanged: the folder name and package root (`compelling-evidence`), the text domain, and the site URL in the documentation.

---

## [2.6.24] — September 2026

### Sabon Next LT as a heading and reading option

**Added**

- `assets/fonts/sabon-next-lt-400.woff2`, `-400-italic`, `-700`, `-700-italic`: Sabon Next LT, converted from the owner's licensed TTFs to WOFF2 with glyph data unchanged (100 to 107KB each).
- Registry entry `sabon` in `inc/ce-fonts.php`, offered for the Heading Font and Reading Body Font roles. Stack: Sabon Next LT, EB Garamond, Georgia.
- Transliteration fill: Sabon has no ḥ ḍ ṭ ẓ ʿ ʾ or Ḥ Ḍ Ṭ Ẓ, and a scan of all 131 articles found these are the only characters it lacks. Four extra `@font-face` rules serve them from EB Garamond via `unicode-range`, scaled with `size-adjust` (109.8% for lowercase and ʿ ʾ, 104.8% for capitals). Measured against Sabon's own h, d, H and D, the scaled glyphs match within about 3% in height and 4% in width.

---

## [2.6.23] — September 2026

### Typography release: EB Garamond, Special Elite, and font roles that work

**Added**

- `assets/fonts/eb-garamond-var.woff2` and `eb-garamond-var-italic.woff2`: EB Garamond, variable weight 400 to 800, converted from the supplied TTFs and subset to Latin, Latin Extended-A and the transliteration characters the site uses (69KB and 74KB).
- `assets/fonts/special-elite-400.woff2`: Special Elite, subset to Basic Latin and Latin-1 (49KB).
- `assets/fonts/licenses/`: the SIL OFL 1.1 text for EB Garamond and the Apache 2.0 text for Special Elite, as both licences require.
- `inc/ce-fonts.php`: font registry, role variables, typewriter body class and preload tags.
- Theme Options → Typography → **Label & Eyebrow Font** (`ce_accent_font`): DM Sans (default) or Special Elite, applied to uppercase section labels, topic tags and page eyebrows.

**Fixed**

- The **Heading Font** and **Reading Body Font** settings were registered and saved but read nowhere, so changing them had no effect. They now drive `--font-heading` and `--font-reading`, and both offer EB Garamond.
- The **Preload critical fonts** setting was ignored: `header.php` always preloaded Playfair Display 900 and DM Sans 400. Preloads now follow the setting and the chosen heading family.

**Changed**

- 132 hard-coded `font-family` declarations across `main.css`, `templates.css`, `ce-engagement.css` and `glossary-tooltip.css` now use `var(--font-heading)`, `var(--font-reading)` or `var(--font-ui)`. With default settings the rendered fonts are unchanged.

**Not included:** Sabon Next LT, pending confirmation of a web licence (added in 2.6.24).

---

## [2.6.22] — September 2026

### Content release: eight articles answering Christian and ex-Muslim critique

Source material: twelve transcripts supplied for review, covering public debates, PragerU videos, a GotQuestions explainer, ex-Muslim interviews and a Lighthouse mentoring interview. Each recurring claim was checked against the existing 123 articles. The eight claims with no coverage became new articles.

**Added: `inc/articles/batch-007.json` (8 articles, total 131)**

| Order | Slug | Topic | Subcategory |
|---|---|---|---|
| 121 | `islamic-dilemma-quran-and-bible` | The Quran & Its Sources | The Text & Its Transmission |
| 122 | `sword-verse-jizya-9-5-9-29` | The Quran & Its Sources | Difficult Passages & Doctrines |
| 123 | `is-islam-a-religion-of-peace-terrorism-data` | History, Context & Comparison | The Specific Charges |
| 124 | `does-the-quran-teach-hatred-of-jews` | History, Context & Comparison | The Specific Charges |
| 125 | `quran-4-34-wife-beating` | Rights & Freedom | Gender, Body & Sexuality |
| 126 | `is-allah-a-slave-master-or-a-god-of-love` | Divine Justice & Fairness | (flat topic) |
| 127 | `does-islam-teach-salvation-by-works` | Divine Justice & Fairness | (flat topic) |
| 128 | `is-islam-compatible-with-western-democracy` | Rights & Freedom | The Harder Accusations |

**Verification.** Every Quran block (32 verses) takes its Uthmani Arabic verbatim from a verified source, and every hadith block (10 reports) is matched against the source Arabic by the build script, which refuses to run on a mismatch. Statistics come from the 2026 Global Terrorism Index release, the 2011 NCTC report, the 2013 and 2017 Pew Research Center surveys and Britannica on jizyah. Bible references were checked against the World English Bible. All eight articles passed an automated audit for em-dashes, contractions, contrastive negation, banned vocabulary and anaphora.

**Changed**

- `manifest.json`: version 2.6.22, total_articles 123 → 131, batch-007 entry with checksum. All seven batch checksums verified with the loader's method.
- `archive-ce_article.php`: the six subcategorised slugs added to the subcategory map. Divine Justice & Fairness stays flat at seven articles.
- `inc/ce-crosslinks.php`: 18 new cross-link phrases. The existing `sword verse` phrase now points to the new dedicated article in place of `mercy-harsh-passages`.
- `inc/ce-glossary.php`: nine terms added (Awliyāʾ, Dhimmi, Injil, Jizyah, Muhaymin, Nushuz, Tahrif, Tawrat, Wadud); 93 terms in total, confirmed at runtime.
- `inc/class-ce-article-loader.php`: stale comments corrected (7 batches, 131 articles; the completeness thresholds are floors). No logic changed.
- `style.css`, `readme.txt`, `doc/readme.md`, `doc/ssot.md`: version and article counts updated. The category table in `doc/readme.md` now reflects the actual per-topic counts.

**Editorial conventions for batch-007.** Citation reference lines omit the leading dash used in earlier batches. Bible references stay inline, following the site convention. No existing article was edited.

---

## [2.6.21] — September 2026

### Stability release: fatal-proof table creation, per-request query removal, 410 for retired spam URLs

Diagnosed from the September 2026 server logs (PHP error log, Apache access and SSL logs, FTP log). No article content changed.

**Background.** The error log showed that `wp-admin/includes/schema.php` is missing from the WordPress core install, so every `require_once` of `wp-admin/includes/upgrade.php` ends in a fatal error. The theme required that file in two places, and one of them could run on front-end `init`. The log also showed database index corruption and read-only tables on 1 and 2 September, during which the theme attempted term inserts on every request. Crawlers requested spam URLs left by a past injection (`/shop/manufacturer-site`, `/product/category/…`, `/product-similar-image/`) roughly 20,000 times, each rendering the full 404 template.

**Fixed**

- **Table creation no longer depends on core admin files.** New `inc/ce-db.php` provides `ce_table_exists()` and `ce_create_table()`, which run the existing `CREATE TABLE IF NOT EXISTS` statements directly. `ce_analytics_create_table()` and `ce_engagement_create_table()` use it and no longer call `dbDelta()`.
- **Version flags written only on success.** `ce_analytics_table_version` and `ce_engagement_db_version` are recorded only after the table is confirmed, so a failed create is retried on the next admin load.
- **Engagement table check moved off the front end.** `ce_engagement_maybe_create_table()` now hooks `admin_init` instead of `init`.
- **Question-status seeding runs once.** The five `ce_qstatus` term lookups and inserts moved out of `ce_register_question_status()` (which ran on every request) into new `ce_seed_question_statuses()` on `admin_init` and `after_switch_theme`, gated by the new `ce_qstatus_seeded` option.

**Added**

- **410 Gone for retired URLs.** New `inc/ce-gone.php` answers requests whose path begins with a listed prefix with 410, `X-Robots-Tag: noindex, nofollow`, and a one-line body at `init` priority 0, before the main query, the 404 template and plugin 404 logging. Settings: Theme Options → Performance → Retired URLs (`ce_gone_enabled`, `ce_gone_paths`).

**Files changed:** `functions.php`, `inc/ce-analytics.php`, `inc/ce-engagement.php`, `inc/ce-question-cpt.php`, `inc/ce-theme-options.php`, `style.css`, `readme.txt`, `doc/*`. **Files added:** `inc/ce-db.php`, `inc/ce-gone.php`. `inc/ce-secondary-pages.php` (whitelisted in WP Perf Shield) is unchanged.

**Validation:** PHP syntax checked on every PHP file. Retired-URL matcher tested against the three spam patterns (410), the home page, an article URL and `/shop/.env` (all pass through), and a bare `/` entry (ignored).

## [2.6.20] — May 2026

### Subcategory expansion to History, Problem of Evil, and Islamic Practice (theme-level, no article changes)

A presentation-only release that completes the subcategorisation of the topic landing page. Three additional topics now render with subcategory groupings: *History, Context & Comparison* (10 articles, 3 groups), *The Problem of Evil* (9 articles, 3 groups), and *Islamic Practice & Ritual* (8 articles, 2 groups). Two topics with only 5 articles each — *Divine Justice & Fairness* and *Ethics Without God?* — intentionally remain as flat lists, since at that size the visual overhead of subcategory headers does more harm than good. Each of these flat topics is small enough that a reader can scan all 5 article titles in seconds.

After this release, 9 of the 11 topics are sub-categorised. 112 of the 123 total articles are assigned to a subcategory group. The 11 articles in the two intentionally-flat topics render as before, with no subcategory headers.

**New subcategory groups added (with one-line orientation text):**

- **History, Context & Comparison**
    - Religion in History — "What religion has done in the world, and what that proves." (3 articles: religion-cause-harm, religion-is-political-control, religion-of-your-birth)
    - Islam's Intellectual Tradition — "The reason, reform, and self-criticism Islam already produced." (4 articles: islam-and-science, islam-and-enlightenment, the-freethinkers-islam-produced, the-islam-i-was-defending)
    - The Specific Charges — "Concrete accusations against Muhammad, Muslims, and the way Islam spreads." (3 articles: muhammad-and-warfare, honour-killings-culture-not-islam, islam-prison-conversion)
- **The Problem of Evil**
    - The Problem in Theory — "The classical objection: how a good God permits suffering." (4 articles: problem-of-evil, natural-evil, problem-of-evil-response, why-create-knowing-suffering)
    - Hell, Punishment & Mercy — "Eternal punishment, universal salvation, and the limits of divine mercy." (3 articles: why-hellfire, universal-salvation, finite-sins-infinite-punishment)
    - Living With Suffering — "Unanswered prayer and the personal experience of pain." (2 articles: unanswered-prayer, suffering-and-god)
- **Islamic Practice & Ritual**
    - Worship & Ritual — "Prayer, fasting, the Kaaba, and the rules that look strange from outside." (5 articles: why-arabic-prayer, does-god-need-our-prayers, kaaba-idol-worship, ramadan-fasting-purpose, islam-too-many-rules)
    - The Unseen World — "Angels, jinn, the evil eye, and the realities Islam affirms beyond the senses." (3 articles: angels-and-the-unseen, islam-jinn-mental-illness, evil-eye-islamic-view)

**Validation:**
- All 27 article slugs referenced in the new subcategory groups match articles in the JSON corpus.
- No article is referenced more than once within its topic's subcategory map.
- Every article in the three newly sub-categorised topics is assigned to exactly one subcategory.
- The two intentionally-flat topics (Divine Justice & Fairness, Ethics Without God?) continue to render flat, with no subcategory headers — preserving the editorial decision that subcategorisation is unnecessary at 5 articles or fewer.
- PHP syntax validated. Whitelist hashes verified — no flagged file was modified.

**Files changed:** `archive-ce_article.php` only (added three topic blocks to `$subcategory_descs` and three matching topic blocks to `$subcategories`). No other files affected.

**Behavioural notes:** The catch-all "Further Reading" block in the rendering logic continues to capture any article whose slug is not assigned to a subcategory group, so even if a future article is added to a sub-categorised topic but its subcategory placement is forgotten, it still renders rather than being silently dropped.

## [2.6.19] — May 2026

### Subcategory presentation polish (theme-level, no article changes)

A presentation-only release that makes the existing subcategory structure on the topic landing pages render with consistent editorial polish across all six sub-categorised topics. No article content was modified in this release; the change is to `archive-ce_article.php` and `assets/css/templates.css` only.

**Background.** The theme already defined a `$subcategories` array mapping each of six topics (Does God Exist?, The Quran & Its Sources, Science & Evidence, Rights & Freedom, The Inner Journey, Revelation & Meaning) to two-to-four named subcategory groups. The rendering logic was already in place. The Quran & Its Sources is grouped into four subcategories: The Text & Its Transmission (6 articles), Authorship & Prophethood (4 articles), Difficult Passages & Doctrines (6 articles), and History & Hadith (6 articles). Sites running an earlier theme version that pre-dated the Quran subcategory addition will, on installing this release, see the four subcategory headers render automatically on the /articles/ archive page just like the Does God Exist? and Inner Journey subcategories already do.

**The change.** Added a `$subcategory_descs` array providing one-line orientation text under each subcategory header, parallel to the topic-level `$topic_descs` array that already populated the topic headers. The subcategory descriptions are short, italic, and use the same Cormorant Garamond serif as the topic descriptions but at slightly reduced visual weight to maintain hierarchy (topic > subcategory > article).

Subcategory descriptions added:

- **Does God Exist?**
    - The Core Arguments — "Why the universe, reason, and reality point toward a Creator."
    - Common Objections — "Answering the standard sceptical and atheist replies."
- **The Quran & Its Sources**
    - The Text & Its Transmission — "How the Quran reached us, and what its literary form claims."
    - Authorship & Prophethood — "Who the Prophet was, and where the Quran came from."
    - Difficult Passages & Doctrines — "The verses that look harshest, and what they actually say."
    - History & Hadith — "Apostasy, early violence, and how the prophetic record was preserved."
- **Science & Evidence**
    - What Science Can and Can't Do — "The reach and the limits of empirical method."
    - Cosmology & Origins — "The Big Bang, fine-tuning, and the questions evolution does not answer."
    - Mind & Experience — "Consciousness, religious experience, and what the brain explains."
- **Rights & Freedom**
    - Leaving Islam — "What the tradition actually says about apostasy and conscience."
    - Gender, Body & Sexuality — "The hardest questions about women, the body, and same-sex attraction."
    - The Harder Accusations — "Slavery, hellfire, and the charge that Islam is a system of fear."
- **The Inner Journey**
    - Understanding Doubt — "What doubt is, where it comes from, and what it asks of you."
    - The Emotional Cost — "Anger, hidden disbelief, religious trauma, and the weight of leaving."
    - What Happens Next — "The social aftermath, the algorithmic environment, and the path home."
- **Revelation & Meaning**
    - Does God Speak? — "Whether God communicates, and how to evaluate competing claims."
    - Why Islam? — "What draws people to Islam, and what it offers that others do not."
    - Questions From Within — "Doubt, belief, and the things only the believer asks."

**Files changed:**
- `archive-ce_article.php` — added `$subcategory_descs` array and the conditional render block that emits the `<p class="ts-subcat-desc">` element only when a description is defined for the current topic and subcategory.
- `assets/css/templates.css` — added the `.ts-subcat-desc` rule (Cormorant Garamond italic, reduced opacity, subtle bottom margin) to keep the visual hierarchy consistent with the existing topic-description style.

**Behavioural notes:** The new array is optional. Any subcategory whose name is not present in `$subcategory_descs[$topic_name]` renders without a description, preserving graceful degradation. The catch-all "Further Reading" block (which captures any articles not yet assigned to a subcategory) renders without a description as before.

## [2.6.18] — May 2026

### Phase 2.10: The Quran & Its Sources deep edit, Session A (6 of 22 articles)

The Quran & Its Sources is the largest topic in the corpus (22 articles) and presents an unusual editorial challenge: the topic is *about* the Quran, yet many of its articles entered the deep-edit pass with only a single Quran citation and zero hadith citations. This irony shaped the citation strategy. Every article in this session needed at least one major Quranic addition or one major hadith addition (most needed both). The em-dash density was uniformly extreme (10–16 per article in this session, with cumulative reduction of approximately 78 to 14 across the 6 articles).

Session A covers the first six articles by reading order: the literary argument for divine origin, the historical preservation of the text, the question of harsh passages alongside divine mercy, scientific signs in the Quran, the secular hypothesis that Muḥammad authored the text, and the apostasy hadith. Sessions B, C, and D will cover the remaining 16 articles across 6+5+5 splits.

- *The Quran as Literary Argument* (quran-literary-argument): 1,223 → 1,461 words (8 min). Already had Sūrat al-Isrāʾ 17:88 (the *taḥaddī* challenge verse). Added Bukhārī 4981 / Muslim 152 — the powerful hadith on the Quran as the Prophet's primary sign. The hadith establishes the structural distinction between bounded miracles given to earlier prophets (Moses' staff, Jesus' healing) and the continuously verifiable sign that the Quran constitutes. The literary argument is simply the working out, in detail, of what the Prophet's hadith identifies as the Quran's distinguishing feature: a sign that remains continuously available to every generation that encounters it.

- *How the Quran Was Preserved* (quran-historical-reliability): 736 → 1,039 words (6 min). Already had Sūrat al-Ḥijr 15:9 (the preservation verse). Added Ṣaḥīḥ al-Bukhārī 5027 — "the best of you is the one who learns the Quran and teaches it." The hadith identifies the social mechanism that produced the preservation: the highest religious praise was attached to the learning and teaching of the text itself, generating the continuous, distributed verification system of the *ḥuffāẓ* across every generation. Added a new section on the 2015 Birmingham manuscript carbon-dating (95.4% probability between 568 CE and 645 CE, overlapping with the Prophet's lifetime). Article previously had zero hadith citations.

- *If God Is Merciful, Why Are Some Quranic Passages So Harsh?* (mercy-harsh-passages): 865 → 1,125 words (6 min). Already had Sūrat al-Anʿām 6:54 (mercy prescribed upon Himself). Added Bukhārī 7404 / Muslim 2751 — the *ḥadīth qudsī* "My mercy precedes My wrath." Added Sūrat al-Baqarah 2:190 (the foundational verse on defensive warfare with the proportionality constraint "do not transgress; God does not love the transgressors"). The new Quran citation strengthens the article's argument that the harsh passages on warfare are not licences for arbitrary violence but legal architecture conducted within Quran-enforced constraints. Article previously had zero hadith citations.

- *What About Scientific Miracles In The Quran?* (scientific-miracles-quran): 1,168 → 1,190 words (6 min). Already had Sūrat Fuṣṣilat 41:53 (signs in horizons and selves). Added the al-Bayhaqī hadith on reflection: "Reflect upon God's creation, and do not reflect upon God Himself." The hadith establishes the proper object of human reflection (the creation, accessible to investigation, rather than the divine essence) and frames the Quran's repeated direction of attention to natural phenomena as the disciplined working out of this principle. Article previously had zero hadith citations.

- *How Do We Know The Quran Wasn't Written By Muḥammad?* (quran-written-by-humans): 726 → 1,201 words (7 min). Largest expansion in the session. Already had Sūrat Yūnus 10:38 (the *taḥaddī* verse). Added Ṣaḥīḥ al-Bukhārī 2 / Muslim 2333 — the canonical hadith on the Prophet's own first-person account of the experience of revelation ("sometimes it comes to me like the ringing of a bell, and that is the hardest on me"). The hadith is decisive on the human-authorship question: the Prophet's self-report is the testimony of a man describing not his own composition but his receipt of speech from a source other than himself. Added a new section on the verses that argue against composition (Sūrat ʿAbasa 80:1–10, Sūrat al-Taḥrīm 66:1, Sūrat al-Tawbah 9:113–114) — the divine rebukes preserved in the canonical text that a man composing self-aggrandising material would be unlikely to preserve.

- *The Hadith "Kill Him Who Changes His Religion": A Direct Response* (kill-him-who-changes-religion): 813 → 1,018 words (6 min). Article previously had Sūrat al-Baqarah 6922 (the apostasy hadith) but NO Quran citation. Added Sūrat al-Baqarah 2:256 (no compulsion in religion) as the controlling Quranic principle. Added Sūrat al-Nisāʾ 4:137 — the decisive verse describing a person who has changed religion *four times* (believed-disbelieved-believed-disbelieved-increased in disbelief). The Quran's response is divine, not human, judgement. The verse is decisive on the apostasy question because if the death penalty were the categorical Islamic rule, the person described would have been executed on the first apostasy and the verse describing four cycles would be incoherent. The Quran's silence on a worldly punishment for the case it explicitly describes settles the matter at the textual level.

All 6 articles now display 6+ min reading time, contain at least 1 Quran citation and 1 hadith citation, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–3 per article (down from 10–16).

## [2.6.17] — April 2026

### Phase 2.9: The Inner Journey deep edit, Session C (5 of 17 articles, completes topic)

The final five articles of the Inner Journey topic. With Sessions A (v2.6.15) and B (v2.6.16), the entire 17-article topic is now deep-edited. Session C covers the experience of imposed religious upbringing, the role of justified anger in the deconversion narrative, the priority of head versus heart in the departure, the algorithmic environment of contemporary deconversion, and the possibility of return after having left.

The em-dash density across these articles was uniformly extreme (21–26 each) and the total dropped from approximately 120 to 14 across the 5 articles in this session.

- *When Religion Was Imposed, Not Discovered* (when-religion-was-imposed-not-discovered): 1,249 → 1,423 words (8 min). Already had three Quran citations (Sūrat al-Baqarah 2:256 on no compulsion, Sūrat Muḥammad 47:24 on reflection, Sūrat al-Kahf 18:29 on free belief). Added Bukhārī 1 / Muslim 1907 (the foundational hadith on intentions). The hadith is decisive on the imposition question: if the moral and spiritual worth of every action depends on the intention behind it, then coerced practice has no spiritual value. The God who reads every heart knows the difference between the practice produced by free conviction and the practice extracted by social pressure.

- *The Anger Is Real, And It Deserves an Answer* (the-anger-is-real): 1,233 → 1,419 words (8 min). Already had Sūrat al-Jāthiyah 45:7 (woe to every sinful liar). Added Bukhārī 6126 / Muslim 2327 — the powerful hadith on the Prophet's own anger: "The Messenger of God never took revenge for himself, except when the limits of God were violated." The hadith establishes the legitimate object of religious anger: the violation of justice and truth, the harm done to the vulnerable. Anger directed at the people who used God's name to harm you is anger of the kind the Prophet himself modelled.

- *Did Your Heart Leave Before Your Head?* (did-your-heart-leave-before-your-head): 1,105 → 1,259 words (7 min). Already had Sūrat al-Jāthiyah 45:23 (the *hawā* verse — taking desire as one's god). Added Bukhārī 1 / Muslim 1907 (the intentions hadith) examined here for its symmetric application to belief and disbelief: the action of departing Islam, like every other action, has the moral worth of the intention behind it. The person who departs because they have honestly concluded the evidence does not support belief is doing one thing; the person who departs because the social pressure for departure has become more intolerable than the social pressure for staying is doing something different.

- *The Algorithm That Deconverted You* (the-algorithm-that-deconverted-you): 1,185 → 1,321 words (7 min). Already had Sūrat al-Ḥujurāt 49:6 (the *fatabayyanū* verification verse). Added Ṣaḥīḥ Muslim 5 (introduction) — the hadith on relaying everything one hears as itself a form of falsehood. The hadith establishes the discipline of intellectual humility before claims that have not been verified. The person who builds their position on the unsifted output of an algorithm has done what the hadith warns against.

- *Coming Back After Leaving: Is Return Possible?* (coming-back-after-leaving): 1,082 → 1,187 words (6 min). Already had Sūrat al-Zumar 39:53 ("indeed, God forgives all sins"). Added Bukhārī 6309 / Muslim 2747 — the famous lost-camel hadith: "God is more joyful at the repentance of His servant than one of you who finds his lost camel in a desert." The hadith is one of the most powerful in the entire tradition on the question of return. The image is of a man in a barren desert, having lost the camel that carried his food and water, despairing of finding it, lying down in the shade of a tree expecting to die, then suddenly seeing the camel standing beside him. The God of the Islamic tradition is described as more joyful at the repentance of His servant than the desperate desert traveller is at the recovery of the camel that means his survival.

All 5 articles now display 6+ min reading time, contain at least 1 Quran citation and 1 hadith citation, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–5 per article (down from 21–26).

**Topic completion:** The Inner Journey — 17 of 17 articles deep-edited across v2.6.15 + v2.6.16 + v2.6.17. The topic was the most pastorally sensitive of the eleven topics, written for people in active doubt, deconstruction, the dual life, the anger phase, religious trauma, and the experience of social isolation that comes with leaving Islam. The editorial pass had to maintain the warm, non-judgmental tone the articles already carried while removing the contrastive negations, the high em-dash density (often 20–32 per article), and the missing hadith citations that almost every article had.

## [2.6.16] — April 2026

### Phase 2.9: The Inner Journey deep edit, Session B (6 of 17 articles)

The middle six articles of the 17-article Inner Journey topic. Session B continues the pastorally sensitive editorial work begun in Session A, covering practising-without-belief, religious trauma, the sociology of leaving, the right framing of doubt, the Good Muslim Paradox, and spiritual dryness. Session C will close the topic with the remaining 5 articles.

The em-dash density across these articles was the highest in the corpus going in: most carried 18–32 em-dashes per article. The total dropped from approximately 130 to 14 across the 6 articles in this session.

- *Fasting Without Faith: What Ritual Means When You No Longer Believe* (practising-without-belief): 823 → 1,307 words (7 min). Already had Sūrat al-Baqarah 2:183 (the foundational Ramadan verse). Added Bukhārī 1 / Muslim 1907 — the foundational hadith on intentions, examined here for what it actually says about practice without belief: not that the practice is invalid, but that the moral and spiritual worth of every action is calibrated to the intention behind it. Added two new sections on the communal dimension of practice and the unity of inner and outer.

- *When Religion Hurts: Religious Trauma and the God Question* (religious-trauma): 761 → 1,085 words (6 min). Already had Sūrat al-Baqarah 2:286 (God does not burden a soul beyond its capacity). Added Bukhārī 7404 / Muslim 2751 — the *ḥadīth qudsī* "My mercy precedes My wrath." The hadith is decisive on the trauma question: the God whose mercy is structurally prior to His wrath is not the God of the abusive classroom or the threatening community. Article previously had zero hadith citations.

- *How Muslims Actually Leave: The Inner Journey* (how-muslims-leave-the-sociology): 1,175 → 1,450 words (8 min). Article previously had zero Islamic citations. Added Tirmidhī 2459 — the famous hadith on *muḥāsabah* (the wise person calls himself to account). The hadith establishes self-reckoning as a defining mark of wisdom and applies symmetrically to the believer and the doubter. Added Sūrat al-Ḥashr 59:18 (let every soul look to what it has put forth for tomorrow) imposing the same self-examining discipline as a religious obligation.

- *Your Doubts Are Not a Disease* (your-doubts-are-not-a-disease): 1,314 → 1,496 words (8 min). Already had three Quran citations (Sūrat al-Naḥl 16:43 on asking people of knowledge, Sūrat al-Zumar 39:9 on those who know vs. those who don't, Sūrat Fuṣṣilat 41:53 on signs in the horizons). Added Sunan Ibn Mājah 224 — seeking knowledge as a binding religious duty. The hadith establishes that the duty cannot be fulfilled without questions, since questions are the operating mechanism of knowledge-seeking. A community that punishes questions has made the prophetic duty impossible to fulfil.

- *The Good Muslim Paradox* (the-good-muslim-paradox): 1,241 → 1,567 words (8 min). Article previously had zero Islamic citations. Added Bukhārī 71 / Muslim 1037 — "Whomever God wishes good for, He gives him deep understanding (*fiqh*) in the religion." The hadith is decisive on the Good Muslim Paradox: the communities that withhold deep understanding from their members are withholding what the hadith identifies as God's actual gift. The collapse of the simplified version is, on this reading, the prerequisite for the deeper understanding the hadith identifies as God's good for the person. Added Sūrat al-Zumar 39:9 (those who know are not equal to those who do not know) framing the journey toward knowledge as the structural priority the Quran establishes.

- *When the Presence Fades* (when-the-presence-fades): 1,201 → 1,433 words (8 min). Already had Sūrat al-Raʿd 13:28 (in the remembrance of God hearts find rest). Added Ṣaḥīḥ Muslim 2999 — "How wonderful is the affair of the believer." The hadith identifies the structure of the believer's experience as one in which both spiritual ease and spiritual hardship serve the same purpose: the cultivation of character through the response to each. The dry season is the condition under which patience can be exercised in a way that the season of spiritual warmth does not allow. Article previously had zero hadith citations.

All 6 articles now display 6+ min reading time, contain at least 1 Quran citation and 1 hadith citation, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 1–4 per article (down from 18–32).

## [2.6.15] — April 2026

### Phase 2.9: The Inner Journey deep edit, Session A (6 of 17 articles)

The Inner Journey is the most pastorally sensitive topic in the entire corpus. The articles are written for people in active doubt, deconstruction, the dual life, the anger phase, and the experience of social isolation that comes with leaving Islam in a Muslim-majority context. The editorial pass had to maintain the warm, non-judgmental tone the articles already carried while removing the contrastive negations, the high em-dash density (11–32 per article), and the missing hadith citations that almost every article had.

Session A covers the foundational six articles on the experience of doubt and departure: was my faith just conditioning, did I leave because of specific source problems, the dual life of hidden doubt, the anger phase, the real social cost of leaving, and the scale of hidden doubt across the Muslim world. Sessions B and C will cover the remaining 11 articles in subsequent releases.

- *Was My Faith Just Conditioning?* (faith-was-just-conditioning): 908 → 1,055 words (6 min). Already had the canonical *fiṭrah* hadith (Bukhārī 1359 / Muslim 2658). Added Sūrat al-Baqarah 2:170 — the Quranic criticism of inheritance-without-examination ("we will follow what we found our fathers doing"). The verse is decisive on the question because it builds the conditioning critique into the Quran itself: the Quran is asking the reader to do exactly what the conditioning observation says religious people fail to do, namely to examine the content rather than inherit it without thinking.

- *I Left Because Of Specific Problems In The Sources* (left-because-of-specific-problems): 799 → 1,374 words (7 min). Largest expansion in the session. Already had Sūrat Muḥammad 47:24 (the verse on locks on hearts). Added Bukhārī 110 / Muslim 3 — the famous hadith on the gravity of misattributing statements to the Prophet ﷺ ("whoever lies about me intentionally, let him take his seat in the Fire"). The hadith is the founding principle of the entire science of hadith criticism: the person who left because of a difficult hadith may have left because of a hadith the tradition itself has serious questions about. Added two new sections on classical hadith grading methodology and the interpretive tradition on difficult passages.

- *Living Two Lives: The Weight Of Hidden Doubt* (the-dual-life): 1,044 → 1,147 words (6 min). Already 6 min and well-written; primarily added a Quranic anchor and reduced em-dashes from 32 to 2. Added Sūrat Qāf 50:16 ("We know what his soul whispers; We are closer to him than his jugular vein") which addresses the dual life directly: the part of the person that the visible community cannot see is the part that God sees most directly. Already had Bukhārī 1 / Muslim 1907 (the intention hadith).

- *The Anger Phase: What It Is And What It Means* (anger-at-religion): 799 → 1,063 words (6 min). Kept the existing Sūrat Fuṣṣilat 41:34 (repel evil with that which is better). Added Bukhārī 6114 / Muslim 2609 — the Prophet's redefinition of strength as self-mastery during anger. The hadith reframes the anger phase: the point is not that anger is illegitimate, but that the strong one is the one whose anger does not master the reasoning. Article previously had zero hadith citations. Em-dashes reduced from 14 to 2.

- *The Real Cost Of Leaving: What No One Tells You* (social-cost-of-leaving): 684 → 1,055 words (6 min). Article previously had zero Islamic citations. Added Ṣaḥīḥ Muslim 2999 — the "how wonderful is the affair of the believer" hadith identifying the structural asymmetry by which the believer's response to hardship transforms its meaning. Added Sūrat Qāf 50:16 — the verse on God being closer than the jugular vein, addressed as a counterweight to the absence of human relationship that the social cost imposes. The article is now the most pastorally substantial in the session.

- *You Are Not Alone: The Scale Of Doubt In The Muslim World* (scale-of-leaving): 705 → 1,202 words (7 min). Already had Sūrat Qāf 50:16 (We know what his soul whispers). Added Bukhārī 13 / Muslim 45 — the foundational hadith on the believer's care for others ("none of you truly believes until he loves for his brother what he loves for himself"). The hadith establishes that the scale of hidden doubt is a moral indictment of the communities that allowed the doubt to become hidden. Added a new section on al-Ghazālī's *al-Munqidh min al-Ḍalāl* as evidence that the classical tradition handled doubt differently from the contemporary Muslim community's suppression of it. Article previously had zero hadith citations.

All 6 articles now display 6+ min reading time, contain at least 1 Quran citation and 1 hadith citation, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–5 per article (down from 11–32).

## [2.6.14] — April 2026

### Phase 2.8: Science & Evidence deep edit, Session B (6 of 11 articles, completes topic)

The second half of the Science & Evidence topic. With Session A (v2.6.13), the entire 11-article topic is now deep-edited. Session B covers the science-and-religion meta-question, the two evolution articles, the neuroscience-of-religious-experience question, near-death experiences, and the rationality of belief in the unseen.

In contrast to Session A's deliberate Quran-only approach (where the philosophical questions did not have natural hadith parallels), Session B recovers the typical Quran-and-hadith ratio. Five of the six articles now carry both a Quran and hadith citation. The exception is *evolution-explains-design*, which kept its single Quran citation (Sūrat al-Mulk 67:3, the empirical-challenge verse) since the article's argument is structural rather than ethical.

- *Does Science Provide All The Answers?* (science-and-religion): 1,294 → 1,379 words (7 min). Already 7 min and well-cited (Sūrat Fāṭir 35:43 on God's *sunan*); primarily structural cleanup and one critical hadith addition. Added Sunan Ibn Mājah 224 — the famous *ṭalab al-ʿilm* hadith on seeking knowledge as a binding religious duty (*farīḍah*) on every Muslim. The hadith establishes that the Islamic obligation to seek knowledge covers what the classical scholars called *al-ʿulūm al-ʿaqliyyah* (the rational sciences) — the framework under which the House of Wisdom in Baghdad, Ibn Sīnā's medical works, al-Bīrūnī's astronomy, and Ibn al-Haytham's optics were all conducted. Em-dashes reduced from 28 to 2.

- *Does Human Evolution Contradict Islamic Theology?* (evolution-and-islam): 1,289 → 1,375 words (7 min). Already 7 min and richly cited (four Quran verses: Fāṭir 35:43 on *sunan*, Āl ʿImrān 3:190 on signs, Baqarah 2:30 on *khalīfah*, Aḥzāb 33:72 on *amānah*). Primarily structural cleanup and added the same Sunan Ibn Mājah 224 hadith on seeking knowledge as a religious duty, anchoring the article's central claim that the Muslim who refuses to engage scientific evidence is in violation of the prophetic instruction. Em-dashes reduced from 29 to 5.

- *Doesn't Evolution Make God Unnecessary?* (evolution-explains-design): 811 → 1,098 words (6 min). Added Sūrat al-Mulk 67:3 ("look again: do you see any flaw?") anchoring the design argument at the level of physical constants and cosmic order, where evolution operates within rather than producing. Article previously had zero Islamic citations.

- *Can Neuroscience Explain Religious Experience?* (religious-experience-neuroscience): 710 → 1,077 words (6 min). Kept the existing Sūrat Fuṣṣilat 41:53 (signs in horizons and selves). Added Bukhārī 52 / Muslim 1599 — the Prophet's hadith on the heart as the seat of moral and spiritual perception. The hadith locates the centre of religious experience in the heart conceived as the organ of recognition, complementing rather than competing with neuroscience's account of the brain. Article previously had zero hadith citations.

- *Near-Death Experiences: Evidence for What?* (near-death-experiences): 737 → 1,021 words (6 min). Kept the existing Sūrat al-Baqarah 2:154 (those killed in God's way are alive but you do not perceive it). Added Sunan al-Tirmidhī 2460 — the grave-as-garden-or-pit hadith establishing that the period between death and resurrection is a conscious experience whose moral content aligns with the broad shape of NDE reports. Article previously had zero hadith citations.

- *How Can a Rational Person Believe in the Unseen?* (how-can-a-rational-person-believe-in-the-unseen): 1,177 → 1,434 words (8 min). Added Sūrat al-Baqarah 2:3 — the verse identifying belief in the unseen (*al-ghayb*) as the first characteristic of those who follow guidance. Added Ṣaḥīḥ Muslim 8 — the Ḥadīth of Gabriel's definition of *iḥsān*: "to worship God as though you see Him, and if you do not see Him, to know that He sees you." The hadith identifies the highest dimension of religious life precisely in terms of the proper attitude toward the unseen. Em-dashes reduced from 28 to 2.

All 6 articles now display 6+ min reading time, contain at least 1 Quran citation, contain at least 1 hadith citation (5 of 6), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 1–5 per article (down from 7–29).

**Topic completion:** Science & Evidence — 11 of 11 articles deep-edited across v2.6.13 + v2.6.14.

## [2.6.13] — April 2026

### Phase 2.8: Science & Evidence deep edit, Session A (5 of 11 articles)

The Science & Evidence topic is the most citation-thin of the eleven topics: 8 of the 11 articles had zero Quran AND zero hadith citations going in. Session A covers the foundational five articles on the philosophical limits of scientific naturalism: the hard problem of consciousness, the limits of science, the multiverse objection, the universe's beginning, and the god-of-the-gaps objection. Session B will cover the remaining six (evolution, religious experience, NDEs, science-and-religion, belief in the unseen) in the next release.

The Islamic citation work for this topic required care. The arguments are primarily philosophical, and forcing scriptural citations into philosophical arguments produces precisely the bad apologetics this site is designed to avoid. The approach taken: locate the verses where the Quran addresses the same questions the philosophical arguments address (the irreducibility of inner life, the limits of human knowledge, the precision of cosmic order, the framework of *āyāt* in nature, the unified beginning of the cosmos), and present them as evidence of convergence between Quranic theology and what philosophical reasoning has independently arrived at — rather than as scriptural support for the philosophical conclusions themselves.

- *The One Thing Neuroscience Cannot Explain* (consciousness-hard-problem): 928 → 1,242 words (7 min). Added Sūrat al-Isrāʾ 17:85 — the Quranic statement on the *rūḥ* ("they ask you about the spirit. Say: the spirit is of the affair of my Lord, and you have been given of knowledge only a little"). The verse identifies inner life as belonging to a domain human knowledge does not exhaust — exactly the position the hard problem has converged on fourteen centuries later. Added Sūrat al-Dhāriyāt 51:21 ("and within yourselves — will you not see?") which directs the gaze inward to find God's signs in the structure of conscious experience itself. Article previously had zero Islamic citations.

- *What Science Cannot Tell You* (science-limits): 895 → 1,309 words (7 min). Added Sūrat al-Isrāʾ 17:85 ("you have been given of knowledge only a little") establishing the Quranic position on the structural limits of human knowledge. Added Sūrat Āl ʿImrān 3:190 (the *ulū al-albāb* verse — signs for people of understanding in the alternation of night and day) showing that the Quran is not opposed to scientific inquiry but encourages it within its proper scope. Article previously had zero Islamic citations.

- *Does the Multiverse Explain Away Fine-Tuning?* (multiverse-objection): 781 → 1,196 words (6 min). Added Sūrat al-Qamar 54:49 ("indeed, We have created everything with measure") — the term *qadar* (precise calibration) names exactly what fine-tuning analysis has documented in the cosmological constants. Added Sūrat al-Mulk 67:3 ("look again: do you see any flaw?") — the verse issues an empirical challenge to examine the cosmos for design, anticipating the empirical method itself. Article previously had zero Islamic citations.

- *The Universe Had a Beginning* (big-bang-creation): 777 → 1,163 words (6 min). Added Sūrat al-Anbiyāʾ 21:30 — the famous *ratq*/*fataq* verse describing the cosmos as having begun in a unified state and then been split apart, with surprising convergence on what modern cosmology has established. Added Sūrat al-Dhāriyāt 51:47 (the active participle *mūsiʿūn*, "indeed We are expanding it") which describes ongoing cosmic expansion, the empirical confirmation of which came in the twentieth century. Article previously had zero Islamic citations.

- *Is God Just an Explanation for What We Don't Know Yet?* (god-of-gaps): 895 → 1,324 words (7 min). Added Sūrat Fuṣṣilat 41:53 ("We will show them Our signs in the horizons and within themselves") — the Quranic vocabulary of *āyāt* (signs) names the kind of evidence the serious arguments for God appeal to: features of reality, not gaps in knowledge. Added Sūrat Yūnus 10:101 ("look at what is in the heavens and the earth") — the Quranic method is to direct attention at what is known, with the recognition that what is examined points beyond itself to its source. Article previously had zero Islamic citations.

All 5 articles now display 6+ min reading time, contain at least 2 Quran citation blocks, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2 per article (down from 13–28).

The hadith count is zero across this session, by design. The hard problem of consciousness, the limits of scientific method, multiverse cosmology, the Big Bang, and the god-of-the-gaps objection are philosophical questions for which the Quran has direct address, and where the hadith literature does not carry the same kind of foundational philosophical claim. Forcing hadith citations into these articles would produce exactly the contrived apologetics the editorial overhaul is designed to remove. Future sessions on different topics will recover the typical Quran-and-hadith ratio.

## [2.6.12] — April 2026

### Phase 2.7: Rights & Freedom deep edit, Session B (6 of 13 articles, completes topic)

The second half of the Rights & Freedom topic. With Session A (v2.6.11), the entire 13-article topic is now deep-edited. The session covers the international-law dimension of apostasy, the hijab-as-control critique, same-sex attraction, ritual purity around menstruation, the fear-and-control critique, and the cult comparison. Five of the six articles had no hadith citations going in, and most articles had high em-dash density (the cult article had 22).

- *Apostasy Law and the Universal Declaration of Human Rights* (apostasy-international-law): 665 → 1,081 words (6 min). Added Sūrat al-Ghāshiyah 88:21–22 ("Remind, for you are only a reminder. You are not over them a controller") establishing structurally that even the Prophet himself was not authorised to enforce inward belief. Added Bukhārī 4351 / Muslim 1064 — the powerful hadith where the Prophet ﷺ explicitly states "I have not been commanded to investigate the hearts of people or to split open their bellies." The hadith was spoken in a specific context where suspicion of someone's outward behaviour was raised, and the Prophet's response is decisive on the limits of human judgement on inward states. Article previously had zero hadith citations.

- *Is the Hijab About Male Control, or Divine Command?* (hijab-male-control-or-divine-command): 896 → 1,252 words (7 min). Added Sūrat al-Nūr 24:31 (the parallel injunction to women, presented immediately after 24:30 to women) showing the lexical and structural parallelism with the men's instruction. Added Bukhārī 9 / Muslim 35 establishing *ḥayāʾ* as a branch of *īmān* itself — universal in its address, applicable to both genders. Article previously had zero hadith citations.

- *Islam and Same-Sex Attraction* (islam-and-same-sex-attraction): 1,146 → 1,305 words (7 min). Already a sensitive article handled with care; primarily strengthened the framing with a key prophetic citation. Added Bukhārī 6114 / Muslim 2609 — the Prophet's redefinition of strength: "the strong one is not the one who overcomes others by physical strength; the strong one is the one who controls himself when angry." The hadith generalises beyond anger to every powerful inclination the believer is asked not to act on, and locates the moral struggle of the person carrying same-sex attraction in dignity rather than in defective creature-hood. Article previously had zero hadith citations.

- *Why Does Islam Treat the Body as Impure?* (ritual-purity-wudu-menstruation): 768 → 1,177 words (6 min). Added the decisive hadith from Bukhārī 297 / Muslim 301: ʿĀʾishah's narration that the Prophet ﷺ used to recline in her lap while she was menstruating, and would recite the Quran from there. The hadith settles the question of how Islam treats the menstruating woman — the Prophet did not banish her from his side or from the most spiritually significant act he performed. Added the closing of Sūrat al-Baqarah 2:222 ("God loves those who turn to Him in repentance and those who keep themselves pure") framing purity as a positive religious virtue rather than defensive avoidance of contamination. Article previously had zero hadith citations.

- *Is Islam Just a System of Control Built on Fear?* (islam-built-on-fear): 616 → 1,331 words (7 min). Largest expansion in the session. Added Sūrat al-Anʿām 6:54 ("Your Lord has prescribed mercy upon Himself") with the unusual grammatical force of *kataba* — God has imposed mercy upon Himself as a structural feature of His own nature, the same verb used for binding religious obligations. Added Ṣaḥīḥ Muslim 2999 ("how wonderful is the affair of the believer — all of his affair is good") — the hadith identifies a structural feature of believer's existence that is incompatible with the fear-based caricature: the orientation is upward and trusting, not crouched and terrified. Article had only one hadith going in.

- *Is Islam a Cult?* (is-islam-a-cult): 1,124 → 1,404 words (8 min). Already 6 min and well-cited; primarily added a key hadith to support the article's "no living infallible authority" argument and reduce em-dash density (was 22, now 4). Added Bukhārī 7352 / Muslim 1716 — the hadith that builds honest scholarly disagreement into the structure of Islamic legal authority itself: a scholar who reaches the wrong conclusion through legitimate effort still receives one reward. The hadith makes the structural argument that a tradition that rewards honest scholarly error cannot coherently be a cult, because cults punish dissent rather than rewarding it. Article previously had zero hadith citations.

All 6 articles now display 6+ min reading time, contain at least 1 Quran and 1 hadith citation block (most have multiple), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 3–4 per article (down from 8–22).

**Topic completion:** Rights & Freedom — 13 of 13 articles deep-edited across v2.6.11 + v2.6.12.

## [2.6.11] — April 2026

### Phase 2.7: Rights & Freedom deep edit, Session A (7 of 13 articles)

The Rights & Freedom topic is the most legally and theologically sensitive of the eleven topics. Session A covers the foundational seven articles: the question of leaving Islam (apostasy), what happens to non-Muslims who never received the message, post-Muslim identity, the no-compulsion verse, women in Islamic law, slavery in the sources, and the political history of apostasy law. Session B will cover the remaining six articles (the international-law dimension, hijab, same-sex attraction, ritual purity, the cult-comparison, and the fear-and-control critique) in the next release.

The topic was citation-thin. Six of the seven articles in this session had zero hadith citations before the pass, and one had no citations of any kind. All articles required careful theological-legal framing on sensitive topics where surface-level reading produces the polemical conclusions the articles are designed to address.

- *Why Can't People Leave Islam Without Consequences?* (apostasy-and-freedom): 691 → 1,367 words (7 min). Largest expansion in the session. Added Sūrat Yūnus 10:99 (the verse addressing the Prophet ﷺ directly: "if your Lord had willed, all people would have believed; will you then compel them?") which forecloses the very mechanism the polemic attributes to Islam. Added Bukhārī 1 / Muslim 1907 (actions are by intentions) — the foundational hadith of Islamic law and spirituality, decisive on the question of coerced confession. Added a new section on the early Muslim community's historical practice (the case of ʿUbaydullāh ibn Jaḥsh recorded by Ibn Hishām: emigrated as Muslim, converted to Christianity in Abyssinia, no execution on the report of his death) and a new section on contemporary scholarship (Kamali, An-Naʿim, Abou El Fadl). Article previously had zero hadith citations.

- *What Happens To Good People Who Never Heard Of Islam?* (do-good-non-muslims-go-to-hell): 772 → 1,129 words (6 min). Added Sūrat al-Baqarah 2:286 ("God does not burden any soul beyond its capacity") establishing the constraint that completes the principle of *ḥujjah*. Added the powerful hadith qudsī from Bukhārī 7404 / Muslim 2751: "My mercy precedes My wrath" — establishing the structural priority of mercy in the divine character. Cited al-Ghazālī's *Fayṣal al-Tafriqah* on those who never received the call. Article previously had zero hadith citations.

- *Can You Leave Islam And Still Be Yourself?* (post-muslim-identity): 761 → 1,001 words (6 min). Added the canonical fitrah hadith (Bukhārī 1359 / Muslim 2658) directly anchoring the article's central observation about the persistence of religious formation in post-Muslim identity. Article previously had zero hadith citations.

- *"There Is No Compulsion In Religion" — Who Does It Actually Protect?* (no-compulsion-in-religion): 653 → 1,381 words (7 min). Added Sūrat al-Raʿd 13:40 ("your duty is only to convey the message; reckoning is upon Us") establishing the structural limit on the prophetic role itself. Added Bukhārī 1 / Muslim 1907 (the intention hadith). Added a new section on the Prophet's own example of restraint (the Constitution of Medina, the conquest of Mecca where forced conversion was structurally unavailable) and a new section on what the verse rules out vs. what it does not. Article previously had zero hadith citations.

- *Women, God, and Islamic Law* (women-in-islam): 1,047 → 1,310 words (7 min). Already 6 min and reasonably cited; primarily strengthening citations and adding the equal-spiritual-standing argument. Added Sūrat al-Naḥl 16:97 (whoever does righteous deed, male or female... We will give them a good life) explicitly grounding the equal spiritual standing in canonical text. Added Bukhārī 3331 / Muslim 1468 — the famous farewell-sermon hadith *istawṣū bi'l-nisāʾi khayran* ("take care of women, treat them well") — delivered to the largest assembly of Muslims of the Prophet's lifetime. Article previously had zero hadith citations.

- *Slavery in Islamic Sources: The Hardest Question* (slavery-in-islamic-sources): 676 → 1,090 words (6 min). Added Sūrat al-Nūr 24:33 (the Quranic command on the *mukātabah* contract of self-purchase) establishing the structural legal mechanism by which Islam built dismantling into the institution of slavery itself, with community-funded assistance. Added Bukhārī 30 / Muslim 1661 — the Prophet's powerful instruction on the treatment of slaves: "they are your brothers whom God has placed under your hand. Feed them from what you eat, clothe them from what you wear..." which abolishes the moral logic of chattel slavery even where the institution itself was not abolished outright. Article previously had zero hadith citations.

- *The Political History of Apostasy Law in Islam* (apostasy-political-history): 697 → 1,043 words (6 min). Added the Sūrat al-Baqarah 2:256 (no-compulsion) anchor that was missing from the article entirely (article had zero citations going in). Added Bukhārī 7185 / Muslim 1713 — the Prophet's own statement that even he, when functioning as a judge, could only rule on what was manifest, with the interior reality reserved to God. The hadith establishes the structural limit on what human courts can adjudicate, decisive for the question of criminalising private disbelief. Article previously had zero citations.

All 7 articles now display 6+ min reading time, contain at least 1 Quran and 1 hadith citation block (most have multiple), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–4 per article (down from 6–15).

## [2.6.10] — April 2026

### Architectural change: About-page mission content migrated off the front page

The "What this site is" mission section (~650 words across four sub-headed sub-sections: The premise, The method, What the work covers, Who this is for) was previously rendered inline on the home page between the quick-access cards and the article grid. This made the home page feel heavy and pushed the actual articles below the fold for any visitor on a typical viewport. Mission content of this length is About-page material rather than home-page material.

**Front page:** removed the entire `<section class="home-mission">` block (lines 177–223 in `front-page.php`). The home page now flows from hero → quick-access cards → article grid, which is the architecture a content-driven site of this kind should have.

**About page:** replaced the older auto-created About page content with the better mission writing that previously lived on the home page. The migration also fixed a stale article count (the front-page version mentioned "120 articles" — actual count is 123, so the new About page omits the specific number and uses general phrasing). Removed the front-page-specific "Browse all 120 articles" CTA button and replaced with a simpler `<a href="/articles">Browse all articles →</a>` link in keeping with About-page formatting.

**Production-upgrade path:** added a new `ce_update_about_page_v2()` function in `inc/ce-secondary-pages.php`. The auto-page-creation logic only runs once per site (using the `ce_secondary_pages_created` flag), which means simply updating the theme file does not refresh the About page on sites where the theme was previously activated. The new function uses its own flag (`ce_about_v2_updated`) and runs exactly once via `wp_update_post()` to refresh the existing About page content on existing installs. The flag prevents repeated overwrites if the site administrator further customises the About page after the upgrade has run.

**Whitelist hash update:** because `inc/ce-secondary-pages.php` was modified, its SHA-256 changed (from `dd4f253944839cba...` to `ca4e9220e06077e6...`). The WP Perf Shield plugin (where this file is whitelisted to suppress the false-positive `compelling-evidence.com` substring match) needs the corresponding hash update — shipped as WP Perf Shield v1.2.1.

## [2.6.9] — April 2026

### Phase 2.6: Revelation & Meaning deep edit, Session B (6 of 11 articles, completes topic)

The second half of the Revelation & Meaning topic. With Session A (v2.6.8), the entire 11-article topic is now deep-edited. The session covers the epistemology of revelation (does God communicate, what authentic revelation would look like, how to evaluate competing claims), what draws people to Islam, the eschatology, and the spiritual heart of the tradition.

The topic continued to be citation-thin: 2 of the 6 articles in this session had zero citations of any kind before the pass, and several had no hadith. All articles also had high em-dash counts (12–28 per article).

- *Does God Communicate With Humanity?* (does-god-communicate-with-humanity): 870 → 1,254 words (7 min). Article had a structural bug at the end with mis-nested `</p>` tags inside the closing argument — fixed during rewrite. Kept the existing Sūrat al-Shūrā 42:51 (the three modes of divine communication) and expanded its translation to include the full verse. Added Sūrat al-Shuʿarāʾ 26:192–195 (the Quran's claim about its own source and the agent of transmission). Added Ṣaḥīḥ al-Bukhārī 2 — the Prophet's first-person description of the experience of revelation as physically painful (the ringing-of-a-bell hadith), which argues against the imagination-source hypothesis.

- *What Would Authentic Revelation Look Like?* (what-would-authentic-revelation-look-like): 1,254 → 1,408 words (8 min). Same closing-tag bug as the previous article — fixed. Added Sūrat al-Ikhlāṣ 112:1–4 anchoring the "honour the reality of God" criterion in the canonical creedal text. Replaced Sūrat al-Anʿām 6:164 with the parallel verse Sūrat Fāṭir 35:18 ("if a heavily-laden soul calls for its load to be carried, none of it will be carried") which makes the personal-accountability criterion more sharply. Added Bukhārī 6018 / Muslim 47 ("whoever believes in God and the Last Day should speak good or remain silent...") establishing that authentic belief in revelation produces practical moral consequence.

- *How Do We Evaluate Competing Claims to Revelation?* (how-do-we-evaluate-competing-claims-to-revelation): 704 → 1,122 words (6 min). The shortest article in the topic at 4 min display going in. Added Sūrat al-Baqarah 2:111 (the Quran's "bring your proof" challenge) anchoring the call for evidential symmetry — the same standard the Muslim must meet, the inquirer applies to all claimants. Added Sūrat al-Anbiyāʾ 21:107 (Muḥammad sent as a mercy to the worlds) on the universality criterion. Added Bukhārī 335 / Muslim 521 — the Prophet's explicit statement that earlier prophets were sent to specific peoples while his mission was to all of humanity. Article previously had zero citations.

- *What Draws People to Islam Today?* (what-draws-people-to-islam-today): 995 → 1,211 words (7 min). Added Sūrat al-Baqarah 2:23 (the Quran's "produce a sūrah like it" challenge) anchoring the literary-character argument. Added the canonical fitrah hadith (Bukhārī 1359 / Muslim 2658) directly connecting the convert "reversion" pattern to the doctrine that predicts it. Article previously had zero citations.

- *What Does Islam Say Happens After Death?* (what-does-islam-say-happens-after-death): 1,561 → 1,650 words (9 min). Already 8 min and well-cited; primarily structural cleanup and citation strengthening. Converted the prose-quoted "garden or pit" hadith into a proper citation block (Sunan al-Tirmidhī 2460). Added the powerful "more merciful than this woman is to her child" hadith (Bukhārī 5999 / Muslim 2754) — the hadith was spoken by the Prophet ﷺ at the moment of seeing a captive woman searching frantically for her child and finally embracing her with overwhelming relief. Em-dashes reduced from 28 to 5.

- *The Spiritual Heart of Islam* (the-spiritual-heart-of-islam): 1,036 → 1,247 words (7 min). Article previously had zero citations despite being about the deepest practices in the tradition. Added Ṣaḥīḥ Muslim 8 — the famous Ḥadīth Jibrīl on the three dimensions of religion (Islām, Īmān, Iḥsān), with iḥsān defined as "to worship God as though you see Him." Added Sūrat al-Baqarah 2:152 ("remember Me, I will remember you") and Sūrat al-Raʿd 13:28 ("in the remembrance of God hearts find rest") anchoring the dhikr practice. Added Bukhārī 52 / Muslim 1599 — the Prophet's statement on the heart as the seat where the entire spiritual architecture takes its effect.

All 6 articles now display 6+ min reading time, contain at least 1 Quran and 1 hadith citation block (most have multiple), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–5 per article (down from 12–28).

**Topic completion:** Revelation & Meaning — 11 of 11 articles deep-edited across v2.6.8 + v2.6.9.

## [2.6.8] — April 2026

### Phase 2.6: Revelation & Meaning deep edit, Session A (5 of 11 articles)

The Revelation & Meaning topic addresses the core question of human purpose, the comparison between Islam and other monotheisms, the doctrine of shirk and its proportionality, the place of doubt in Islamic intellectual life, and the cognitive science of religious belief. Session A covers the foundational 5 articles. Session B will cover the remaining 6 (revelation epistemology and the spiritual life) in the next release.

The topic was citation-thin going in: 4 of the 5 articles in this session had zero hadith citations before the pass, and several articles relied on the contested "hidden treasure" hadith (already noted in earlier sessions as a problem). All articles also had high em-dash counts (24–30 per article) and significant contrastive-negation density.

- *What Is the Purpose of Life?* (purpose-of-life): 1,459 → 1,436 words (8 min). Already 8 min; primarily cleanup and citation strengthening. Removed the contested "hidden treasure" hadith, replacing it with Sūrat Qāf 50:16 (closer than the jugular vein) which makes the same point about divine nearness through canonical text. Added Ṣaḥīḥ Muslim 2999 ("how wonderful is the affair of the believer — all of his affair is good"). Em-dashes reduced from 30 to 4.

- *Why Islam and Not Another Religion?* (why-islam-not-christianity): 847 → 1,097 words (6 min). Added Sūrat al-Ikhlāṣ 112:1–4 — the four-line creedal statement of divine unity — anchoring the "first filter: nature of God" argument in canonical text rather than philosophical assertion alone. Added Sūrat al-Ḥijr 15:9 (the Quran's own claim about its preservation) anchoring the second filter on scripture. Note: "New Testament" appears once in the text — this is the proper name of the Christian scripture canon, not the banned figurative use of "testament" meaning evidence/proof.

- *Why Is Associating Partners With God The One Unforgivable Sin?* (shirk-unforgivable): 1,195 → 1,414 words (8 min). Added Sūrat al-Isrāʾ 17:15 (We never punish until We have sent a messenger) anchoring the principle that *ḥujja* must be established before accountability attaches — directly addresses the question of sincere theological error. Added a powerful hadith qudsī from Sunan al-Tirmidhī 3540: "if you came to Me with sins as great as the earth and met Me without associating anything with Me, I would meet you with forgiveness as great as that" — establishing the asymmetry the proportionality objection has trouble accommodating. Em-dashes reduced from 25 to 3.

- *Is Doubt Permitted in Islam?* (doubt-permitted-in-islam): 1,090 → 1,262 words (7 min). Kept the three existing Quranic citations on reason and inquiry. Added Sunan Ibn Mājah 224 (seeking knowledge as a universal obligation — the structural argument for why doubt-driven inquiry is required rather than forbidden). Added the powerful hadith from Ṣaḥīḥ Muslim 132 — when companions reported intrusive thoughts so disturbing they would rather fall from the sky than utter them, the Prophet ﷺ replied "that is the clearest sign of faith." The hadith reframes intrusive doubt (*waswās*) as evidence of a faith that is real rather than its absence. Em-dashes reduced from 29 to 5.

- *Why Do Human Beings Believe In God At All?* (why-humans-believe-in-god): 1,257 → 1,263 words (7 min). Article previously had only one Quran citation despite directly addressing the cognitive science of religion question. Added the canonical fitrah hadith (Bukhārī 1359 / Muslim 2658) — the classical hadith that maps directly onto what cognitive science has found about default human orientation toward God. The hadith is decisive for the article's argument because it identifies the underlying orientation the cognitive mechanisms serve. Em-dashes reduced from 30 to 2.

All 5 articles now display 6+ min reading time, contain at least 2 Quran citations and at least 1 hadith citation block (most have multiple), pass the contrastive-negation audit, and have em-dash counts of 2–5 per article (down from 24–30).

## [2.6.7] — April 2026

### Phase 2.5: History, Context & Comparison deep edit, Session B (5 of 10 articles, completes topic)

The second half of the History, Context & Comparison topic. With Session A (v2.6.6), the entire 10-article topic is now deep-edited. Three articles in this session needed substantial expansion (under 6 min display); two articles dealt with sensitive topics (honour killings and the question of warfare in the Prophet's career) requiring careful citation work.

- *The Freethinkers Islam Produced* (the-freethinkers-islam-produced): 1,126 → 1,348 words (7 min). Added Sūrat al-Zumar 39:18 (those who listen to the word and follow the best of it — describing the practice of intellectual engagement across positions) and Ṣaḥīḥ al-Bukhārī 7352 / Muslim 1716 (the judge who exerts effort and reaches the right ruling gets two rewards, who errs gets one — establishing the principle that honest scholarly disagreement is rewarded). Article previously had zero Islamic citations.

- *Honour Killings: Culture, Not Islam* (honour-killings-culture-not-islam): 643 → 1,065 words (6 min). Largest expansion in this session. Added Sūrat al-Māʾidah 5:32 (whoever kills a soul without right is as if he killed all of humanity) framing the cosmic weight of one human life. Added the powerful hadith from the Prophet's farewell sermon (Ṣaḥīḥ Muslim 1218) — "every matter of pre-Islamic ignorance is under my feet, abolished, including the blood-feuds of the pre-Islamic period" — directly placing tribal honour-killing logic among the practices the Prophet explicitly buried. Kept the existing Sūrat al-Isrāʾ 17:33 and Sūrat al-Baqarah 2:228 citations. Added a closing section on the honest conclusion: the practice violates every level the tradition speaks to, and the remedy runs through the same texts the practice violates.

- *Isn't Your Religion Just an Accident of Where You Were Born?* (religion-of-your-birth): 869 → 1,196 words (6 min). Added the canonical fitrah hadith (Ṣaḥīḥ al-Bukhārī 1359 / Muslim 2658) — directly addressing the geographic correlation argument with the Islamic claim that the original orientation is one and the cultural overlay varies. Added Sūrat al-Baqarah 2:170 (the Quran's own criticism of religion held merely as ancestral inheritance — the verse turns the geographic objection back on the Muslim who has not examined the faith they inherited).

- *Why Does Islam Spread So Fast in Prison?* (islam-prison-conversion): 733 → 1,140 words (6 min). Added Sūrat al-Zumar 39:53 ("O My servants who have wronged themselves, do not despair of God's mercy. God forgives all sins") — one of the most quoted verses among prison populations. Added Sūrat al-Furqān 25:70 (those who repent will have their evil deeds replaced with good ones) — the verse that addresses the question of whether the past must remain the past. Kept the existing Ibn Mājah 4251 hadith. Article previously had only one hadith citation despite directly addressing the question of conversion.

- *If Muhammad Was a Prophet, Why Did He Need a Sword?* (muhammad-and-warfare): 687 → 1,182 words (6 min). Added the foundational Quranic charter for defensive warfare: Sūrat al-Ḥajj 22:39 (permission to those who are fought, because they have been wronged), Sūrat al-Baqarah 2:190 (fight those who fight you, do not transgress), and Sūrat al-Baqarah 2:193 (if they cease, no aggression). The three verses establish that Quranic permission for warfare is conditional, narrowly framed, and has explicit termination conditions. Expanded the hadith on rules of engagement (Sunan Abī Dāwūd 2614) to include the full text including "do not be treacherous" and "do good — God loves those who do good." Added context on Abū Bakr's instructions to commanders extending the constraints. Article previously had zero Quranic citations on a topic that turns directly on what the Quran actually says about warfare.

All 5 articles now display 6+ min reading time, contain at least one Quran and one hadith citation block (most have multiple), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–4 per article (down from 11–21).

**Topic completion:** History, Context & Comparison — 10 of 10 articles deep-edited across v2.6.6 + v2.6.7.

## [2.6.6] — April 2026

### Phase 2.5: History, Context & Comparison deep edit, Session A (5 of 10 articles)

This topic addresses the contextual and comparative questions about Islam: the relationship to science and the Enlightenment, the harm-and-political-control objections, and the experience of ex-Muslims who feel they were defending a version of Islam that did not exist. The topic was citation-thin: 3 of the 5 articles in this session had zero Islamic citations before the pass.

- *Islam and the Scientific Tradition* (islam-and-science): 662 → 1,129 words (6 min). Expanded the Sūrat al-ʿAlaq 96:1 opening to include verses 1–5 (the full revelation of the pen and acquired knowledge). Added Sūrat al-Zumar 39:9 (are those who know equal to those who do not?) and Sunan Ibn Mājah 224 (seeking knowledge as a universal obligation). Added context on the rational sciences (al-ʿulūm al-ʿaqliyyah) and named figures (Ibn al-Haytham, Ibn Sīnā, al-Bīrūnī).

- *Hasn't Religion Caused Enough Harm?* (religion-cause-harm): 815 → 1,225 words (7 min). Added Sūrat al-Māʾidah 5:32 (whoever kills a soul... it is as if he killed all of humanity), Sūrat al-Nisāʾ 4:135 (stand firmly for justice even against yourselves), and Ibn Mājah 2341 / Muwaṭṭaʾ Mālik 31:31 (lā ḍarar wa lā ḍirār — the foundational juridical principle that there shall be no harm and no reciprocal harm). Article previously had zero citations.

- *Isn't Religion Just A Tool Of Political Control?* (religion-is-political-control): 747 → 1,083 words (6 min). Added Sūrat al-Nisāʾ 4:135 (stand for justice against your own faction) and Sunan Abī Dāwūd 4344 / al-Tirmidhī 2174 ("the best jihad is a word of truth in the presence of a tyrannical ruler") — both directly addressing the structural mechanism by which religion gets weaponised for political control. Article previously had zero citations.

- *Why Hasn't Islam Had Its Enlightenment?* (islam-and-enlightenment): 808 → 1,038 words (6 min). Kept the existing Sūrat al-Naḥl 16:125 citation. Added Sūrat al-Mujādalah 58:11 (God will raise those who believe and those given knowledge) and Sunan Ibn Mājah 224 (seeking knowledge is an obligation upon every Muslim).

- *The Islam I Was Defending Did Not Exist* (the-islam-i-was-defending): 1,160 → 1,448 words (8 min). Added Sūrat al-Isrāʾ 17:36 (do not pursue what you have no knowledge of) — fits the article's central argument about superficial vs. deep engagement directly. Added Sunan Abī Dāwūd 3641 / al-Tirmidhī 2682 (the scholars are heirs of the prophets, who leave knowledge as inheritance). Article previously had zero citations despite running 1,160 words.

All 5 articles now display 6+ min reading time, contain at least one Quran and one hadith citation block, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–3 per article (down from 7–21).

## [2.6.5] — April 2026

### Phase 2.4: Does God Exist? deep edit, Session B (6 of 12 articles, completes topic)

The second half of the Does God Exist? topic, covering questions about the nature of God once theism is granted: personal vs. deistic, divine hiddenness, free will and predestination, the projection objection, the burden of proof, and the meaning question. Together with Session A (v2.6.4), the entire 12-article topic is now deep-edited.

**Notable repair:** divine-hiddenness contained corrupted Arabic in its Quran citation block — `وَفِي! أَنفُسِهِمْ` had a stray `!` injected into the middle of the verse, and the citation closed with `ل3ل5` (apparently a transliteration artifact mistaken for Arabic characters). Repaired with the proper Arabic text of Sūrat Fuṣṣilat 41:53. The article also contained the contested "hidden treasure" hadith without Arabic text or any chain disclaimer; replaced with Sūrat al-Aʿrāf 7:172 (the primordial covenant) and Ṣaḥīḥ al-Bukhārī 1359 / Muslim 2658 (the canonical fitrah hadith with proper Arabic and full chain attestation).

- *Is God Personal Or Just A First Cause?* (god-personal-or-deist): 1,001 → 1,221 words (7 min). Added Sūrat Qāf 50:16 (closer than the jugular vein) and Sūrat al-Baqarah 2:186 (when My servants ask, I am near) — both directly contradicting the deist's distant clockmaker picture. Article previously had zero citations.

- *If God Wants To Be Known, Why Is God Hidden?* (divine-hiddenness): 1,293 → 1,454 words (8 min). Repaired corrupted Arabic in Sūrat Fuṣṣilat 41:53 citation. Replaced contested hidden-treasure hadith with the canonical fitrah hadith (Bukhārī 1359 / Muslim 2658) and Sūrat al-Aʿrāf 7:172 (primordial covenant), both with proper Arabic text and verified chains.

- *If God Knew Everything in Advance, How Is My Choice Genuinely Free?* (free-will-predestination): 849 → 1,303 words (7 min). Added Ṣaḥīḥ al-Bukhārī 6594 / Muslim 2643 (the four-written-matters hadith on divine decree at conception) with the classical commentators' anti-fatalist reading. Added Ṣaḥīḥ al-Bukhārī 6614 / Muslim 2652 (the Adam–Moses dialogue on qadar). Article previously had no hadith citations.

- *Is God Just a Projection of Human Psychology?* (god-as-psychological-projection): 877 → 1,189 words (6 min). Added the canonical fitrah hadith (Bukhārī 1359 / Muslim 2658) and Sūrat al-Aʿrāf 7:172 (primordial covenant) — both directly addressing the projection theorist's account of religious universality with an alternative account of the same phenomenon. Article previously had zero citations.

- *Who Bears The Burden of Proof?* (burden-of-proof): 846 → 1,240 words (7 min). Added Sūrat Ibrāhīm 14:10 (the rhetorical "is there doubt about God, the Originator of the heavens and the earth?") and Sūrat Luqmān 31:25 (if you ask them who created the heavens and the earth, they will say: God) — both reframing the question by inverting the assumed default position. Article previously had zero citations.

- *If Nothing Really Matters, Why Does It Feel Like It Should?* (if-nothing-really-matters): 1,217 → 1,423 words (8 min). Added Sūrat al-Muʾminūn 23:115 (did you think We created you in vain?) and Sūrat al-Qiyāmah 75:36 (does the human think he will be left without purpose?) — both posing the meaning question with the same directness modern philosophy has only recently rediscovered. Article previously had zero citations despite running 1,217 words.

All 6 articles now display 6+ min reading time, contain at least one Quran citation block (most have 2+ Quran with hadith where natural), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–4 per article (down from 13–24).

**Topic completion:** Does God Exist? — 12 of 12 articles deep-edited across v2.6.4 + v2.6.5.

## [2.6.4] — April 2026

### Phase 2.4: Does God Exist? deep edit, Session A (6 of 12 articles)

The Does God Exist? topic contains 12 articles covering the classical theistic arguments and questions about the nature of God. The topic was citation-thin: only 2 of 12 articles had any Islamic citations before the pass. Session A covers the first 6 articles (the foundational arguments). Session B will cover the remaining 6 (questions about the nature of God once theism is granted) in the next release.

All 6 articles in this session had pre-existing structural issues from earlier edits (large content blocks injected mid-paragraph with dangling text after closing tags) — repaired during the rewrite.

- *Why Does Anything Exist Rather Than Nothing?* (why-does-anything-exist): 1,097 → 1,330 words (7 min). Added Sūrat al-Ṭūr 52:35–36 (the Quranic posing of the cosmological trilemma: created from nothing, themselves the creators, or by something else?) and Āyat al-Kursī (Sūrat al-Baqarah 2:255) for divine self-subsistence (al-Ḥayy al-Qayyūm). Article previously had zero citations.

- *The Universe Is Absurdly Specific* (fine-tuning-universe): 1,026 → 1,362 words (7 min). Added Sūrat al-Mulk 67:3–4 (the Quran's empirical challenge: "look again — do you see any rifts?") and Sūrat Fuṣṣilat 41:53 (signs in the horizons and within yourselves) framing modern fine-tuning research as the kind of looking the Quran calls for.

- *The God Who Cannot Not Exist* (ontological-argument): 858 → 1,239 words (7 min). Added Sūrat al-Ikhlāṣ 112:1–4 (the four-line Quranic articulation of necessary, indivisible, self-subsisting, unparalleled existence — corresponding directly to the metaphysical features the modal argument identifies). Added Sūrat al-Anbiyāʾ 21:22 (the unicity argument from divine plurality leading to ruin), addressing the modal argument's worry about plural maximally great beings.

- *If Your Brain Is Just Atoms, Can You Trust It?* (argument-from-reason): 735 → 1,177 words (6 min). The shortest in this session; needed the most expansion. Added Sūrat al-Mulk 67:23 (hearing, sight, and hearts as God-given cognitive equipment) and Sūrat al-Isrāʾ 17:36 (the same faculties held to account for proper use). Added Sunan Abī Dāwūd 4403 / al-Tirmidhī 1423 (the hadith establishing intellect as the precondition for moral and religious responsibility — "the pen is lifted from three" hadith).

- *Can Existence Come Out Of Nothing?* (existence-come-out-of-nothing): 871 → 1,259 words (7 min). Added Sūrat al-Ṭūr 52:35 (the same Quranic trilemma framing) and Sūrat al-Anbiyāʾ 21:30 (the heavens and earth as a joined entity that We separated — the Quran's image of the early universe). Article previously had zero citations.

- *Does A Higher Power Exist?* (does-god-exist): 873 → 1,236 words (7 min). Added Sūrat al-Baqarah 2:164 (signs in the alternation of night and day, addressed to those who use intellect — qawm yaʿqilūn) and Sūrat al-Rūm 30:22 (signs in the diversity of human languages and colours — pairing cosmic-scale and human-scale evidence).

All 6 articles now display 6+ min reading time, contain at least 2 Quran citation blocks (one also adds a hadith on intellect), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–3 per article (down from 10–24).

A note on hadith for this topic: hadith citations are less natural for abstract metaphysical arguments (existence, fine-tuning, modal logic) than for practice-and-conduct topics. Where hadith fit (argument-from-reason, on the rational faculty as precondition for accountability) they are included. Where hadith would feel forced, the article relies on Quranic verses directly addressing metaphysical questions — of which there are many.

## [2.6.3] — April 2026

### Phase 2.3: The Problem of Evil deep edit (9 articles)

The largest topic deep-edit so far: 9 articles covering the philosophical and theological responses to suffering, hell, unanswered prayer, and creation. Several articles had pre-existing structural bugs from earlier edits (duplicate paragraphs at the end of bodies, misplaced text blocks injected mid-sentence, dangling text after closing tags) which were repaired during the rewrite.

- *If God Is Good, Why Is There Suffering?* (problem-of-evil): 1,248 → 1,256 words (7 min). Fixed a major structural bug where a 350-word block had been injected mid-sentence between "The problem of evil exists in two forms." and the rest of that sentence. Removed duplicate identical closing paragraph that appeared twice. Added Ṣaḥīḥ al-Bukhārī 5641 on suffering as expiation.

- *Earthquakes, Cancer, and a Good God* (natural-evil): 931 → 1,185 words (6 min). Added Sūrat al-Anbiyāʾ 21:35 (We test you with evil and good as a trial), and Ṣaḥīḥ al-Bukhārī 5660 on illness shedding sins like leaves from a tree. Article previously had zero citations; now grounded in two.

- *But What About The Problem Of Evil?* (problem-of-evil-response): 906 → 1,232 words (7 min). Added Sūrat al-Mulk 67:2 (created death and life to test which of you is best in deed) and the "wonderful is the affair of the believer" hadith from Ṣaḥīḥ Muslim 2999. Article previously had zero citations.

- *Why Would God Send Anyone To Hellfire?* (why-hellfire): 873 → 1,056 words (6 min). Added the mercy-precedes-wrath hadith (Bukhārī 7554, Muslim 2751) and the 100-parts-of-mercy hadith (Muslim 2752) establishing the priority and scope of divine mercy before the question of hell can be properly addressed.

- *If God Listens, Why Doesn't God Respond?* (unanswered-prayer): 870 → 1,105 words (6 min). Converted the prose-quoted "three responses" hadith into a proper citation block (Musnad Aḥmad 11149: God hastens, stores, or averts an equal harm). Added Ṣaḥīḥ Muslim 2735 on the trap of haste in supplication.

- *Why Doesn't God Simply Forgive Everyone?* (universal-salvation): 1,133 → 1,222 words (7 min). Already over the 6-min threshold; primarily citation enrichment + cleanup of 6 contrastive-negation instances and 24 em-dashes. Added Ṣaḥīḥ Muslim 2752 (100 parts of mercy) and Ṣaḥīḥ Muslim 2755 (the symmetry-of-hope-and-fear hadith on the believer and disbeliever's perception of mercy and punishment).

- *Why Did God Create Humanity Knowing How Much We Would Suffer?* (why-create-knowing-suffering): 940 → 1,206 words (7 min). Fixed duplicate-paragraph structural bug at end of body (the khalīfah's-vocation closing appeared twice in slightly different forms). Added Sūrat al-Mulk 67:2 anchoring the testing-purpose framing in the Quran. Strengthened the disclosure on the hidden-treasure hadith's contested chain of transmission.

- *Finite Sins, Infinite Punishment: Is Hell Proportionate?* (finite-sins-infinite-punishment): 723 → 1,143 words (6 min). The shortest in the topic at 4 min display. Added Sūrat al-Zalzalah 99:7–8 (atom's weight of good, atom's weight of evil) establishing the granularity of divine accounting. Added Ṣaḥīḥ al-Bukhārī 44 on those who exit hellfire with the smallest measure of good in their hearts, qualifying the popular caricature of unqualified eternal damnation.

- *Suffering and God: The Islamic Account* (suffering-and-god): 1,509 → 1,454 words (8 min). Already 8 min; cleanup pass. Em-dashes reduced from 33 to 5. Six contrastive-negation instances rewritten. Converted the prose-quoted "eyes shed tears" hadith into a proper citation block (Ṣaḥīḥ al-Bukhārī 1303). Added Ṣaḥīḥ al-Bukhārī 5641 on suffering as expiation.

All 9 articles now display 6+ min reading time, contain at least one Quran and one hadith citation block (most have multiple), pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 2–5 per article (down from 8–33).

## [2.6.2] — April 2026

### Phase 2.2: Ethics Without God? deep edit (5 articles)

This topic required substantial citation work: 4 of 5 articles had zero Quran or hadith citations before the pass. The articles deal with secular ethical theory and the moral argument for God's existence, where the Islamic position needs to be visible alongside the philosophical argument.

- *Where Do Moral Facts Live?* (moral-argument-god): 880 → 1,262 words (7 min). Added a section on fitrah and the moral sense with Sūrat al-Shams 91:7–10 (the soul inspired with awareness of its wickedness and piety) and Ṣaḥīḥ Muslim 2553 (righteousness is good character; sin is what wavers in the chest). Added Sūrat al-Naḥl 16:90 anchoring the divine nature theory in the Quran's explicit statement of what God commands and forbids. The article previously had zero citations; it now has three citation blocks and is grounded directly in the Islamic articulation of the moral argument.

- *Can You Ground Ethics Without God?* (ethics-without-god): 821 → 1,291 words (7 min). Added a section on fitrah as the Islamic frame for the secular humanist's appeal to innate compassion, with Sūrat al-Rūm 30:30 on the fitrah of God upon which He created people, and Musnad Aḥmad 17999 (consult your heart; righteousness is what the soul finds peace in). The hadith presents the inner moral compass as a universal capacity, which is exactly what the secular humanist relies on without explicit acknowledgement of its source.

- *Is Morality Just Opinion?* (objective-morality): 816 → 1,205 words (7 min). Added a section on the anthropological evidence for moral universals (in-group prohibition on murder, obligation to care for children, norm of reciprocity, prohibition on theft, expectation of honesty, requirement of justice in distribution of basic goods). Added Sūrat al-Shams 91:7–8 grounding the universal capacity in fiṭrah, and Ṣaḥīḥ Muslim 2553 on the experiential phenomenology of conscience. Article previously had zero citations; now grounded in two.

- *What Ethics & Morality In Irreligion?* (ethics-morality): 693 → 1,356 words (7 min). The shortest in the topic at 4 min display, this article needed the most expansion. Added a section on the genealogy problem (secular ethics inheriting concepts like inherent human dignity from monotheistic intellectual traditions whose theological grounding it has officially removed), a section on fitrah with Sūrat al-Rūm 30:30, and the consult-your-heart hadith from Musnad Aḥmad 17999. Added Sūrat al-Naḥl 16:90 grounding the theistic answer in the Quran's explicit statement.

- *Is Goodness What God Commands, Or Does God Command What Is Good?* (euthyphro-dilemma): 829 → 1,254 words (7 min). Expanded the Ashʿarite/Muʿtazilite section with the names of the major Ashʿarite contributors (al-Ashʿarī, al-Bāqillānī, al-Juwaynī, al-Ghazālī). Added Ṣaḥīḥ Muslim 2577 (the hadith qudsī "I have forbidden injustice on Myself") which forecloses the dilemma's first answer at the level of the tradition's own most explicit text. Added Sūrat al-Nisāʾ 4:135 on standing firm for justice even against oneself, supporting the claim that Quranic moral epistemology relies on the believer's capacity to recognise justice independently.

All 5 articles now display 7 min reading time, contain at least one Quran and one hadith citation, pass the banned-word audit, pass the contrastive-negation audit, and have em-dash counts of 1–3 per article (down from 11–19). Pre-existing HTML structure issues in three of the articles (dangling sentence fragments after closing `</p>` tags, unmatched paragraph tags) were repaired during the rewrite.

## [2.6.1] — April 2026

### Phase 2.1: Divine Justice & Fairness deep edit (5 articles)

Topic-level deep edit applied with the same standards as Phase 1's Islamic Practice & Ritual benchmark: 6+ min reading time minimum, anti-AI compliance (no banned vocabulary, no contrastive negations), em-dash counts reduced from 16–28 to 4–5 per article, citation work where appropriate.

- *Why Would God Need To Be Worshipped?* (why-does-god-need-compelled-worship): 788 → 1,375 words (7 min). Added a section on the contrast with pagan theologies (Greek, Roman, Mesopotamian, pre-Islamic Arabian) where gods genuinely needed sacrifice, with Sūrat al-Ḥajj 22:37 ("their meat does not reach God, nor their blood, but what reaches Him is the God-consciousness from you") as the Quran's own response to that frame. Introduced al-Ṣamad as the technical Arabic term for self-sufficiency. Identified ʿujb (self-amazement, the inflated self-regard that ends in collapse) as the classical Islamic identification of the same psychological pattern modern psychology calls narcissistic vulnerability.

- *If God Answers Prayer, Why Can't You Demonstrate It?* (does-god-answer-prayer): 1,382 → 1,337 words (7 min). Already over the 6-min threshold; cleanup-only pass. Em-dashes reduced from 28 to 4. Three contrastive negations rewritten. The Prophet's hadith on hasty supplication (Ṣaḥīḥ Muslim 2735) converted from prose quotation to proper hadith-citation block. Tightened the prose throughout.

- *If God Doesn't Need Worship, Why Does the Quran Demand It?* (why-does-god-need-worship): 835 → 1,196 words (6 min). Added a section on al-Ghazālī's treatment of why ritual takes its specific bodily-postural form (Iḥyāʾ ʿulūm al-dīn), connecting the prescribed actions to the architecture of the human creature whose consciousness is shaped by repeated bodily action. Added the "smile is charity" hadith (Sunan al-Tirmidhī 1956) showing the breadth of ʿibādah as a category. Added Sūrat Fāṭir 35:15 (you are the ones in need of God) as a paired Quran citation.

- *If God Rewards Faith and Punishes Doubt, Isn't That Just a Loyalty Test?* (god-rewards-faith-punishes-doubt): 971 → 1,297 words (7 min). Fixed pre-existing HTML structure issues (missing closing tags, dangling sentence fragments at the end of the body). Added Sūrat al-Baqarah 2:170 explicitly rejecting taqlīd of inherited belief without independent examination. Expanded the section on Quranic emphasis on reflection (a-fa-lā yaʿqilūn / a-fa-lā yatadabbarūn / a-fa-lā yatafakkarūn / la-ʿallakum taʿqilūn). Added discussion of the category of ahl al-fatrah (people of the gap) covering those outside the reach of clear prophetic communication.

- *Why Would God Create Enemies?* (why-would-god-create-enemies): 1,479 → 1,581 words (8 min). Already over the 6-min threshold; primarily a cleanup pass. Em-dashes reduced from 24 to 5. Four contrastive negations rewritten. Tightened the closing section on tawḥīd as the organising principle that answers the various challenges together.

## [2.6.0] — April 2026

### Phase 1 cleanup + Islamic Practice & Ritual deep edit

A comprehensive audit of all 123 articles identified the following:
- 84% (103) under 6 min reading time, target is 6–15 min
- 22 articles with banned AI vocabulary (40+ word list from anti-AI style guide)
- 49 articles with 75 contrastive-negation instances detected
- 11 Islamic-topic articles missing both Quran and hadith citations
- 2,081 em-dashes across the corpus (avg 17 per article), heaviest single article had 35

**Mechanical cleanup applied to all 123 articles** (safe, regex-based, no editorial judgement required):

29 banned-word swaps applied via context-aware replacement map (e.g., adaptive→flexible, testament→evidence, navigate→work through, transformative→profound, robust→sturdy, realm→domain, intuitive→familiar). All banned-word hits across the corpus cleared.

15 contrastive-negation rewrites applied for the safest pattern variants only ("It is not X. It is Y" / "It's not X. It's Y" / "This is not X. This is Y" — patterns where the subject pronoun is repeated explicitly on both sides, eliminating antecedent ambiguity). The transformation drops the negated frame entirely and keeps only the positive claim, per the principle that the reader does not need to be told what something is not before learning what it is.

281 deeper subject-based contrastive negations ("[noun phrase] is not X. It is Y") were attempted as a mechanical pass and rolled back when sample-checking revealed antecedent-merging bugs: in some cases the second-sentence "It" referred to a different antecedent than the negated subject, and mechanical merging produced semantic nonsense. These 281 instances are flagged for editorial deep-edit work in the topic-by-topic passes that follow, where the antecedent of each "It" can be resolved by a human reading the context.

2 manual fixes applied for cases where the multi-word subject was unambiguous: big-bang-creation ("is not merely scientifically controversial. It is philosophically baffling" → "is philosophically baffling") and reading-the-quran-for-the-first-time ("It is not a philosophical treatise. It is something else" → "It is something else").

**Deep edit on Islamic Practice & Ritual (6 articles)** as the tone reference for subsequent topic passes:

- *Why Do Muslims Pray in Arabic if God Understands All Languages?* (why-arabic-prayer): 732 → 1,211 words. Added Sūrat Qāf 50:16 on God's nearness in private supplication, Sūrat Yūsuf 12:2 on the Arabic of revelation, and a section addressing the "minority of native speakers" objection with the historical pattern of progressive understanding across non-Arab Muslim communities. Bilāl ibn Rabāḥ included as the canonical example of accented Arabic recitation defended by the Prophet.

- *Why Does Islam Have So Many Rules About Trivial Things?* (islam-too-many-rules): 722 → 1,109 words. Added the five-category framework (farḍ / mustaḥabb / mubāḥ / makrūh / ḥarām), the maqāṣid al-sharīʿah doctrine with al-Ghazālī's five protected objectives, Sūrat al-Baqarah 2:185 on God wanting ease, and Ṣaḥīḥ al-Bukhārī 39 on religion being ease.

- *Is Circling the Kaaba and Kissing the Black Stone Just Idol Worship?* (kaaba-idol-worship): 741 → 1,183 words. Added Sūrat al-Baqarah 2:115 (wherever you turn, there is the face of God) and Sūrat al-Ḥajj 22:26 (Ibrāhīm's commission to purify the house from any associate). Added Ṣaḥīḥ al-Bukhārī 4287 on the Prophet's destruction of 360 idols at the conquest of Mecca with the verse "the truth has come and falsehood has vanished." Closed with a section on shirk being the foundational prohibition that frames all of Islamic theology, making the idol-worship accusation contradict the religion's own internal logic. The article now has both Quran and hadith citations (was missing Quran before).

- *Does Islam Say Mental Illness Is Caused by Jinn?* (islam-jinn-mental-illness): 631 → 1,089 words. Added a section on the medieval Islamic psychiatric hospitals (the bīmāristāns of Baghdad, Cairo, Damascus), al-Rāzī's clinical writings on melancholia and epilepsy, and the legal category of junūn with the supporting hadith from Sunan Abū Dāwūd 4403 (the pen is lifted from three: the sleeper, the child, the insane).

- *What Is Ramadan Actually For?* (ramadan-fasting-purpose): 608 → 1,151 words. Converted the prose-quoted "false speech" hadith into a proper hadith-citation block (Ṣaḥīḥ al-Bukhārī 1903). Added the four spiritual functions of fasting (taqwā, ṣabr, shukr, muwāsāh) with their specific mechanisms, a section on Laylat al-Qadr with Sūrat al-Qadr 97:1–3, the formal exemption structure with Sūrat al-Baqarah 2:184, and the communal dimension. The article now has both Quran and hadith citations (was missing hadith before).

- *Does Islam Really Believe in the Evil Eye and Magic?* (evil-eye-islamic-view): 707 → 1,144 words. Added the protective practices section (al-Muʿawwidhatān, the verbal redirection of mā shāʾa Allāh), the Prophet's documented case with Sahl ibn Ḥunayf, the contemporary parallel with placebo / psychosomatic / social-attention research, and Ibn Qayyim al-Jawziyyah's framing in Zād al-Maʿād pairing affirmation of the phenomenon with the insistence that medical inquiry must continue alongside spiritual remedies.

All 6 articles now display 6+ minutes reading time, contain both Quran and hadith citation blocks (where doctrinally appropriate), pass the banned-word audit (40+ word list), pass the contrastive-negation audit, and have em-dash counts reduced from 11–19 per article to 3–4 per article.

## [2.5.1] — April 2026

### Editorial: Logic Over Faith critique coverage (3 new articles + 3 expansions)

A review of a "Logic Over Faith" YouTube video and accompanying comment identified 16 critique points plus a "cult" charge. Coverage check against the existing 120 articles found 11 directly covered, 3 partially, and 3 actual gaps. This update closes the gaps and strengthens the partial-coverage articles.

**Three new articles** (batch-006.json, +3 articles, total 123):

- **"How Many Angels Are There? Material Logic and the Unseen"** (821 words, Islamic Practice & Ritual). Responds to the "16 billion recording angels is logistically absurd" critique. Frames the response around the category error of imposing material-spatial constraints on metaphysical entities, brings in ghayb as the relevant epistemic category, and notes that counterintuitive ontology is the rule rather than the exception when the questions get serious (quantum entanglement, dark matter, mathematical objects).

- **"Is the Hijab About Male Control, or Divine Command?"** (896 words, Rights & Freedom). Responds to the genetic-fallacy critique that hijab is patriarchal control wearing religious clothing. Names the genetic fallacy explicitly, walks through Sūrat al-Nūr 24:30–31 (men addressed first), introduces ḥayāʾ and ʿiffah as cross-gender ethics, and separates the rule itself from its abuse by patriarchal cultures.

- **"Does God Need Our Prayers?"** (932 words, Islamic Practice & Ritual). Responds to the "five daily prayers as servile worship of an insecure deity" critique. Frames the response around the category error at the centre of the analogy (citing Sūrat Fāṭir 35:15), explains what ṣalāh actually does for the worshipper rather than for God, walks through the five-time rhythm and what each prayer interrupts, and notes how secular wellness literature has been independently rediscovering the case for structured spiritual practice.

**Three article expansions:**

- **"The Quran as Literary Argument"** — added "The 'iʿjāz disappears in translation' objection" section (~400 words) addressing the claim that literary inimitability should survive translation. Explains why language-bound properties cannot survive translation by definition (Homer in English paperback, Shakespeare in Mandarin), and notes that the original challenge concerned Arabic prose addressed to Arabs and judged by their own poetic standards. References al-Walīd ibn al-Mughīrah's documented response.

- **"What Does Islam Say Happens After Death?"** — added two sections: "The 'desert man's fantasy' objection" (~280 words) addressing the cultural-resonance critique with the genetic fallacy and the qudsī hadith on paradise transcending imagination, and "The wine question" (~250 words) explaining the ʿilla framework that resolves the apparent contradiction between earthly prohibition and afterlife reward (Sūrat al-Wāqiʿah 56:19).

- **"Women, God, and Islamic Law"** — replaced the brief testimony paragraph with a four-paragraph expanded section (~360 words). Adds the Sūrat al-Baqarah 2:282 citation block, explains the verse's specific commercial-debt context (āyat al-mudāyanah), names al-Ṭabarī and al-Qurṭubī's commentary on the seventh-century social-context reading, and details how classical jurisprudence (including the Hanafi school) accepted women's testimony in many domains without the 2:282 ratio.

All new content was drafted under the anti-AI writing style: no banned vocabulary, no contrastive negation constructions ("not X, but Y" / "this is not… it is…"), em-dashes used sparingly, sentence-case headers, Arabic terms with both translation and transliteration. The new articles were audited against a banned-word list of 40+ AI-overrepresented terms before commit.

The pre-existing prose of the three expanded articles was left untouched. One pre-existing usage of "realm" was caught by the audit in the after-death article and was deliberately left in place — scope discipline calls for new content compliance, not retrospective rewriting of previously-shipped prose.

`manifest.json` updated: total_articles 120 → 123, batch-006 entry added with checksum.

### Day 5 SEO/AEO implementation — Polish + Rank Math/Abstract Box coordination

**Item 18 — Conditional `twitter:card` type**
The OG/Twitter meta block now declares `summary_large_image` only when the page actually has a per-post hero image. Pages without a featured image (using only the sitewide `screenshot.png` fallback) declare the small-thumbnail `summary` card instead, so Twitter doesn't render an awkwardly-stretched logo as a hero banner.

**Item 19 — Title separator + Rank Math yield**
- Internal title separator changed from `—` (em-dash) to `|` (pipe), matching the standard Rank Math global setting.
- `ce_custom_title` now yields entirely to Rank Math when active. Both filters running on `document_title_parts` at default priority 10 produced non-deterministic ordering; explicit detection via `class_exists( 'RankMath' )` removes the conflict. Theme's filter remains active as a fallback for sites without Rank Math.

**Item 21 — Demote duplicate H2 in Q&A archive empty state**
The fallback `<h2>No published answers yet</h2>` block in `archive-ce_question.php` shared its heading level with the per-question `<h2 class="qa-title">` items in the populated state. Demoted to `<h3>` for clean document outline. Updated the `.qa-empty h2` CSS selector to `.qa-empty h3` to preserve the styling.

**Item 22 — `aria-describedby` on glossary tooltip auto-links**
Glossary auto-linker (`inc/ce-glossary.php`) now emits a visually-hidden `<span>` containing the term's definition alongside each link, with `aria-describedby` on the anchor pointing to it. Sighted users continue to see the JS-driven tooltip via `data-definition` (unchanged); screen-reader and keyboard users now get the same context via standard ARIA. A counter in the closure produces unique IDs (`ce-gloss-{slug}-{n}`) for multiple occurrences of the same term in a single content pass. Same treatment applied to the `[glossary]` shortcode renderer with a `static` counter for cross-invocation uniqueness. New `.ce-glossary-sr-only` utility class in `glossary-tooltip.css` uses the standard inclusive-design clip-rect technique to hide the spans visually while keeping them discoverable by assistive tech.

**Item 24 — Abstract Box plugin schema coordination**
- `abstract_box_schema_type` filter forces the plugin to emit `Article` schema type, matching the theme's Article schema for type consistency.
- `abstract_box_schema_payload` filter injects the theme's configured Person author (from Day 1's `ce_get_author_person_schema()`), replacing the plugin's default which uses only the WP `post_author` display_name without `sameAs`/`jobTitle`/`url`.
- Both filters degrade gracefully when Abstract Box isn't installed.

### Rank Math coordination cleanup (replaces Item 16 — sitemap lastmod)

Three coordination changes ensure the theme cooperates cleanly with Rank Math instead of competing with it:

**`ce_robots_txt` yields to Rank Math.** When Rank Math is active, the theme returns the unmodified `$output` instead of overwriting with its own `wp-sitemap.xml` declaration. Rank Math has its own admin-managed robots.txt at the correct `sitemap_index.xml` URL. Both filters were running at priority 10, producing non-deterministic ordering — explicit detection removes the conflict. New helper `ce_is_rankmath_active()` centralizes the check (used here and at the sitemap filter and title filter sites).

**Core sitemap filters guarded.** The three filters that enable WordPress core sitemaps (`wp_sitemaps_enabled`, `wp_sitemaps_post_types`, `wp_sitemaps_taxonomies`) are now wrapped in an `if ( ! ce_is_rankmath_active() )` guard. Rank Math's `class-redirect-core-sitemaps.php` intercepts core sitemaps anyway, but registering inert filters wastes cycles on every request. With Rank Math active, filters skip registration entirely. Without Rank Math, behavior is unchanged.

**Theme Article schema skipped when Rank Math is active.** Rank Math's `class-jsonld.php` emits its own `Article`/`BlogPosting`/`NewsArticle` schema on every singular post. The theme's Article schema overlapped directly. Now skipped when Rank Math is active — Rank Math owns per-article schema, the theme owns sitewide schema (WebSite, Organization, BreadcrumbList, FAQPage, TOC), and there's no overlap. Without Rank Math, the theme's Article schema fills the gap as before.

### Day 4 SEO/AEO implementation — Schema completeness, image sizing, TOC

**Item 8 — Semantic-entity fields on Article schema**
The Article schema in `inc/ce-seo.php` now carries a richer set of properties that help search engines understand and rank the content:

- `keywords` — assembled from the article's `ce_topic` taxonomy and any post tags, with empty values filtered and duplicates removed
- `isAccessibleForFree: true` — confirms the content is open access, a ranking signal for inclusive search
- `accessMode: ["textual", "visual"]` — declares the content can be consumed via reading and viewing
- `accessibilityFeature: ["readingOrder", "structuralNavigation", "tableOfContents", "alternativeText"]` — accessibility metadata used by reader-mode rendering and assistive contexts
- `timeRequired` — ISO 8601 duration (`PT{n}M`) computed from the same 200-wpm reading speed used by the visible reading-time UI

**Item 9 — `WebPage.primaryImageOfPage` and tightened `inLanguage` linkage**
The `mainEntityOfPage` block on Article schema is now a fuller WebPage object: `@type`, `@id`, explicit `url`, and `inLanguage`. When the article has a featured image, `primaryImageOfPage` is added as a proper ImageObject, giving search engines a clear chain Article → WebPage → primaryImageOfPage that strengthens page-image association for Discover and image search.

**Item 10 — Tighter meta descriptions**
- `wp_trim_words` reduced from 30 to 25 (closer match to Google's 155-160 char snippet limit).
- New helper `ce_trim_meta_description( $text, 160 )` enforces a hard 160-character ceiling at the last word boundary, with mb-string handling so Arabic and UTF-8 content count correctly.
- The ellipsis (`…`) is reserved 1 char so the visible output never exceeds 160 even with the ellipsis appended.
- Trailing punctuation (`,;:.-`) is stripped before the ellipsis so cuts don't produce awkward "lorem ipsum, …" artefacts.
- Applied to all six page-type branches in `ce_meta_description()` (single article, post-type archive, taxonomy, front page, search, page). Tested against five edge cases including short pass-through, long truncation, exact-at-limit, word boundaries, and Arabic UTF-8.

**Item 20 — Table-of-contents schema upgraded**
The existing `ItemList` schema for the article TOC is preserved (Google's documented format), and a parallel `SiteNavigationElement[]` schema is now emitted alongside it. Bing's deep-link parser prefers `SiteNavigationElement` for in-article navigation, so the two schemas together broaden answer-engine coverage without conflict. Both schemas only emit when 2+ H2 headings exist. The visible `<nav>` element gained `role="doc-toc"` for proper landmark semantics. JSON output uses the same `JSON_HEX_TAG` hardening as Day 2's QAPage block.

**Item 23 — Dedicated 1200×630 OG share image size registered**
- `add_image_size( 'og-share', 1200, 630, true )` registered in `ce_theme_setup()`. The hard crop preserves the 1200×630 aspect ratio across image shapes by cropping rather than letterboxing.
- New helper `ce_get_share_image_url()` prefers `og-share` and falls back to `large` for media uploaded before the new size existed.
- All four call sites in `inc/ce-seo.php` (OG image meta, Twitter image meta, Article schema image, primaryImageOfPage) now use the helper.
- For sites with existing media, running a regenerate-thumbnails plugin will back-fill the new size; until then the fallback to `large` keeps OG cards working without disruption.

### Day 3 SEO/AEO implementation — Content depth across landing surfaces

**Item 6 — Article archive intro (222 words)**
Added an `<aside class="archive-intro-context">` between the hero and the topic filter on `/articles/`. Four paragraphs covering what the archive contains, the methodology of stating the strongest objection first, the eleven-topic structure, and the audience (the honest inquirer rather than the already-convinced). Constrained to a 720px reading column with serif body type for editorial tone consistency.

**Item 7 — Front-page mission section (646 words)**
Added a `<section class="home-mission">` between the quick-access cards and the article grid on the homepage. Structured as H2 + lead paragraph + four H3 sub-sections (premise, method, what the work covers, who this is for) + tone note + CTA link to /articles/. Uses Playfair Display for headings, Cormorant Garamond for prose, accent-colored CTA. The lead paragraph is italicised at 1.25rem to function as both editorial framing and visual hook.

**Item 13 — Heading hierarchy fix in `archive-ce_article.php`**
Promoted the topic-section title from `<span class="ts-name">` to `<h2 class="ts-name">`. The archive previously jumped from H1 directly to H3 inside subcategory groups, breaking the document outline. With the H2 in place, the hierarchy now reads correctly: H1 (page title) → H2 (topic section) → H3 (subcategory). Added `margin: 0; line-height: 1.2;` to `.ts-name` CSS to neutralise the browser's default H2 spacing and font-size, keeping the visual treatment unchanged.

**Item 14 — Q&A archive intro (188 words)**
Added an `<aside class="qa-archive-intro">` between the Q&A hero and the question list. Four paragraphs covering how the surface works (curated rather than every-question-published), the editorial process (review before publishing, overlap with existing articles redirected), response time, and a pointer to the topic browser. CSS uses the same 720px reading column treatment as the article archive intro for consistency.

**Item 15 — Editorial intros for Glossary, FAQ, and Ask a Question pages (~180-200 words each)**
Added `<aside class="page-intro-context">` blocks to all three landing pages. The glossary intro (179 words) explains why the eighty-four terms include Arabic originals alongside transliterations, and how the long-form definitions situate terms within the conversations where they do real work. The FAQ intro (182 words) covers the three editorial principles (honesty, autonomy, accountability) and points readers to the right surfaces for substantive vs. structural questions. The Ask a Question intro (203 words) covers the response timeline, what gets answered privately vs. publicly vs. turned into articles, and how to submit useful questions.

A shared `.page-intro-context` / `.page-intro-inner` CSS rule serves all three pages — same 720px reading column treatment as the Q&A archive intro for visual consistency across the site.

### Day 2 SEO/AEO implementation — Q&A schema + FAQ + Entities

**Item 5 — `QAPage` schema in `single-ce_question.php`**
Each published Q&A page now emits a JSON-LD QAPage block with `mainEntity` (Question), `acceptedAnswer` (Answer), and proper author attribution. Schema is gated by the `ce_qstatus = 'published'` taxonomy state, matching the visibility gate in `inc/ce-question-cpt.php` — pending or in-review questions don't leak schema. The Answer's author uses the configured Person from the Identity tab (Day 1) when available, falling back to the Organization. Output uses `JSON_HEX_TAG` and friends, so the JSON is safe inside the `<script>` tag even when questions or answers contain quotes or angle brackets.

Also fixed during this work: an unescaped `human_time_diff` output in the Q&A footer, and inconsistency between the schema-captured answer (which ran the `the_content` filter) and the visible answer (which used raw `get_the_content()` for the empty-check) — both paths now use the same filter chain.

**Item 11 — FAQ items meta box + FAQPage schema**
New module `inc/ce-aeo.php` provides a "FAQ Items (FAQPage schema)" meta box on `ce_article` and `post` edit screens with repeatable Q&A rows. Vanilla JS handles add/remove (no jQuery dependency), with the constraint that the last remaining row clears rather than disappears so editors always have an editable slot. Saves to `_ce_faq_items` post meta as an array, dropping any incomplete rows server-side. The FAQPage JSON-LD is appended to the article's @graph in `inc/ce-seo.php` only when at least one valid Q/A pair exists.

**Item 12 — AEO Entities meta box**
Same module provides an "AEO Entities (about & mentions)" meta box with two comma-separated text fields. Stores `_ce_about` and `_ce_mentions` post meta. The Article schema in `inc/ce-seo.php` now reads these via `ce_aeo_parse_entities()` (which trims whitespace, deduplicates, and skips empty entries) and emits them as `about` and `mentions` arrays of schema.org `Thing` objects, helping search engines disambiguate the article's subject matter and connect it to entities in their knowledge graph.

Both meta boxes follow the standard nonce + capability + DOING_AUTOSAVE checks. Both delete their post meta when emptied so the database stays clean rather than accumulating empty arrays.

### Day 1 SEO/AEO implementation — Author identity end-to-end

**Item 1 — New "Author & Identity" admin tab in `inc/ce-theme-options.php`**
A new tab (placed between General and Colors) collects all author/organization metadata in one place. Fields cover the author Person (name, jobTitle, bio, profile URL), author social profiles for the schema `sameAs` array (Twitter/X, YouTube, GitHub, LinkedIn, plus a free-form "other URLs" textarea for Wikipedia entries, Scholar profiles, ORCID, etc.), site-level social and contact (Twitter handle, YouTube channel, Facebook page, contact email), and Organization logo (URL + explicit width/height for Google rich-result eligibility).

**Item 2 — `Person` schema replaces Organization-only authorship in `inc/ce-seo.php`**
Article schema's `author` field is now a Person object when the Identity tab has been populated, with `name`, `url`, `jobTitle`, `description` (300-char-capped), `sameAs` array, and `worksFor` linking to the Organization. Falls back to Organization-as-author when no author name has been configured, preserving compatibility on sites that haven't yet populated the new tab. Implemented via three new helpers: `ce_get_author_person_schema()`, `ce_get_author_same_as_urls()`, `ce_get_organization_schema()`.

**Item 3 — Visible byline in `single-ce_article.php` and `single.php`**
A byline renders directly under the article H1 when an author is configured: "By [Author Name] — [Job Title]". The byline link target is the explicit profile URL if set, otherwise the WordPress author archive (giving Google an internal author-page to crawl). The link uses `rel="author"` and a custom CSS class with hover state. CSS added to `assets/css/templates.css` between the `.article-title` and `.article-meta` rules.

**Item 4 — Extended Organization schema**
The standalone Organization @graph entry (sitewide) and the publisher field of Article schema now both use `ce_get_organization_schema()` as the single source. Adds `logo` as a proper ImageObject with explicit width/height (replacing the previous bare URL), `sameAs` array (assembling site Twitter/YouTube/Facebook), `contactPoint` (with editorial email), and `founder` linking to the Person when configured. Logo dimensions default to 512×512 if the Identity tab hasn't been populated, so existing rich-result eligibility is preserved.

**Item 17 — `twitter:site` and conditional `twitter:creator` meta tags**
The OG/Twitter meta block now emits `<meta name="twitter:site" content="@handle">` when the site Twitter handle is configured. On `ce_article` and `post` singular views, `twitter:creator` is also emitted when the author Twitter URL is set — the URL is regex-parsed to extract the handle (supports both twitter.com and x.com), capped at 15 characters per Twitter's identifier rules.

### Article archive excerpts capped at 120 characters
- Added `ce_excerpt_chars( $post, $limit = 120 )` helper in `functions.php` that truncates at the last word boundary at or below the character limit, with UTF-8-correct length counting (Arabic, em-dashes, curly quotes don't cost extra characters), HTML stripping for the content fallback path, whitespace collapsing, and trailing-punctuation cleanup before the ellipsis.
- Applied to all three render branches in `archive-ce_article.php` (subcategorised topics, "Further Reading" subgroup, ungrouped/legacy branch).
- Replaces the previous mixed approach of nested `wp_trim_words()` calls that could produce excerpts of widely varying length depending on whether the source was the post's stored excerpt or a content fallback.
- The 120-character cap improves visual rhythm on the archive — every card now occupies a predictable amount of vertical space.

**Additional output escaping cleanup**
- `archive-ce_article.php`: 12 unescaped echoes fixed — `$total_pub`, `$tf_link`, `$active`, `$t->count`, `$count`, `$article_counter`, `$mins`, `get_the_title($post)`, `wp_trim_words(...)`, and `$extra_class` all now appropriately escaped via `(int)` cast, `esc_url`, `esc_attr`, or `esc_html` per context.
- `single.php`: `$reading_mins` cast to `(int)`, `number_format($word_count)` wrapped in `esc_html`.
- `single-ce_article.php`: `$reading_mins` and `$rc_mins` cast to `(int)`.

**Additional security**
- `ce_ajax_search`: `$_GET['term']` now uses `wp_unslash()` before `sanitize_text_field()` per WP standards.

**Output escaping cleanup**
- `inc/ce-seo.php`: Open Graph `og:type`, `og:site_name`, `og:locale`, `article:published_time`, and `article:modified_time` now `esc_attr`'d on output.
- `inc/ce-theme-options.php`: `min`/`max`/`step` HTML attributes and admin tab URL now `esc_attr`/`esc_url` on output.
- `inc/ce-engagement.php`: vote widget `$post_id` cast to `(int)`, `$cls_vote` and `$cls` `esc_attr`'d, vote/resonance counts cast to `(int)`. Most-Resonant widget title escaped via `esc_html`.
- `search.php`, `page-journeys.php`: integer counters cast to `(int)`, text outputs wrapped in `esc_html`.

**Additional code quality**
- **Removed dead code**: unused `$ver = '1.0.0'` and empty `// ── ENQUEUE MASONRY + INFINITE SCROLL` section marker in `functions.php` deleted. `ce_enqueue_assets` reorganised to compute `$stylesheet_uri` and `$version` once and reuse, eliminating four duplicate `wp_get_theme()->get('Version')` calls.

**Code quality**
- **Extracted `ce_get_journey_paths()` helper**: the 14-path array was previously inlined in `ce_create_journey_pages()` and the validation logic was duplicated across `ce_save_journey_progress` and `ce_save_quiz_result`. Single source of truth now.
- **Extracted `ce_get_journey_screens(string $path)` helper**: the per-path screen sequence was previously inlined as if/else inside the AJAX handler.
- **Anonymous closure replaced with named function**: `add_action('after_setup_theme', function() { CE_Feed_Redirector::get_instance(); })` → `ce_init_feed_redirector()`. Allows `remove_action()` from plugins, surfaces in stack traces.
- **Most-Resonant widget output**: added `phpcs:ignore` markers on `$args['before_widget']` etc. — these are trusted output from `register_sidebar()` but the markers document the intent for static analysis.

### Glossary (full unification)
- **Single source of truth**: `inc/ce-glossary.php`'s `ce_get_glossary_terms()` is now the only place glossary data lives. The hardcoded duplicate `$terms` array in `page-glossary.php` was deleted; the page now calls the function. Each entry now carries `term`, `arabic`, `def` (short, for tooltips), and `def_long` (rich prose, for the public page) — both fields on every term.
- **31 terms had no public glossary entry**: Tooltips on article auto-links pointed readers to `/glossary/#term-{slug}`, but the slug had no destination — clicking landed on a fragment that did not exist. Drafted long-form prose entries for all 31: `Adha`, `Ahad`, `Ahl al-Fatrah`, `Alaqa`, `Ayn`, `Bismillah`, `Da'if`, `Du'a`, `Hasan`, `Ijtihad`, `Ikhtilaf`, `Isnad`, `Kashf`, `Khawf`, `Mahabbah`, `Maslaha`, `Matn`, `Mutawatir`, `Qiblah`, `Raja'`, `Rijal`, `Ruqya`, `Sahih`, `Shafa'ah`, `Sihr`, `Tabi'un`, `Tafakkur`, `Tahara`, `Taqlid`, `Wudu`, `Zakat al-Fitr`. Each entry follows the established editorial voice — informed, accessible, anchored in the Islamic intellectual tradition.
- **Alphabetical sort**: Previous data had 5 terms out of order (Muhasabah, Sunan, Tawbah) and an entire 26-term block appended without resorting. All 84 terms now sort alphabetically with apostrophes ignored for sort key (so `Da'if` sorts with D, `Raja'` with R, `Shafa'ah` with S).
- **12 legacy entries rewrote** to comply with the contrastive-negation ban applied across the site: `Allah`, `Haram`, `Ibadah`, `Iman`, `Jannah`, `Kufr`, `Ridwan`, `Shariah`, `Shirk`, `Taqwa`, `Tawhid`, `Ummah`. Each rewrite preserves the original meaning while replacing constructions like "not X but Y" with direct, declarative prose.
- **JSON-LD schema enrichment**: The `DefinedTerm` schema markup on `/glossary/` now uses the long-form description rather than the short tooltip, giving search engines richer indexable content per entry.

### Added (Q&A discoverability)
- **`/qa/` was orphaned** with no inbound links from any nav surface. The only link to it lived inside individual question pages as a "Back to Q&A" button — meaning a visitor had to already know the URL to find the archive. Added Q&A link to:
  - **Header main nav** (between Articles and Ask a Question, in the fallback menu)
  - **Footer Navigate column** (between Articles and Ask a Question)
  - **Front-page quick-access cards** (new Reader Q&A card between Top Questions and What's New)
- **Quick-access grid expanded** from 3 to 4 columns at desktop widths, with a 2-column intermediate breakpoint at ≤1024px and the existing 1-column breakpoint at ≤680px. Maintains visual rhythm at all viewport sizes.

### Fixed (Q&A System)
- **Ask a Question form redirected to nowhere after submission**: The handler called `wp_redirect( add_query_arg('sent', '1', get_permalink()) )` from inside `admin-post.php`, where there is no global `$post` — `get_permalink()` returned falsy and the success page was never reached. Users saw a redirect to the home URL or a blank screen instead of the "Question received!" confirmation. Fixed: handler now resolves the return URL via (1) a hidden `ask_return_to` field in the form, (2) `wp_get_referer()`, (3) hard-coded fallback to `/ask-a-question/` — all validated as same-host before redirect via `wp_safe_redirect()`.
- **Submitted questions immediately publicly accessible at `/qa/{slug}/`**: Handler created posts with `post_status = 'publish'` on the assumption that the `ce_qstatus` taxonomy alone gated visibility. It did not — anyone guessing or scraping the slug could read a question (containing potentially personal context) before review. Fixed: `post_status = 'pending'` on submission. Added a `template_redirect` visibility gate that 404s any single `ce_question` page where `ce_qstatus` is not `published`, except for users with `edit_posts` capability. Added a `pre_get_posts` filter that constrains the public archive query at `/qa/` to `ce_qstatus=published` only.
- **`post_status` and `ce_qstatus` workflow now synced automatically**: Previously, an admin had to flip both the WordPress post status AND the editorial workflow taxonomy term to make a question publicly visible. The two-step requirement was undocumented and confusing. Added `set_object_terms` hook: when `ce_qstatus` becomes `published`, `post_status` flips to `publish`; when reverted to any other state (new, review, answered, archived), `post_status` reverts to `pending`. Includes recursion guard.
- **Duplicate admin email on submission**: Both `ce_handle_ask_question()` and `ce_notify_new_question()` (hooked to `wp_insert_post`) sent the same notification, so admin received two emails per submission. Removed the manual `wp_mail()` call from the handler — the `wp_insert_post` hook is the canonical notification path.
- **`wp_die()` validation errors gave hostile UX**: Missing field, bad email, etc. dumped a black-text-on-white WP error page with no way back to the form. Replaced with redirect-back-to-form using `?ask_error={code}` parameters; the form template renders a friendly inline error message and re-populates the user's input so they don't lose what they typed.

### Added (Q&A spam protection & rate limit)
- **Honeypot field** in the Ask a Question form. An invisible `ask_website` text input (CSS-hidden + `tabindex=-1` + `aria-hidden`) is filled by automated bots but never by humans. Submissions with this field non-empty are silently fake-acknowledged and discarded.
- **Per-IP rate limit**: 3 submissions per IP per hour, using the existing `ce_rate_limited()` helper from `inc/ce-engagement.php`. Bots that bypass the honeypot still hit a wall after 3 tries.
- **Minimum question length**: 10 characters, blocking trivial single-word junk submissions.

### Security
- **CSRF on `?ce_force_sync` URL parameter**: The force-sync GET trigger relied on capability check alone (`current_user_can('manage_options')`). An attacker could craft a link such as `https://site.example/wp-admin/?ce_force_sync=1` and an admin clicking it would trigger a 5-minute DB lock and full content sync without consent — DoS vector even though article data ends up unchanged. Fixed: nonce verification added. The URL must now include a valid `_wpnonce` parameter created via `wp_create_nonce( 'ce_force_sync' )`. Capability check retained.
- **`ce_ajax_random` missing nonce verification**: Inconsistent with the rest of the AJAX surface (search, vote, resonance, analytics, progress all enforce `check_ajax_referer`). Low-impact endpoint (returns a random article URL), but a public AJAX endpoint with no nonce can be abused for cache-busting traffic. Fixed: `check_ajax_referer( 'ce_nonce', 'nonce' )` added.

### Fidelity
- **Topic migration map corrected**: `ce_get_topic_migration_map()` mapped the deprecated `'Islamic Beliefs & Practice'` to `'Does God Exist?'`, contradicting the SSOT which establishes `'Islamic Practice & Ritual'` as the correct replacement. The old mapping would silently route any article still using the deprecated name into the broad theological category instead of the ritual-specific one. Corrected to match SSOT § 5. Legacy v2.3.1 retirement names also restored to the map (`Examining the Quran`, `Examining the Sources`, `History & Context`, `The Bigger Picture`) as a safety net for older deployments.
- **N+1 query in Q&A archive sidebar**: The sidebar topic list ran 11 separate `WP_Query` instantiations to count published Q&As per topic. Replaced with a single aggregated SQL query joining `posts`, `postmeta`, `term_relationships`, `term_taxonomy`, and `terms` — counts all topics in one round trip. `get_term_link()` return value now also checked for `WP_Error` before being passed to `esc_url()`.

### Added
- **CE_Feed_Redirector** (`inc/class-ce-feed-redirector.php`): Integrated feed suppression system. Removes feed autodiscovery `<link>` tags from `<head>`, 301-redirects all feed URL formats to their canonical page equivalents, sends `X-Robots-Tag: noindex, nofollow` on any feed response, appends feed `Disallow` rules to `robots.txt` (priority 20, after the CE sitemap rule at priority 10), and excludes feeds from the WordPress core sitemap when no SEO plugin is active. Safe in WP-CLI, cron, admin, and REST API contexts. Prevents redirect loops. Handles query-string feed params, search feeds, author feeds, comment feeds, and CPT feeds.

### Fixed
- **`term_exists` cache miss silently dropping topic assignments**: Both the update and create branches in `ce_sync_article_content()` used `if ( ! is_wp_error( $result ) )` with no fallback after `wp_insert_term()`. On hosts where WordPress's object cache returns a cache miss for a term that already exists mid-request, `wp_insert_term()` returns `WP_Error('term_exists')` — the code treated this as a genuine failure, left `$topic_id = 0`, and silently skipped `wp_set_object_terms()`. Fixed in both branches: when `get_error_code() === 'term_exists'`, `get_error_data('term_exists')` recovers the existing `term_id` and the assignment proceeds. A `WP_DEBUG` log line distinguishes update vs create context.
- **Manual sync button blocked by persistent object cache**: The `bool $force_run = false` parameter and its bypass logic were not consistently carried forward across intermediate releases. The `$_GET['ce_force_sync']` approach present in earlier builds is only reachable via direct URL navigation — the admin button in `ce_manual_content_sync()` called `ce_sync_article_content()` with no arguments, leaving it vulnerable to the same cached-option short-circuit on Redis/Memcached hosts. Fixed: `bool $force_run = false` parameter restored; `ce_manual_content_sync()` passes `true`. The `$_GET` URL path is preserved and merged via `$force_sync = $force_run || $url_force`.
- **`articles-data-5.php` backup reverted to stale topics**: Six articles (`why-arabic-prayer`, `islam-too-many-rules`, `kaaba-idol-worship`, `islam-jinn-mental-illness`, `ramadan-fasting-purpose`, `evil-eye-islamic-view`) had reverted to `'topic' => 'Does God Exist?'` in the backup PHP source. A `build-articles.php` run would have silently regenerated `batch-005.json` with wrong topics, corrupting the next sync. All six corrected to `'Islamic Practice & Ritual'`.
- **Q&A page CSS dropped in 2.4.8**: 339 lines of Q&A styling restored to `assets/css/templates.css` — `archive-ce_question.php` and `single-ce_question.php` were completely unstyled. Full layout grid, hero section, question/answer cards, label pills, empty state, sticky sidebar, topic list, pagination, and single-view styles restored.
- **Q&A topic list order**: Sidebar topics now render in canonical 11-topic order (Does God Exist? first, Revelation & Meaning last) instead of WordPress alphabetical default.
- **Q&A topic links**: Topics with zero published Q&As dimmed to 45% opacity.
- **`manifest.json` version stale**: Version field corrected to match `style.css` on each release.

---

## [2.5.0] — April 2026

### Code Review (full theme audit)

**Security**
- **`main.js` search-results XSS**: `item.title` and `item.excerpt` were inserted into innerHTML without HTML-escaping. The server uses `html_entity_decode()` on these fields before JSON-encoding, so any HTML in a post title or excerpt would render as live markup. Fixed: both fields now pass through `escHtml()` before insertion.
- **`ce-engagement.php` share bar XSS hardening**: pre-escaped `$url` and `$title` once with `esc_url`/`esc_attr`, then reused in JS string literals inside `onclick` handlers. HTML-attribute escaping does not protect against JS-context quote-breakout. Refactored to per-context escaping: `esc_url`/`esc_attr` for HTML attributes, separate `esc_js`/`esc_url` variables for JS string contexts. Eight platforms updated.
- **`ce-question-cpt.php` CSRF in status saver**: the question-status save handler had only a capability check — no nonce. A logged-in editor could be CSRF-tricked into changing a question's editorial state. Fixed: added `wp_nonce_field` to the meta box and `wp_verify_nonce` in the save handler.
- **Vote and resonance now reject non-published, non-article posts**: AJAX handlers only checked that a post existed for the given ID, allowing engagement rows to be seeded for drafts, attachments, pages, and arbitrary CPTs. Added `post_status === 'publish'` and `post_type` allowlist guards.
- **Q&A archive content escaping**: `echo $answer` was outputting raw `get_the_content()` with no `the_content` filter applied. Now runs `apply_filters('the_content', ...)` for proper paragraph wrapping/shortcodes/oEmbed, then `wp_kses_post()` for whitelist-based HTML sanitisation.
- **Quiz handler now validates path against allowlist**: `$primary` was previously stored in user meta with only `sanitize_key()` applied — any string slug-shape would be accepted. Added validation against `ce_get_journey_paths()`. Same allowlist applied to `ce_save_journey_progress`.
- **REQUEST_URI sanitisation**: both call sites in `functions.php` now use `sanitize_text_field(wp_unslash(...))` with `isset()` guards. `wp_redirect` upgraded to `wp_safe_redirect` in legacy redirects.
- **HTTP_USER_AGENT sanitisation**: analytics device-detection now wraps the header in `sanitize_text_field(wp_unslash(...))`.
- **IP detection refactor**: replaced cascaded if/elseif chain with a header allowlist loop that validates each candidate before use, and added a docblock documenting the proxy-trust assumption.
- **Theme options POST handling**: added `wp_unslash()` before sanitisation, an `isset()` guard, and a new `textarea` field-type branch using `sanitize_textarea_field`.
- **Analytics POST handling**: replaced `stripslashes()` with `wp_unslash()` (WP-canonical primitive).
- **Question CPT meta save**: per-field sanitiser map (`sanitize_email` for email, `sanitize_textarea_field` for admin notes, `sanitize_text_field` for short fields) replacing a single `sanitize_text_field` for all four fields.
- **Nonce verification consistency**: `ce_crosslink_save_meta`, `ce_save_question_meta`, and `ce_save_question_status` now `sanitize_text_field(wp_unslash(...))` the nonce input before passing it to `wp_verify_nonce` — cosmetic for nonces (they're alphanumeric) but consistent with WP standards.

## [2.4.9] — April 2026

### Added
- **CE_Feed_Redirector** (initial integration): Feed suppression class first introduced. Removed feed autodiscovery links, 301 redirects, robots.txt rules, noindex headers. All functionality forward-ported and stabilised in v2.5.0.

### Fixed
- Q&A page CSS restored after 2.4.8 regression. Q&A sidebar topic order corrected.

---

## [2.4.7] — April 2026

### Fixed
- **Subcategories still not appearing after v2.4.6**: The orphan detection in v2.4.6 incorrectly included old slugs as "valid", which prevented duplicate cleanup. When the sync renamed an article from old slug → new slug, if a duplicate with the new slug already existed, both survived. Fixed orphan detection to only consider JSON slugs as valid — old-slug articles are now properly trashed after rename.
- **Added debug logging**: Enhanced error logging for slug rename detection and orphan cleanup to help diagnose sync issues.

---

## [2.4.6] — April 2026

### Fixed
- **Subcategories not appearing**: The `$subcategories` array in `archive-ce_article.php` groups articles by slug, but when articles were renamed in JSON, the sync created duplicates instead of updating in place. Articles in the database had old slugs that didn't match the subcategory slug lists, so all articles fell through to "Further Reading" instead of appearing in their proper subcategories.
- **`ce_get_slug_rename_map()` missing**: Changelog v2.3.7 claimed this was added, but it was never actually implemented. Now added with `array_search()` lookup — if new slug not found, falls back to old slug, updates in place, and renames `post_name`.
- **Orphan detection not implemented**: Duplicate articles from slug renames were never cleaned up. Added orphan detection after sync loop — any `ce_article` post whose slug is not in JSON (or rename map) is automatically trashed.

---

## [2.4.5] — April 2026

### Fixed
- **`ce_cleanup_deprecated_topics()` missing**: Function was called in sync but never defined, causing fatal error when sync attempted to clean up retired topics.
- **Topic name mismatch**: `ce_ensure_topics_exist()` was creating "Islamic Beliefs & Practice" but JSON articles and archive template expect "Islamic Practice & Ritual". Fixed to use correct name.
- **Retired topics recreated after cleanup**: `ce_ensure_topics_exist()` was recreating retired topics immediately after they were deleted. Removed retired topics from required list.
- **Topic migration not working**: Articles assigned to retired topics were not being migrated because `ce_get_topic_migration_map()` existed but was never called during sync. Added migration logic to both update and create branches.

---

## [2.4.4] — April 2026

### Fixed
- **Category restructure not applying**: Version key `ce_content_sync_2_4_3` was already set when 2.4.3 was first deployed, so the sync never re-ran with the updated batch files. The 6 Islamic Practice & Ritual articles remained in Rights & Freedom. Version bump forces a fresh sync on next admin page load.

---

## [2.4.3] — April 2026

### Added
- **Islamic Practice & Ritual** reinstated as an 11th canonical topic category. Six articles moved from Rights & Freedom: *Why Do Muslims Pray in Arabic*, *Why Does Islam Have So Many Rules*, *Is Circling the Kaaba Idol Worship*, *Does Islam Say Mental Illness Is Caused by Jinn*, *What Is Ramadan Actually For*, *Does Islam Believe in the Evil Eye*. Rights & Freedom drops from 18 to 12 articles and becomes a coherent rights-focused category.

### Changed
- **`archive-ce_article.php`**: Subcategories added for four categories — Science & Evidence (What Science Can and Can't Do / Cosmology & Origins / Mind & Experience), Rights & Freedom (Leaving Islam / Gender, Body & Sexuality / The Harder Accusations), Revelation & Meaning (Does God Speak? / Why Islam? / Questions From Within), and The Quran & Its Sources (existing subcats retained). Islamic Practice & Ritual renders as a flat list (6 articles). All 120 articles verified as renderable.
- **Topic descriptions updated**: Rights & Freedom description reflects its consolidated scope. Islamic Practice & Ritual description added.
- **`ce-content-sync.php`**: Islamic Practice & Ritual added to `ce_ensure_topics_exist()`.
- **`doc/ssot.md`**: Topics table updated to 11 canonical categories.

---

## [2.4.2] — April 2026

### Fixed
- **Manifest checksums broken**: All 5 batch JSON files were updated (31 articles revised in v2.4.1) but `manifest.json` checksums were not regenerated. Loader rejected every batch on checksum verification, preventing sync from running. Checksums recomputed to match deployed files.

---

## [2.4.1] — April 2026

### Enhanced
- **Article argumentation depth — 31 articles updated**: A structured logical reinforcement layer has been added to 31 articles where the underlying argument structure most directly benefits from explicit logical scaffolding. Each addition is written in the voice and register of the surrounding article — no jargon, no labels, no announced principles. The additions work by making the logical shape of the argument impossible to step around: laying out the available options, showing what each one requires, and demonstrating which position is coherent. Articles updated span all major argument categories: cosmological and existence arguments (*Why Does Anything Exist*, *The Universe Had a Beginning*, *Can Existence Come Out of Nothing*, *Does a Higher Power Exist*), fine-tuning (*The Universe Is Absurdly Specific*, *Does the Multiverse Explain Away Fine-Tuning*), consciousness and reason (*The One Thing Neuroscience Cannot Explain*, *If Your Brain Is Just Atoms*), morality (*Where Do Moral Facts Live*, *Can You Ground Ethics Without God*, *Is Morality Just Opinion*, *If Nothing Really Matters*), objections to God (*The Problem of Evil*, *Earthquakes and a Good God*, *Divine Hiddenness*, *The Euthyphro Dilemma*, *Free Will and Predestination*, *God as Psychological Projection*), epistemological objections (*Who Bears the Burden of Proof*, *Is God Just a God of the Gaps*, *Doesn't Evolution Make God Unnecessary*, *What Science Cannot Tell You*), revelation and communication (*Does God Communicate With Humanity*, *What Would Authentic Revelation Look Like*, *If God Sends Prophets Why Do Messages Contradict*), and sociological objections (*Isn't Your Religion an Accident of Birth*, *Why Do Human Beings Believe in God*, *Is God Personal or Just a First Cause*, *If God Rewards Faith and Punishes Doubt*).

---

## [2.4.0] — April 2026

### Fixed
- **Manual sync silently blocking automatic sync**: `ce_manual_content_sync()` (Tools & Sync button) was calling `update_option($version_key)` at the end of its run. This marked the current version as already-synced, so the fixed `ce_sync_article_content()` on `admin_init` saw the key and returned immediately — every deploy since 2.3.4 has done nothing on admin load. Root cause of all "articles not showing" reports.
- **Manual sync had stale, incomplete implementation**: Maintained its own parallel sync loop with an outdated topic migration map (v2.3.1 only, missing v2.3.6 entries), no slug-rename handling, no orphan detection, and a hardcoded `topics_cleaned = 4` counter.

### Changed
- `ce_manual_content_sync()` rewritten to delegate entirely to `ce_sync_article_content()`. It now clears the version key and lock transient, calls the canonical sync function, then reports results from the resulting DB state. One sync implementation, used by both code paths.
- `ce_fallback_sync()` removed — it was only reachable from `ce_manual_content_sync()` and is no longer needed.

---

## [2.3.8] — April 2026

### Fixed
- **`coming-back-after-leaving` invisible on `/articles/`**: The Inner Journey uses subcategory rendering, which only displays articles explicitly listed in `$subcategories` slug arrays. This article (order 100) was not in any of the three subcategory lists — it existed in the DB and had the correct topic but was silently skipped by the renderer and never appeared on the page. Added to the *What Happens Next* subcategory.
- **Stale `$topic_descs` entries in `archive-ce_article.php`**: Retired topic descriptions for `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` were still present. Removed; `Rights & Freedom` description updated to reflect its full scope after the v2.3.6 consolidation.

---

## [2.3.7] — April 2026

### Fixed
- **Retired topics not removed**: `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` persisted in the taxonomy with 0 articles because `ce_cleanup_deprecated_topics()` only knew about the v2.3.1 set. Both are now included and will be deleted on the next sync.
- **Slug rename creating duplicate articles**: Renaming `if-god-answers-prayer-why-cant-you-prove-it` → `does-god-answer-prayer` in the JSON caused the sync to create a new post instead of updating the existing one (lookup by slug failed). Sync now checks `$slug_rename_map` — if the new slug is not found in the DB, it falls back to the old slug, updates in place, and renames `post_name`. No duplicate is created.
- **Orphaned articles not cleaned up**: After a slug rename, the old-slug post remained published. Sync now runs orphan detection after the main loop — any `ce_article` post whose slug is not present in the JSON is automatically moved to Trash. This also catches any articles from the legacy PHP creation system that are no longer in the data set.
- **Articles not recategorised on re-sync**: Articles previously assigned to retired topics were not being moved because `$topic_migration` in the sync loop did not include the v2.3.6 retired topics. Both `Islamic Beliefs & Practice → Does God Exist?` and `Rights, Freedoms & Hard Questions → Rights & Freedom` are now in the migration map.
- **`ce_ensure_topics_exist()` recreating retired topics**: The function was listing `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` in `$required_topics`, causing them to be re-created immediately after cleanup on the same sync run. Both removed from the required list — only the 10 canonical active topics are now registered.

### Changed
- Sync log format extended: now reports `Updated`, `Created`, `Renamed`, `Orphans trashed`, and `Failed` counts separately.
- `ce_sync_set_topic()` and `ce_sync_get_or_create_topic()` extracted as named helper functions (previously inline code duplicated in update and create branches).

---

## [2.3.6] — April 2026

### Added
- **Favicons & Site Icon**: Full favicon set self-hosted in `assets/images/` — `ce-icon.svg`, `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon-96x96.png`, `apple-touch-icon.png`. Declared in `header.php` `<head>`. WordPress admin uses CE icon via `get_site_icon_url` filter in `functions.php`.
- **CE Admin Icon**: Admin menu entry for Theme Options shows CE branded icon (`ce-admin-icon.svg` + PNG variants `ce-admin-icon-20.png`, `ce-admin-icon-40.png`). Injected via `ce_admin_icon_styles()` in `functions.php`.
- **CE Icon in Theme Options title**: Admin page title now renders the `ce-icon.svg` instead of the previous text monogram.

### Changed
- **Category consolidation**: `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` retired. Articles reassigned to `Rights & Freedom`, `Does God Exist?`, `The Problem of Evil`, and other existing categories. Theme now operates on 10 canonical topics.
- **Article slug renamed**: `if-god-answers-prayer-why-cant-you-prove-it` → `does-god-answer-prayer`. Title unchanged. Order 87, topic: Does God Exist?
- **Batch redistribution**: All 5 batches now hold exactly 24 articles each (previously variable). No articles added or removed — purely structural.
- **`archive-ce_article.php`**: `$topic_order` corrected to 10 active categories; stale `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` entries removed.
- **`ce-crosslinks.php`**: `unanswered prayer` slug updated to `does-god-answer-prayer` to match renamed article.
- **`manifest-clean.json`**: Version and batch source fields updated to match current state.
- **`doc/ssot.md`**: Topics table corrected to 10 canonical categories; retired topics removed.

---

## [2.3.5] — April 2026

### Security
- **Removed `inc/articles/diagnose.php`**: Standalone diagnostic script was directly accessible via public URL with no authentication, leaking server paths, checksum values, and article data structure to anyone with the link.

### Added
- **Article Data Diagnostics panel** in Theme Options → Tools & Sync tab: Replaces the removed standalone file with a proper in-admin diagnostic tool, gated by `manage_options` capability. Shows PHP version, directory status, per-batch checksum verification (using the same BOM-strip + CRLF-normalise logic as the loader), articles loaded count, loader error list, and sync key status.

### Changed
- **Article redistributed across batches**: All 5 batches now hold exactly 24 articles each (previously variable: 20/21/35/14/30). No articles added or removed — purely structural.
- **Article slug renamed**: `if-god-answers-prayer-why-cant-you-prove-it` → `does-god-answer-prayer`. Title unchanged. Order 87, topic: Does God Exist?
- **Category consolidation**: `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` retired — articles reassigned to `Rights & Freedom`, `Does God Exist?`, `The Problem of Evil`, and other existing categories. Theme now operates on 10 canonical topics.
- **`archive-ce_article.php`**: `$topic_order` corrected to 10 active categories (removed stale `Islamic Beliefs & Practice` and `Rights, Freedoms & Hard Questions` entries).

### Fixed
- **`manifest-clean.json`**: Version updated from `2.3.3` to `2.3.5`; batch source fields corrected.

---

## [2.3.4] — April 2026

### Fixed
- **Content Sync Never Firing**: `manifest.json` checksums were stale — computed from a different build run than the deployed batch files. All 5 batches failed SHA256 verification on every load, causing `CE_Article_Loader` to return zero articles and `ce_sync_article_content()` to abort silently. Manifest regenerated with checksums matching the deployed files.
- **`build-articles.php` Always Produces Wrong Checksums**: Checksum was computed on the intermediate JSON (before `meta.checksum` was embedded), then `meta.checksum` was added and the file re-encoded — producing a different on-disk payload whose hash never matched the manifest. Fixed: checksum is now computed on the final JSON that is written to disk. `meta.checksum` embedding removed (unused by the loader).
- **Batch Collision in `build-articles.php`**: `articles-data-5.php` and `articles-data-6.php` were both mapped to `'batch' => '005'`. On the next build run the second would overwrite the first and produce a duplicate manifest entry. Fixed: `articles-data-6.php` now maps to `'batch' => '006'`.

### Changed
- `build-articles.php` manifest `version` field now tracks the theme version instead of a hardcoded `2.3.0`.

---

## [2.3.3] — April 2026

### Fixed
- **Topic Migration in Sync**: Added topic migration map to `ce-content-sync.php` — deprecated topic names (`Examining the Quran`, `Examining the Sources`, `History & Context`, `The Bigger Picture`) are now remapped to their current equivalents before syncing, preventing orphaned articles.
- **Topic Migration in Theme Options**: Same migration map added to `ce-theme-options.php` import path for consistency.

### Changed
- `archive-ce_article.php` topic list and descriptions updated to reflect restructured category names from v2.3.1.

---

## [2.3.1] — April 2026

### Changed
- **Category Restructure**: Streamlined 10 topic categories for clearer navigation
  - Merged "Examining the Quran" + "Examining the Sources" → "The Quran & Its Sources"
  - Renamed "History & Context" → "History, Context & Comparison"
  - Renamed "The Bigger Picture" → "Revelation & Meaning"
  - New category: "Divine Justice & Fairness" (9 articles about God's fairness, afterlife, judgment)
  - New category: "Islamic Beliefs & Practice" (12 articles about rituals, practices)
  - Expanded "Rights & Freedom" → "Rights, Freedoms & Hard Questions"
  - Streamlined "Does God Exist?" from 19 to 10 articles (moved practice questions to new categories)
- **File Naming Consistency**: Renamed `articles-data-next.php` to `articles-data-5.php`
- **New Article Added**: "Why Would God Create Enemies? The Vast Universe and Divine Judgment" (Order 120, Category: Divine Justice & Fairness)

### Added
- **Auto-Topic Creation**: Sync now auto-creates topic terms if they don't exist
- **Topic Cleanup**: Sync automatically deletes deprecated topic terms after restructure
- **Backup Archive**: New `articles-data-6.php` in backup folder containing new article

### Fixed
- **Article Content**: All 120 articles now have full HTML content (previously empty)

---

## [2.3.0] — April 2026

### Security
- **JSON Article Storage**: Migrated from PHP data files to JSON format — eliminates code injection risk
  - Old: `inc/articles-data.php` required via `require_once` (executes code)
  - New: `inc/articles/batch-XXX.json` loaded via `file_get_contents()` + `json_decode()` (data only)
  - SHA256 checksums verify file integrity before loading
  - Graceful degradation: failed checksums skip batch rather than crash admin
- **CE_Article_Loader Class**: New secure loader with tamper detection
- **Content Sanitization**: All article content filtered through `wp_kses_post()` before database insert

### Fixed
- **PHP 8.4 Compatibility**: Fixed 5 unescaped apostrophes in `articles-data-5.php` (formerly `articles-data-next.php`) that caused parse errors
- **PHP 8.4 Nullable Parameters**: Added explicit `?int` type declarations to `ce_render_share_bar()`, `ce_render_vote_widget()`, and `ce_render_resonance()` in `ce-engagement.php`
- **Cron Scheduling**: Wrapped `wp_schedule_event()` call in proper `init` hook function to prevent fatal errors when theme files load before WordPress is fully initialized

### Added
- **Q&A System**: New `ce_question` Custom Post Type with ticketing workflow (New → In Review → Answered → Published/Archived)
- **Q&A Admin**: Dashboard widget, custom columns, status taxonomy, email notifications
- **Public Q&A Archive**: `/qa/` page showing published questions with answers
- **Content Sync Safeguards**: Time limit (300s), memory limit (256M), locking to prevent concurrent runs
- **Build Script**: `build-articles.php` to convert PHP → JSON (CLI-only for security)
- **Data Completeness Check**: Sync aborts if JSON files are incomplete (placeholders detected)

### Changed
- **Article Data Structure**: Reorganized from 5 PHP files to `inc/articles/` folder with JSON batches
  - `articles-data.php` → `articles/batch-001.json` (Articles 1-20)
  - `articles-data-2.php` → `articles/batch-002.json` (Articles 21-41)
  - `articles-data-3.php` → `articles/batch-003.json` (Articles 42-76)
  - `articles-data-4.php` → `articles/batch-004.json` (Articles 77-90)
  - `articles-data-5.php` → `articles/batch-005.json` (Articles 91-119)
  - `articles-data-6.php` → `articles/batch-005.json` (Article 120 — added during category restructure)
- **Documentation Structure**: Moved all documentation files to `/doc/` folder:
  - `README.md` → `doc/readme.md` (updated with folder structure reference)
  - `CHANGELOG.md` → `doc/changelog.md` (this file)
  - `UPGRADING.md` → `doc/upgrading.md`
  - `SSOT.md` → `doc/ssot.md`
  - `readme.txt` remains in root for WordPress.org compliance

---

## [2.2.78] — April 2026

### New Articles (17)
- Why Does God Need Worship?
- Isn't Your Religion Just an Accident of Birth?
- Why Do Muslims Pray in Arabic?
- Isn't the Quran Just Recycled Bible Stories?
- Why Does Islam Spread So Fast in Prison?
- If Muhammad Was a Prophet, Why Did He Need a Sword?
- Why Does Islam Have So Many Rules?
- If God Rewards Faith and Punishes Doubt — Loyalty Test?
- Can We Trust That Hadith Actually Go Back to the Prophet?
- The Quran Describes Human Creation Four Ways — Contradiction?
- Is Circling the Kaaba and Kissing the Black Stone Idol Worship?
- Does Islam Say Mental Illness Is Caused by Jinn?
- Did the Moon Actually Split?
- What Is Ramadan Actually For?
- Does Islam Really Believe in the Evil Eye?
- Why Does Islam Treat the Body as Impure?
- Is Islam Just a System of Control Built on Fear?

### Article Expansions (16)
Expanded all articles below 600 words to 700+ words:
- unanswered-prayer, religious-trauma, apostasy-international-law, near-death-experiences
- god-as-psychological-projection, religious-experience-neuroscience, hadith-reliability
- euthyphro-dilemma, finite-sins-infinite-punishment, burden-of-proof
- evolution-explains-design, apostasy-political-history, science-limits
- god-of-gaps, does-god-communicate-with-humanity
- how-do-we-evaluate-competing-claims-to-revelation
- honour-killings-culture-not-islam

### divine-hiddenness: Full Rewrite (340w → 1,108w)
Added fitrah section, hadith qudsi "I was a hidden treasure", Arabic citations, expanded all sections.

### Glossary: 53 → 85 Terms
Added 32 Islamic/Arabic terms: isnad, matn, rijal, sahih, hasan, da'if, mutawatir, ahad, wudu, tahara, ruqya, sihr, tafakkur, kashf, ijtihad, maslaha, taqlid, qiblah, bismillah, du'a, khawf, raja', mahabbah, ayn, alaqa, adha, ahl al-fatrah, tabi'un, zakat al-fitr, shafa'ah, ikhtilaf, and more.

### Crosslinks: 161 → 197 Phrase Mappings
Fixed 18 orphaned crosslink targets. Added crosslinks for all 17 new articles.

### Performance
- Preload uthmani-quran.woff2 + ce-hadith-400.woff2 on front page (LCP fix)
- Inline @font-face for Arabic fonts at wp_head priority 0
- templates.css now excluded from front page (saves 42 KiB unused CSS)
- Cache-Control headers set to max-age=31536000 for fonts/versioned assets
- Removed unused preconnects to fonts.googleapis.com / fonts.gstatic.com
- GTM deferred via script_loader_tag filter
- Fixed forced reflow: heroH cached outside parallax scroll loop

### Accessibility
- Added `<main>` landmark to 9 templates
- Fixed scroll-hint focusable descendants (tabindex=-1)
- Fixed heading order (h3→h2 in quick-access, h4→h3 in footer)
- Fixed 6 contrast failures in footer (tagline, links, headings, bottom bar)
- Added descriptive aria-labels to card-link "Read more" anchors

### SEO
- robots.txt programmatic generation pointing to /wp-sitemap.xml
- WordPress dynamic sitemap enabled with ce_article + ce_topic registered
- Static sitemap.xml replaced with redirect to wp-sitemap.xml
- Fixed 4 non-descriptive "READ MORE" link texts

### Bug Fixes
- ce-crosslinks.php: hadith-authenticity slug corrected (was pointing to non-existent hadith-reliability)
- articles-data-next.php: apostrophe escaping fixed in excerpts
- single.php: inline CSS (5,121 chars) extracted to templates.css
- ce_create_next_articles(): now handles all 8 topic categories (was hardcoded to The Bigger Picture)
- functions.php: ce_remove_unused_preconnects removes parent theme Google Fonts hints

### Unified Crosslink + Tooltip Engine
Rewrote ce-crosslinks.php (428 lines) as a single-pass content filter that handles both internal crosslinks and glossary tooltips.

**Ground rules (hardcoded, always enforced):**
1. Same keyword linked/tooltipped at most ONCE per article
2. NEVER inside heading text h1-h6
3. Crosslink and tooltip NEVER appear in the same paragraph
4. Every article gets at least 3 internal crosslinks
5. Per-post override via meta box in article editor
6. Per-category disable via Theme Options

### Theme Options — Links & Tooltips Tab (8th Tab)
13 configurable fields across two sections:

**Internal Cross-Links:**
- Enable/disable crosslinks globally
- Maximum/minimum crosslinks per article
- Link style and color
- rel="nofollow" toggle
- Disabled categories

**Glossary Tooltips:**
- Enable/disable tooltips globally
- Maximum tooltips per article
- Link style and color
- Show Arabic script toggle
- Trigger method (hover/click)

---

## [2.2.77] — April 2026

### Unified Crosslink + Tooltip Engine
Replaced two separate filters with single-pass unified engine.

### Theme Options — Links & Tooltips Tab
Added 8th tab with 13 configurable fields for crosslinks and tooltips.

---

## [2.2.76] — March 2026

### Amiri Font Removed
Deleted all Amiri font files (Latin-subset only, useless for Arabic).
CE Hadith (Noto Naskh Arabic) is now the sole Arabic font for non-Quranic text.

### Verse End Mark
Front page verse mark now uses ornate brackets rendered by CE Hadith font.

### Theme Options Introduced
New tabbed admin settings page with 7 tabs:
General, Colors, Typography, Quiz & Journeys, Engagement, Analytics, Performance.

---

## [2.2.75] — March 2026

### Uthmani Quran Font Updated
Replaced with KFGQPC HAFS version (608 glyphs).
CE Hadith font added for non-Quranic Arabic text.

---

## [2.2.74] — March 2026

### Layout Fix
Assigned page-journey.php template to parent /journey/ page.
Added theme.json to child theme for proper content sizing.

---

## [2.2.0] — February 2026

### Category Restructure
Replaced previous taxonomy structure with 10 canonical categories.
Automatic migration handled by ce-migration-2-2-0.php.

---

*For full version history, see the git log.*
