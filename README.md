# Googlish — a Google-blog style WordPress block theme

![Googlish theme](docs/social-preview.jpg)

A WordPress block theme for technical blogs, styled after Google's blogs and Google Cloud docs. Code that reads well, docs-style callouts, a workflow-style table of contents, and a home page that puts the author first.

**Live example: [cloudblogger.co.in](https://cloudblogger.co.in/)**, a blog on VCF Automation and VCF Operations Orchestrator. It runs on WordPress.com (Business plan).

**New here? Start with the [setup guide](docs/SETUP.md) (theme + plugin, about 30 minutes), then the [writing and customisation guide](docs/GUIDE.md).**

Current version: **2.16.0**. See [CHANGELOG.md](CHANGELOG.md).

## Screenshots

Renders of the theme with sample content.

| Home: author spotlight | Home: featured story and Must read |
| --- | --- |
| ![Author spotlight](docs/screenshots/home.jpg) | ![Featured story](docs/screenshots/home-featured.jpg) |

| Post: header | Post: table of contents, code and right panel |
| --- | --- |
| ![Post header](docs/screenshots/post-top.jpg) | ![Post in light mode](docs/screenshots/post-light.jpg) |

| Dark mode | Phone |
| --- | --- |
| ![Post in dark mode](docs/screenshots/post-dark.jpg) | <img src="docs/screenshots/mobile-home.jpg" width="300" alt="Home page on a phone"> |

## Releases

Every version is built and published automatically by GitHub Actions ([`.github/workflows/release.yml`](.github/workflows/release.yml)):

- On every push and pull request it checks the code (PHP and JavaScript syntax, valid JSON, matching version numbers, a CHANGELOG entry) and builds both zips. You can download them from the run's **Artifacts**.
- On a push to `main` with a new version, it publishes a GitHub Release (`v<version>` for the theme, `googlish-personal-v<version>` for the plugin). The zip is attached, ready to upload to WordPress, and the CHANGELOG section becomes the release notes.

To build locally: `./scripts/build.sh` (writes to `dist/`).

## See it live

The theme runs [cloudblogger.co.in](https://cloudblogger.co.in/). Have a look at:

- [The home page](https://cloudblogger.co.in/): Just in with search, article types and topics, the author strip and recent conversations.
- [A post](https://cloudblogger.co.in/2026/10/27/resolving-typeerror-cannot-find-function-exec-in-orchestrator-9-1-1/): table of contents, code blocks, callouts, right panel, Like and feedback.
- Toggle dark mode with the moon icon in the top bar, and try it on your phone.

## Features

**Home page** (posts first, one list)
- Latest post spotlight: the newest post as a large split card at the top.
- Just in: the posts after it, with numbered pages that swap in place without a reload.
- Beside it: a search box, article types (your categories, with post counts) and your most-used topics (tags), with every other topic one click away under "All topics". Built from your categories and tags automatically. The same panel sits beside category, tag and archive pages. On phones each group is one row you swipe sideways.
- Meet the author, below Just in: photo, bio, live blog stats (posts, views, comments, years), social links and certifications.
- Recent conversations: the latest reader comments, with generated mascot avatars.

**Posts**
- Hero band with breadcrumb, title, standfirst, date, updated date, read time and views, author and Share menu.
- "In this article" table of contents drawn as a workflow, sticky on wide screens, with reading progress.
- Right panel: this post's stats, Share this post, and "Was this helpful?" with Send feedback.
- Image viewer: click any image to see it fitted to the screen, zoom in and out (buttons, wheel, double-click, pinch) and drag around, with previous/next, keyboard and swipe.
- Like button in the theme's style; its count includes existing WordPress.com likes.
- More from the blog: three random posts, different on every view.
- Read mode (book icon in the top bar): just the title with a small image, the text, images and code in one 90%-wide column, a pinned top bar, and reader settings (text size, Sans/Serif/System font, six backgrounds). Switching tears the page off like a sheet from a pad.
- "Post without table of contents" template for short posts.

**Code**
- Header with language label, file name, Copy button; line numbers from 4 lines; "Show all" for long scripts.
- Syntax highlighting with highlight.js (bundled), per-language accent colours, light and dark token colours.
- Language detected automatically, or set it with CSS classes on the Code block: `lang-javascript file-getVmByName.js`, `lang-output`, `no-lines`.
- Code Block Pro blocks are converted to the same style (add class `cb-keep-cbp` to opt out).
- Tabs for "same task, different tools" (like Console / gcloud / API in Google Cloud docs).

**Writing**
- Callouts as block styles on Paragraph and Group: Note, Pro tip, Important, Caution, Warning.
- Patterns: before you begin, what's next, tested on, numbered steps, before and after, video and screenshot frames, code with file name, download from GitHub, standard post outline.

**Everywhere**
- Search engine hygiene: canonical links on archives; noindex on thin pages (date, author, tiny tags), feeds and loop-pagination copies; attachment pages and `?replytocom` links redirected. Off automatically when an SEO plugin is active. See the [setup guide](docs/SETUP.md#search-engines).
- Light and dark modes (follows the system, with a toggle).
- Google Sans Flex and Google Sans Code, bundled.
- Hamburger menu on screens under 1100px.

## Custom blocks (category: Theme)

| Block | What it does |
| --- | --- |
| `cloudblogger/post-stats` | Author, date, updated, read time, views, comments, likes — pick the items |
| `cloudblogger/site-stats` | Blog-wide posts, views, comments, years |
| `cloudblogger/must-read` | Sticky posts then most viewed (`count`, `days`) |
| `cloudblogger/random-posts` | Random post cards, re-picked on every view (`count`, `pool`, `anyAge`) |
| `cloudblogger/recent-comments` | Recent comments as cards with mascots |
| `cloudblogger/share` | Share menu: copy link, LinkedIn, X, WhatsApp, Telegram, Reddit, email |
| `cloudblogger/like` | Like button |
| `cloudblogger/feedback` | "Was this helpful?" with Send feedback |

## Quick start: theme + plugin

Googlish is two pieces:

- **The theme** (`googlish`): layout, design and every feature. You never edit it, you only update it.
- **The Googlish Personal plugin** ([`plugin/googlish-personal`](plugin/googlish-personal)): your name, photo, bio, social links, badges, projects, header and footer, all in one file, [`data/profile.json`](plugin/googlish-personal/data/profile.json).

Everything else comes from your WordPress content: posts, excerpts, featured images, categories, tags, sticky posts, comments and Jetpack stats.

1. Download the ready-made zips from the [latest release](https://github.com/imtrinity94/googlish-wordpress-theme/releases/latest): `googlish-<version>.zip` (theme) and, from the `googlish-personal-v…` release, `googlish-personal-<version>.zip` (plugin).
2. Unzip the plugin, fill in `data/profile.json` with your details, put your photo in `assets/`, and zip the `googlish-personal` folder again.
3. In WordPress, upload and activate the plugin (Plugins → Add New Plugin → Upload), then the theme (Appearance → Themes → Upload → Live Preview → Activate).
4. Check the WordPress settings in the [setup guide](docs/SETUP.md#6-wordpress-settings-to-check-once).

Updates: upload a new theme zip with **Replace current with uploaded**. Your details stay put because they live in the plugin.

On WordPress.com this needs a plan that allows uploading themes and plugins (Business or higher).

The [setup guide](docs/SETUP.md) explains every field in `profile.json` and lists what the theme picks up from WordPress on its own.

## Where feedback and likes are stored

- Yes/No votes: post meta `_cb_fb_yes` / `_cb_fb_no`, shown in a **Helpful** column in the classic Posts list (`/wp-admin/edit.php`).
- Written feedback: a private comment of type `cb_feedback`, held for moderation and never shown on the site (`/wp-admin/edit-comments.php?comment_status=moderated`). Don't approve them; trash them once read.
- Likes from the theme's button: post meta `_cb_likes`, one per visitor per post per day.

## Recommended plugins

- Jetpack (Stats for views and Must read; Likes for the existing like counts). Both are built in on WordPress.com.

## Credits

- Created by **Mayank Goyal** ([@imtrinity94](https://github.com/imtrinity94)).

- Google Sans Flex and Google Sans Code: Google LLC, SIL Open Font License 1.1 (`assets/fonts/OFL.txt`).
- highlight.js 11.12.0: BSD-3-Clause (`assets/vendor/highlight-LICENSE.txt`).

## License

GPLv2 or later.
