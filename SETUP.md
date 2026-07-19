# Sahtu Institutional — Setup Guide

A custom WordPress theme for **Sahtu United Incorporated**. Automatic dark mode
(via `prefers-color-scheme`, no toggle), fully responsive, no page builders.

## 1. Activate the theme
WordPress Admin → **Appearance → Themes** → activate **Sahtu Institutional**.

> This theme is mounted at `wp-content/themes/sahtu-institutional` (see
> `docker-compose.yml`). Run `docker compose up -d` and open http://localhost:8090.

**On activation (or the first wp-admin visit) the theme provisions itself:**
it creates the Home / About Us / Meet Our Team / Newsletter / Contact Us pages
with the right slugs and templates, sets Home as the static front page, creates
the `communiques`, `newsletter`, and `governance-news` categories, and switches
the site to pretty (`/%postname%/`) permalinks so `/about`-style URLs resolve. A fresh clone of this repo therefore works end-to-end after simply
activating the theme and loading wp-admin once — steps 5 and 7 below only
document what gets created and are needed manually only if you delete those
pages/categories.

## 2. Install required plugins
- **Advanced Custom Fields** (Free is enough for most fields; PRO adds the
  Options Page + repeaters. Without ACF the theme still renders with sensible
  defaults.)
- **Contact Form 7** (for the contact page form).

## 3. Menus — Appearance → Menus
- Create **Primary Navigation**, assign to the *Primary* location. Add pages:
  Home, About Us, Meet Our Team, Board of Directors, Newsletter, Contact Us.
- Create **Footer Navigation**, assign to the *Footer* location. Add:
  Privacy Policy, Terms of Service, Annual Report, Careers, Media Kit.

## 4. Site Settings (ACF Options Page)
Fill in the **Site Settings** menu:
- Stats bar numbers, labels, descriptions (× 4).
- Newsletter: boardroom photo, boardroom quote, archived reports (repeater).

## 5. Pages + templates
Create these Pages and assign the matching template (Page Attributes → Template):
| Page          | Template     | Notes                                   |
|---------------|--------------|-----------------------------------------|
| Home          | *(default)*  | Settings → Reading → set as Front Page  |
| About Us      | About Us     | slug `about`                            |
| Meet Our Team | Our Team     | slug `meet-our-team`                    |
| Newsletter    | Newsletter   | slug `newsletter`                       |
| Contact Us    | Contact Us   | slug `contact`                          |

> The header/footer link to `/about`, `/meet-our-team`, `/newsletter`,
> `/contact` — use those slugs (or set a Primary menu to override).

## 6. Team Members (custom post type)
**Team Members → Add New**: set the title (name), fill in *Role*, *Department*
(Executive or Board), *Photo*, *Tags*, and *Short Bio*. Order with **Page
Attributes → Order**. Executive members appear in the Executive Leadership
section; Board members in Board of Directors.

## 7. Categories for posts / communiqués
Create these categories and assign posts accordingly:
- `communiques` — Home page "Official Communiqués" feed.
- `newsletter` (and optionally `newsletter-featured`) — Newsletter featured story.
- `governance-news` — Newsletter "Regional Governance News".

## 8. Contact Form 7
Create a form titled **Contact Form** with: Name, Email, Subject, Message, and a
Send button. The contact template renders it via
`[contact-form-7 id="contact-form" title="Contact Form"]`. If the shortcode is
absent, a helpful placeholder is shown instead.

## Dark mode
No toggle — the theme follows the OS/browser setting. Test in Chrome DevTools →
**Rendering → Emulate CSS media feature `prefers-color-scheme`**.

## File map
- `assets/css/tokens.css` — all design tokens (light + dark).
- `assets/css/*.css` — base + per-surface styles (loaded only where needed).
- `inc/acf-fields.php` — programmatic ACF field groups.
