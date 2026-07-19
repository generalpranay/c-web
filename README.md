# Sahtu Institutional — WordPress Theme

Custom WordPress theme for **Sahtu United Incorporated**. Institutional serif/sans design system, automatic dark mode (follows the OS `prefers-color-scheme`, no toggle), fully responsive, no page builders.

## Quick start (Docker)

```bash
git clone <this-repo>
cd c-web
docker compose up -d
```

Open http://localhost:8090, run the WordPress installer, then:

1. **Appearance → Themes** → activate **Sahtu Institutional**.
2. Log in to wp-admin once.

That's it. On activation (or the first wp-admin visit) the theme **provisions itself**: it creates the Home, About Us, Meet Our Team, Newsletter, and Contact Us pages with the correct slugs and templates, sets Home as the static front page, creates the `communiques` / `newsletter` / `governance-news` post categories, and switches the site to pretty (`/%postname%/`) permalinks so `/about`-style URLs resolve. Every page of the site works immediately — no manual page creation needed.

> Already have the theme active and just pulled new changes? Load any wp-admin screen once and the provisioning runs automatically. It never overwrites existing pages or categories.

## Pages

| URL | Template | Content source |
|-----|----------|----------------|
| `/` | `front-page.php` | Hero, bento grid, stats bar, communiqués feed |
| `/about` | `page-about.php` | Mission/vision, core values, history |
| `/meet-our-team` | `page-team.php` | Executive + Board from the Team Members CPT |
| `/newsletter` | `page-newsletter.php` | The Sahtu Report — featured story + governance news |
| `/contact` | `page-contact.php` | Contact details + Contact Form 7 form |

All templates render sensible default content until real content is added, so a fresh install never looks broken.

## Optional plugins

The theme works without any plugins, but two unlock the full experience:

- **Advanced Custom Fields** — edit hero text, stats, about/contact content, and team member details from the admin. Field groups are registered in code (`inc/acf-fields.php`); nothing to import.
- **Contact Form 7** — create a form titled **Contact Form** and the contact page renders it automatically.

## Adding content

- **Team Members** (admin menu → Team Members): set name, Role, Department (Executive or Board), Photo, Short Bio. Order via Page Attributes → Order.
- **Communiqués**: publish posts in the `communiques` category — they feed the home page news section.
- **Newsletter**: posts in the `newsletter` category become the featured story; `governance-news` posts fill the news grid.
- **Site Settings** (with ACF Pro): stats bar numbers, boardroom quote, archived reports.

See [SETUP.md](SETUP.md) for the full setup reference.

## Theme structure

```
├── functions.php          # setup, asset enqueueing, CPT, provisioning, helpers
├── front-page.php         # home page
├── page-{about,team,newsletter,contact}.php
├── header.php / footer.php
├── index.php, single.php, archive.php, search.php, 404.php
├── single-sui_team_member.php
├── inc/acf-fields.php     # programmatic ACF field groups
└── assets/
    ├── css/               # tokens, base, per-page styles, custom overrides
    ├── js/                # nav.js (mobile menu), main.js (scroll reveal)
    └── images/            # logo
```

Styling is Tailwind (CDN, configured in `functions.php`) for the home/team/newsletter surfaces, plus a legacy token-based design system (`assets/css/tokens.css`, `base.css`) for the about/contact/blog surfaces. Dark mode is automatic on both.

## Development notes

- Local stack is defined in `docker-compose.yml` (WordPress 6.5 + MariaDB 11, theme bind-mounted at `wp-content/themes/sahtu-institutional`, served on port 8090).
- Content lives in the database, not in git — clones get the page *structure* via provisioning, but posts, team members, and uploads must be recreated (or migrated with a DB export).
- Bump `SUI_VERSION` in `functions.php` when changing CSS/JS to bust browser caches.
