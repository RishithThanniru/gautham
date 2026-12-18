# gautham-enterprises-theme

Custom WordPress theme for **Gautham Enterprises** — homepage, About, Contact, and brand catalogue pages (Honeywell, Atomberg, Luker, Polycab, Skava).

**Theme version:** 2.5.0 (see `functions.php`)

## Install (Local WP or any host)

1. Clone this repo into your WordPress themes directory:

   ```bash
   git clone https://github.com/Koushik6692/gautham-enterprises-theme.git gautam-enterprises
   ```

   The folder name **must** be `gautam-enterprises` (WordPress reads it from `style.css`).

2. In WP Admin → **Appearance → Themes** → activate **Gautam Enterprises**.

3. Follow **[SETUP.md](./SETUP.md)** for permalinks, plugins, pages, and menus.

## Local development (this folder)

If you develop with [Local](https://localwp.com/), this theme path is typically:

```
.../wp-content/themes/gautam-enterprises/
```

Run `git` commands **here** — no need to copy the theme elsewhere.

### Symlink alternative (optional)

Clone the repo somewhere else and junction/symlink it into Local’s `themes/gautam-enterprises` so Git lives outside the Local site folder.

## Parallel development

- Each developer uses their own Local site + database.
- Share **code** via Git branches and pull requests.
- Do **not** commit WordPress core, `wp-config.php`, uploads, or the full Local Sites folder.

## Pages & routes

| URL | Template |
|-----|----------|
| `/` | `front-page.php` |
| `/about` | `page-about.php` |
| `/contact` | `page-contact.php` |
| `/brands/honeywell` | `page-brand.php` |
| `/brands/atomberg` | `page-brand.php` |
| `/brands/luker` | `page-brand.php` |
| `/brands/polycab` | `page-brand.php` |
| `/brands/skava` | `page-brand.php` |
