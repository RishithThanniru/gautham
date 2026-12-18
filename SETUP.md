# Gautam Enterprises — WordPress setup

Theme version **2.5.0**. Example local URL: `http://gautam-enterprises.local`

## 1. WordPress basics

1. Activate **Gautam Enterprises** under Appearance → Themes.
2. Settings → Permalinks → **Post name** → Save.
3. Settings → Reading → **A static page** → pick your homepage page.
4. Create pages (body can stay **empty** — templates handle layout):
   - **About** — slug `about`
   - **Contact** — slug `contact`
5. After theme updates, visit **Settings → Permalinks → Save** once to refresh brand URL rules (`/brands/honeywell`, etc.).

## 2. Install free plugins

From **Plugins → Add New**, install and activate:

| Plugin | Purpose |
|--------|---------|
| [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/) | Meta titles, sitemaps, Open Graph (replaces theme hardcoded meta) |
| [Fluent Forms](https://wordpress.org/plugins/fluentform/) | Real contact form submissions |
| [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/) | Edit homepage content on the page itself (optional but recommended) |

The theme works without these plugins — it falls back to **Settings → Gautam Site** and a demo contact form.

## 3. Edit site content

### Option A — Settings page (no ACF required)

**Settings → Gautam Site**

- Phone, email, address (footer + about)
- About section heading & body
- Contact section intro
- FAQ items 1–6
- Fluent Form ID (after step 4)

### Option B — Homepage page (requires ACF)

Edit your static homepage in **Pages**. A **Homepage Content** field group appears with the same fields. ACF values override Settings when both are set.

## 4. Contact form (Fluent Forms)

1. Fluent Forms → **Add New Form** → use the simple contact template.
2. Add fields: Name, Email, Phone, Message.
3. Note the form **ID** (in the forms list or URL).
4. Paste the ID in **Settings → Gautam Site → Fluent Form ID** (or ACF on the homepage).
5. Configure email notifications under the form’s **Settings & Integrations**.

Until an ID is set, the theme shows the built-in demo form (client-side only, no email).

## 5. Navigation menu

1. Appearance → **Menus** → create a menu (e.g. “Main”).
2. Add links: Home, About, Projects (`/#projects`), Spaces (`/#spaces`), Contact.
3. Assign to **Primary Menu** location.
4. Do **not** add a separate Brands item — the theme injects the Brands mega menu after “About” automatically.

Brand pages are automatic (no WP Pages needed):

- `/brands/honeywell`
- `/brands/atomberg`
- `/brands/luker`
- `/brands/polycab`
- `/brands/skava`

## 6. SEO (Rank Math)

1. Run the Rank Math setup wizard on the homepage.
2. Set focus keyword, title, and meta description for the front page, About, and Contact.
3. The theme skips its own meta tags when Rank Math is active.
4. FAQ **JSON-LD schema** is still output by the theme on the homepage.
5. Brand pages use theme meta until Rank Math integration is extended for custom routes.

## 7. Team workflow (Git)

This theme folder **is** the Git repository.

```bash
# clone (new machine)
git clone https://github.com/Koushik6692/gautham-enterprises-theme.git gautam-enterprises

# daily work
git pull
git checkout -b feat/my-change
# edit files, test on your Local site
git add .
git commit -m "Describe your change"
git push -u origin feat/my-change
```

- Each developer runs their own **Local** site and database.
- Only **theme files** are in Git — not WordPress core, not `uploads/`, not `wp-config.php`.
- Use branches + pull requests for parallel work.

## 8. Assets (images & videos)

Images are in `assets/images/`. Hero videos may be `.mp4` files or `.asset.json` stubs that fall back to a dev CDN URL (see `inc/helpers.php`).

For production, place real MP4s in:

```
assets/videos/
  atomberg-fan-hero-v3.mp4
  atomberg-home-hero.mp4
  polycab-wires-hero.mp4
  luker-lighting-hero.mp4
  honeywell-switches-hero-v6.mp4
  honeywell-home-hero.mp4
  honeywell-cable-management-hero.mp4
  skava-switches-hero.mp4
  showcase.mp4
```

See `assets/ASSETS-README.txt` for the full file list.
