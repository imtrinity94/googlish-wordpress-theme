# Changelog

All notable changes to this theme. Versions follow [Semantic Versioning](https://semver.org/).
The version lives in three places: `style.css` (Version), `functions.php` (`CB_THEME_VERSION`) and `readme.txt`.

## [2.17.4] - 2026-12-29

### Fixed
- Phones: the CloudBlogger name no longer runs into the menu button. 2.17.3 let the name's box shrink, so on narrow phones with larger text it overlapped the menu. The name now keeps its full width and gets slightly smaller on very narrow screens.
- Phones, read mode: the top bar now holds only the reading controls (name, "Aa", read mode, dark mode). Menu and search come back when read mode is off.
- Phones, read mode: the post title uses the full width, with the cover image full width below it, instead of a narrow title column beside a small thumbnail.

## [2.17.3] - 2026-12-29

### Fixed
- Phones, read mode: the header no longer pushes the page sideways. Read mode adds the "Aa" text-settings button, which made the header wider than the screen. On screens up to 480px the header buttons are now 36px, and the search button steps aside while read mode is on (it comes back when you leave read mode). On screens up to 400px the wordmark is slightly smaller.

## [2.17.2] - 2026-12-07

### Fixed
- Post byline: the author photo, name and Share button now line up on one centre line. The page layout was adding a top margin to the name and the Share button, which pushed them below the photo.

## [2.17.1] - 2026-12-02

### Changed
- "Meet the author": the portrait is now a smaller circle (140–180px wide, 150px on phones) instead of a tall 4:5 card, keeping its gradient ring. The face stays centred in the circle.

## [2.17.0] - 2026-12-02

### Added
- "NEW" pill for links in the top menu (`.cb-new--nav`), in the accent gradient. A soft light sweeps across it three times after the page loads and once each time the link is hovered, then it stays still; no movement for readers who ask their device for reduced motion. It hides itself after its `data-until` date like the other NEW pills. Googlish Personal 1.0.3 adds it to a menu item with `"new_until": "YYYY-MM-DD"` in `nav`.

### Changed
- Bundled Googlish Personal plugin (generic copy) updated to 1.0.3.

## [2.16.3] - 2026-12-02

### Changed
- Read mode: large images were stretched to the full text column (about 1,300px on a laptop), past the size most screenshots are saved at, so they looked zoomed in and soft. They now show at 75% of the column, centred, never wider than 1,100px or than the picture itself, with a soft shadow and rounded corners. Captions are centred under them. Phones still use the full width. Small images keep their own size, and any image still opens full screen with zoom.

## [2.16.2] - 2026-12-02

### Fixed
- Latest post spotlight: the text side was locked to the banner's height and cut off anything taller, so the "Read the post" button was clipped at the bottom. The category pill is no longer shown there (the "Latest post" label replaces it), and the text side can grow instead of cutting off its content.

### Changed
- The side panel beside post lists (search, Article type, Topics) no longer shows the browser's grey scrollbar. It is hidden until you hover the panel, then thin and rounded in the theme's colours.

## [2.16.1] - 2026-12-02

### Fixed
- Home page: only 22px separated the latest post spotlight from "Just in". It now has 40–64px of space below it, depending on screen width.

## [2.16.0] - 2026-12-02

### Added
- Home page opens with a **Latest post spotlight**: only the newest post, as the large split card (banner, "Latest post" label, category, title, excerpt, date, read time, views, Read the post). "Just in" now starts from the second post, so nothing repeats. New pattern `cloudblogger/home-spotlight`.

## [2.15.1] - 2026-12-02

### Changed
- Home page: "Meet the author" is back in its full form (portrait, bio, blog stats, social links, certifications), still below "Just in". With the other sections gone, it no longer competes with the posts. The compact-strip styles stay in the theme: put the author pattern in a group with the class `cb-author-compact` to use them.

## [2.15.0] - 2026-12-02

### Changed
- Home page leads with "Just in" and it is the only list of posts on the page. Removed from the home page: the featured story and the three cards under it (they repeated the newest posts), the Must read carousel, the tools cards and "From the archive" random picks. What remains below Just in: the compact author strip and Recent conversations (now full width, six comments in two columns). "Just in" starts from the newest post and shows 10 per page. The removed sections stay available as patterns.
- Topic chips replaced by a **Topics filter** block (`cloudblogger/topic-filter`) beside "Just in" and on category, tag and archive pages: a search box, "Article type" (the site's categories, with post counts, newest-heavy first) and "Topics" (the 14 most-used tags, set with the `tags` attribute), with every other tag under "All topics". Built from the site's own categories and tags, so new ones appear on their own (the old chips were a fixed list). The current category or tag is highlighted, and "All topics" opens by itself when you're on one of those tags. On phones each group is a single row you swipe sideways, so the posts start near the top.
- The "Explore topics" tag cloud is gone from the home page; its job moved into the Topics filter.

## [2.14.0] - 2026-12-02

### Changed
- Home page: the posts come first. "Meet the author" moved from the top of the page to below "Just in", as a compact strip: small photo, name, role and the social links as icon buttons. The bio, blog stats and badges are no longer on the home page. Works with the Googlish Personal plugin's author block unchanged.
- Post lists ("Just in" on the home page, and category, tag, archive and search pages) use numbered pages again (Newer posts, 1 2 3 … , Explore more articles) instead of the "Load more" button. Clicking a page swaps the list in place without reloading, scrolls to the top of the list, and updates the address so the page can be shared or bookmarked. It doesn't add Back-button steps, because another script on WordPress.com sites reloads the page when Back lands on such an address. The page links are normal links, so search engines and visitors without JavaScript get ordinary pages.

### Removed
- The "Load more" button.

## [2.13.0] - 2026-12-01

### Added
- "NEW" pill for content added to a post that's already published: `<span class="cb-new" data-until="YYYY-MM-DD">NEW</span>`, usually at the end of a heading. It hides itself after the `data-until` date: the server leaves it out of the page, and the browser removes it too in case the page came from a cache. Without `data-until` it stays until removed. Quiet style in the accent colours, light and dark, no animation; hidden when printing.
- The table of contents shows a small pill next to a heading that has one. The heading's link anchor ignores the pill, so `#links` don't change when it expires.

## [2.12.6] - 2026-11-30

### Fixed
- Read mode on desktop: the pinned top bar sat 32px below the top of the screen for every visitor. WordPress defines its admin-bar height even when no admin bar is shown, and the theme used that value. The bar now leaves room only when the admin bar is actually on the page (logged in), and is flush with the top otherwise.
- Read mode: on devices set to reduce motion (for example Windows with "Animation effects" off), switching read mode had no transition at all. These devices now get a calmer version of the tear: the ragged edge appears and the page slides down a little while fading, without tilting or falling.

## [2.12.5] - 2026-11-21

### Fixed
- Read mode: the small featured image beside the title kept the full banner's large corner radius, so on a 96–240px thumbnail it looked like a pill. It now has small corners (8px, 6px on phones) and no shadow.

## [2.12.4] - 2026-11-21

### Fixed
- Read mode on phones, when logged in: the pinned top bar stayed 46px below the top of the screen (the height of the WordPress admin bar), but on phones the admin bar scrolls away with the page. The bar floated with a gap above it, and the title and image showed through and slid underneath it. On screens up to 600px it now pins to the very top.
- Read mode: the top bar is now solid instead of slightly see-through, so text scrolling under it never shows through.

## [2.12.3] - 2026-11-21

### Fixed
- Phones: a long link in a comment (for example a LinkedIn URL in a reply) didn't wrap. It ran past the edge of the screen and made the whole page wider than the phone, so every section looked shifted with empty space beside it. Comment text, links and author names now wrap, and wide images, embeds and code in comments stay inside their card.
- Safety net: the page itself can no longer scroll sideways because of one over-wide element (`overflow-x: clip` on the body, which keeps the pinned top bar working).

## [2.12.2] - 2026-11-20

### Fixed
- Small images placed inside a line of text (avatars, icons, badges) sat on the text baseline, so the text lined up with the bottom of the image instead of its middle. They are now centred on the line.
- A quote's attribution line that starts with a photo (for example a testimonial with the commenter's picture and name) now reads as a byline: a 40px round avatar, centred beside smaller muted text.

## [2.12.1] - 2026-11-20

### Fixed
- Quotes (Quote block) were styled as large pull-quotes (22px), which made longer quoted notes look oversized. They are now a quiet card at reading size with the accent bar on the left, in normal and read mode.
- Read mode: Note, Pro tip, Important, Caution and Warning boxes kept their bright default colours on the paper and night backgrounds. They now take a soft tint of the page, with text in the body colour and the label and icon in a muted tone, for every background.
- Read mode: the title and its image sat right under the top bar. There is now space above them and before the post text.

## [2.12.0] - 2026-11-20

### Changed
- Read mode redesigned: only the top bar, the title with a small version of the featured image beside it, and the post itself (text, images, code). Breadcrumbs, stats, byline, Like, feedback, tags, comments, related posts, subscribe box and footer are hidden.
- Text, images and code now share one column at 90% of the screen, all starting at the same left edge.
- The top bar stays pinned at the top while reading.
- Code in read mode: monospace in a plain rounded box, a shade lighter than the page.

### Added
- Reader settings ("Aa" in the top bar, shown in read mode): text size in five steps, font (Sans, Serif, System) and background (Match light/dark, Paper, White, Sepia, Grey, Night). Saved in the browser and applied before the page draws.

### Fixed
- Code blocks saved as CodeMirror markup (`div.wp-block-code` with `.cm-line` rows) showed as plain unstyled text with no box. They are now turned into normal code blocks with the theme's styling, highlighting and Copy button, in and out of read mode.

## [2.11.0] - 2026-11-20

### Added
- Read mode on posts: a book icon in the top bar, next to the light/dark button.
  - Images, code blocks, tables, videos and tabs widen to 90% of the screen. Large images load a sharper copy to fill the space.
  - Text stays at a comfortable line length (about 70–80 characters), centred, slightly larger.
  - Soft paper colours: warm off-white page, dark grey text, muted links and accents. In dark mode, a dim warm grey.
  - The table of contents, right panel and "More from" cards step aside.
  - Switching on or off tears the old page away like a sheet from a pad (about 0.8 s, once). Skipped for readers who ask their device for reduced motion, and in browsers without page transitions.
  - The choice is remembered for the next post. Esc or the icon leaves read mode. The page keeps your reading position.

## [2.10.0] - 2026-11-20

### Added
- Search engine hygiene (`inc/seo.php`), so Google spends its time on posts instead of copies of them:
  - Canonical links on the home page, categories, tags, author and date archives (and their /page/N/), without query strings. Comment pages (/comment-page-1/) point to the post.
  - "noindex, follow" on date archives, the author archive, categories and tags with fewer than 2 posts, and any page opened with query-loop pagination parameters (`?query-21-page=4`).
  - Feeds send `X-Robots-Tag: noindex, follow`. Feed readers are unaffected.
  - Attachment pages (`/image-42/`, `/feed/?attachment_id=42`) redirect (301) to the post the image belongs to, or to the file.
  - Reply links no longer carry `?replytocom=`. Old `?replytocom=` links redirect to the comment.
  - Jetpack's own sharing buttons are turned off; they were already hidden behind the theme's Share menu and only added `?share=` links for Google to crawl.
- Switches off by itself when Yoast, Rank Math, SEOPress or All in One SEO is active. Filters: `googlish_seo`, `googlish_archive_canonical`, `googlish_noindex`, `googlish_noindex_dates`, `googlish_noindex_author`, `googlish_noindex_term_min_posts`, `googlish_noindex_feeds`, `googlish_redirect_attachments`, `googlish_hide_jetpack_sharing`.

## [2.9.4] - 2026-11-20

### Fixed
- Image viewer: tall images (long diagrams, phone screenshots) were larger than the screen and ran off the bottom. Every image now fits the screen when it opens.

### Added
- Zoom in the image viewer: zoom buttons and a percentage (click it to fit again) in the top bar, mouse wheel or trackpad pinch towards the pointer, double-click or double-tap to zoom in, pinch on phones, and drag to move around a zoomed image. Keyboard: `+`, `-`, `0` to fit, arrow keys to move, Esc to fit and then close. Swiping to the next image still works when the image fits.

## [Tooling] - 2026-11-13

### Added
- GitHub Actions pipeline (`.github/workflows/release.yml`). It checks every push and pull request (PHP and JS syntax, JSON, matching versions, CHANGELOG entry), builds WordPress-ready zips, and publishes a GitHub Release for each new theme or plugin version, with the CHANGELOG section as release notes.
- `scripts/build.sh` to build the same zips locally, and `scripts/release-notes.sh`.

## [2.9.3] - 2026-11-12

### Fixed
- New posts showed no view count for hours. The theme saved "no views yet" from the first moments after publishing for up to an hour, and zero for six hours, and zero counts are hidden. Now no answer or zero is rechecked every 15 minutes, posts from the last week every 30 minutes, and older posts every 6 hours. Counts cached by earlier versions are ignored, so the fix shows straight after updating.

## [Docs] - 2026-11-12

### Added
- `docs/SETUP.md`: step-by-step setup with the theme plus the Googlish Personal plugin, every field in `profile.json`, and what the theme takes from WordPress on its own.
- `plugin/googlish-personal`: the companion plugin (1.0.1) with sample placeholder data, ready to fill in.
- README quick start for theme + plugin.

## [2.9.2] - 2026-11-12

Googlish now renders cloudblogger.co.in exactly, with all personal content in the separate Googlish Personal plugin. Version numbers jump to 2.9.2 so Googlish and the old CloudBlogger releases share one line from here on.

### Added
- Header and footer are now patterns (`cloudblogger/header`, `cloudblogger/footer`) that the template parts load, so a plugin can replace them without editing the theme.
- Portrait card styling for the home author section (`.cb-portrait`).
- Labels use the site's own name: "More from <site name>" after posts and "Search <site name>" in search boxes. Filters: `googlish_related_title`, `googlish_search_placeholder`.

### Changed
- Release zips unpack to a folder named `googlish`, so updates replace the installed theme.

## [2.8.2] - 2026-11-12

### Changed
- Theme author set to Mayank Goyal (style.css, readme.txt, README credits).

## [2.8.1] - 2026-11-12

### Fixed
- Home page, wide screens: when the newest post has no featured image, the featured story collapsed to a thin strip showing only its category label. A soft gradient placeholder now takes the banner's place, so the card shows in full. Post cards without an image get the same placeholder.

## [2.8.0] - 2026-11-12

### Added
- "Load more" for post lists: the home page "Just in" list and category, tag, archive and search pages add the next set of posts in place, without reloading the page (like the "Load more" button on Google's blogs). The page links stay in the HTML for search engines and fall back automatically if loading fails.

## [2.7.14] - 2026-11-07

### Fixed
- Desktop too: images resized in the editor to a width larger than the text column were squashed. They now keep their proportions on every screen size.

## [2.7.13] - 2026-11-07

### Fixed
- Phones and tablets: long unbroken words in posts (package names, file names, URLs) ran off the screen. They now wrap.
- Phones and tablets: images resized in the editor were squashed, because their saved height stayed fixed while the width shrank. They now keep their proportions.

## [2.7.12] - 2026-11-01

### Fixed
- On posts with a Jetpack subscribe box saved inside the post content, the whole article was moved below the Like button and feedback, so "Enjoyed this post?" appeared before the post started. The post text now always comes first.
- Those posts also showed two subscribe boxes. The one inside the post is hidden when Jetpack adds its own after the post.

## [2.7.11] - 2026-11-01

### Fixed
- On posts where Jetpack places the subscribe box inside the post content, the whole article was styled as the subscribe card (gradient background and padding). Only the subscribe box is styled now.

### Changed
- Tables in posts are more compact and wrap long words, so wide comparison tables fit the column.

## [2.7.10] - 2026-11-01

### Fixed
- Between about 900px and 1200px wide, the featured story's title could shrink to nothing. The text card now sizes to its content below 1200px, and the title never shrinks.

### Changed
- Public release named Googlish, with placeholder author details, links and sample tools.
- The X share link only adds a "via" handle when one is set with the `cb_share_x_via` filter.

## [2.7.9] - 2026-11-01

### Fixed
- Jetpack's "Discover more" subscribe box showed with square, unstyled fields when the theme script hadn't tagged it yet. The card style (soft gradient card, pill email field and Subscribe button) now comes from CSS alone.

## [2.7.8] - 2026-11-01

### Changed
- "Leave a Reply" restyled to match the theme: rounded card, soft focus ring, borderless text area, divider above the actions, pill-shaped Comment button. Works with Jetpack's inline comment form and the core form.
- Comment list: comments as rounded cards, replies indented with a guide line, pill-shaped Reply links.

## [2.7.7] - 2026-11-01

### Fixed
- Wide screens showed the menu icon and the links at the same time, making the top bar tall. The menu icon now appears only under 1100px.
- The "In this article" table of contents no longer picks up Jetpack's "Like this:" heading.

## [2.7.6] - 2026-11-01

### Changed
- "More from the blog" at the end of a post is now random on every page view. The page carries a random pool of 18 posts from the whole archive and the browser shows a fresh 3, so it stays random even with WordPress.com page caching. The post being read is never included.
- "From the archive" on the home page uses the same random pool approach (12 posts, 3 shown).
- `cloudblogger/random-posts` block gained `pool` and `anyAge` attributes.

### Fixed
- The three cards under the featured story cut titles off at two lines. They now show the full title.

## [2.7.5] - 2026-11-01

### Changed
- Phones and tablets (under 1100px) get a menu icon instead of the links wrapping onto a second line. The icon matches the search and theme buttons and sits beside them.
- Full-screen menu: large left-aligned links with dividers.

## [2.7.4] - 2026-11-01

### Fixed
- On phones the featured story's text card collapsed under the banner, leaving only a sliver of the category tag.

## [2.7.3] - 2026-11-01

### Added
- The next three posts appear as cards under the featured story on the home page.

### Changed
- "Just in" now starts from the fifth newest post so nothing repeats.

## [2.7.2] - 2026-11-01

### Fixed
- Vimeo embeds saved without an aspect ratio stayed 500px wide. All video embeds now fill the column at 16:9.
- VideoPress, Vimeo and uploaded videos get the same rounded corners as everything else.

## [2.7.1] - 2026-11-01

### Fixed
- White gap between the top bar and the page.

### Changed
- Reading progress bar is thicker (5px) with a rounded end and soft glow.

## [2.7.0] - 2026-11-01

### Added
- Theme's own Like button (`cloudblogger/like`) at the end of each post, replacing Jetpack's unstylable Like iframe. Its count includes existing WordPress.com likes. REST route `cloudblogger/v1/like`.

### Changed
- "Was this helpful?" and Send feedback moved to the right panel on wide screens. Phones and tablets still show them under the post.
- Tighter spacing in the right panel cards.

## [2.1.0 – 2.6.0]

Iterations on the 2.0 redesign, driven by the live site:

- Text wordmark ("CloudBlogger" with ".co.in" in grey) instead of an image logo; authoritative header with larger nav.
- Author block moved to the top of the home page; certifications shown as readable cards.
- Must read: sticky posts first (marked "Pick"), then the most-viewed posts of the last 90 days from Jetpack Stats.
- Sticky posts no longer repeat on every page of a query loop.
- Community section: recent conversations with generated mascot avatars for commenters, beside an Explore topics tag cloud.
- Image viewer: every post image opens enlarged with previous/next, keyboard and swipe, unless it links elsewhere.
- Code: Code Block Pro blocks converted to the theme's code style, per-language colours, stricter language detection, Link and Output labels.
- Google-style shimmer on hover for cards and rows.
- Banners shown at their true 1200×630 ratio everywhere, never cropped.
- Clean post ending: duplicated Jetpack share, like and subscribe pieces hidden or restyled.
- Posts without headings are centred instead of shifting right.
- Author block removed from the end of posts.

## [2.0.0]

Redesign in the style of Google's blogs and Google Cloud docs:

- Bundled Google Sans Flex and Google Sans Code fonts.
- Home page: Meet the author (live stats, social links, certifications), featured story, Must read carousel, Tools I've built, Just in with topic chips, community and archive picks.
- Post page: hero wash with breadcrumb, standfirst, post stats (read time, views, comments, likes), share menu, workflow-style sticky table of contents with reading progress, right panel with post stats.
- Docs-style callouts: Note, Pro tip, Important, Caution, Warning.
- Code blocks with language label, file name, copy button, line numbers and "Show all" for long scripts (highlight.js bundled).
- Code tabs and demo patterns (steps, before and after, video and screenshot frames, download from GitHub, tested on).
- "Was this helpful?" feedback with votes per post and private written feedback.
- Light and dark modes with a toggle.

## [1.0.0]

- First version of the block theme for cloudblogger.co.in.

