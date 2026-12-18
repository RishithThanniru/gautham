# Gautam Enterprises — Team Setup

**Repo:** https://github.com/Koushik6692/gautham-enterprises-theme.git  
**No Elementor** — custom theme; page builders not required.

## Plugins (install all 3)

| Plugin | Link | Purpose |
|--------|------|---------|
| **Fluent Forms** | https://wordpress.org/plugins/fluentform/ | Contact forms (required) |
| **Rank Math SEO** | https://wordpress.org/plugins/seo-by-rank-math/ | SEO & sitemap |
| **ACF (free)** | https://wordpress.org/plugins/advanced-custom-fields/ | Homepage fields (optional) |

## WordPress setup

1. Activate **Gautam Enterprises** theme  
2. **Settings → Permalinks → Post name → Save**  
3. **Settings → Reading → Static page** → set homepage  
4. Create **About** (`about`) and **Contact** (`contact`) pages — body can be empty  
5. **Appearance → Menus** → Primary Menu (Home, About, Contact — not individual brand links)  
6. **Fluent Forms** → create contact form → **Settings → Gautam Site → Fluent Form ID**

## Editable in WP Admin (no code)

| Content | Where |
|---------|--------|
| Blog posts | **Posts → Add New** |
| Phone, email, address | **Settings → Gautam Site** |
| Homepage about + contact intro + 6 FAQs | **Settings → Gautam Site** (or homepage page with ACF) |
| Contact form | **Fluent Forms** |
| Menu, logo, SEO | **Menus**, **Customize**, **Rank Math** |

## NOT editable in admin (needs developer)

Brand pages, projects, hero slides, About page sections, most images — see `inc/data.php`, `inc/brand-data.php`, `assets/images/`.

Brand URLs (automatic): `/brands/honeywell`, `/brands/honeywell/cable-management`, `/brands/atomberg`, `/brands/luker`, `/brands/polycab`, `/brands/skava`

## Git

```bash
git clone https://github.com/Koushik6692/gautham-enterprises-theme.git gautam-enterprises
```

Plugins are installed per environment — not in Git.

Full setup: see `SETUP.md`.
