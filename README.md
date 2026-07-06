# MetricPulse (merged project)

This project merges two apps into one, under the single folder **`metricpulse/`**
and a single database also called **`metricpulse`**:

- **CareerCompass** (was `career-advisor/`) → now the **public site**, served at the project root.
  This is the **landing page**.
- **MetricPulse Analytics** (was `metricpulse-php/`) → now lives in **`analytics/`**.
  This is the **analytics dashboard**, tracking CareerCompass's reach across:
  **Facebook, Instagram, Reddit, Twitter/X, and the CareerCompass website itself.**

## Folder structure

```
metricpulse/                 ← put this whole folder in htdocs as "metricpulse"
├── index.php                ← public landing page (CareerCompass home)
├── careers.php, blogs.php, blog.php, contact.php, feedback.php
├── login.php / register.php / logout.php   ← student login for the public site
├── dashboard.php            ← logged-in student's roadmap dashboard
├── admin/                   ← CareerCompass admin panel (blogs, careers, feedback, ads, contacts, users)
├── includes/, assets/, db/  ← CareerCompass support files
├── analytics/               ← MetricPulse analytics app (its own front controller/router)
│   ├── index.php
│   ├── login / register / dashboard / campaigns / planner / reports /
│   │   audience / competitors / integrations / settings
│   └── ...
└── database/
    └── metricpulse.sql      ← single unified schema + seed data for BOTH apps
```

## Setup (XAMPP)

1. Copy the whole `metricpulse` folder into `C:\xampp\htdocs\`.
2. Start Apache + MySQL in XAMPP.
3. Import the database: open phpMyAdmin → Import → select `database/metricpulse.sql`.
   (This creates the `metricpulse` database with every table for both apps.)
4. Visit **`http://localhost/metricpulse/`** → this is the CareerCompass landing page.
5. The analytics dashboard is at **`http://localhost/metricpulse/analytics/`**.

## Logins

| App | URL | Email | Password |
|---|---|---|---|
| CareerCompass (admin) | `/metricpulse/login.php` | `admin@careercompass.com` | `password` |
| MetricPulse Analytics | `/metricpulse/analytics/login` | `demo@metricpulse.app` | `password` |

You can also register a brand-new student account from `/metricpulse/register.php`.

## How the two apps share one database

- The analytics app's own `users` table (marketers/analysts who log into `/analytics`) is unchanged.
- CareerCompass's original `users` table was renamed to **`site_users`** to avoid clashing
  with the analytics app's `users` table, since both now live in the same `metricpulse` database.
  All CareerCompass code (login, register, admin panel, blogs) was updated to match.
- Every other CareerCompass table (`career_paths`, `roadmaps`, `blogs`, `feedback`,
  `contact_messages`, `ads`) is untouched.

## Tracked channels in the analytics dashboard

`social_accounts`, `campaigns`, `posts`, and `metrics` now use these five channel values,
representing CareerCompass's presence everywhere:

- `facebook`
- `instagram`
- `reddit`
- `twitter` (displayed as "Twitter / X")
- `website` (displayed as "Career Advisor" — the CareerCompass site itself)

Cross-links were added both ways:
- CareerCompass's public nav and admin panel now have a **📊 Analytics** link.
- The analytics sidebar now has a **← Back to CareerCompass** link.

## Notes

- Both apps were tested end-to-end (PHP built-in server + MariaDB): registration, login for
  both admin and student accounts, the analytics dashboard/campaigns/planner/integrations/
  reports/audience/competitors/settings pages, and the JSON API all load without errors.
- If you deploy outside `htdocs/metricpulse`, update `analytics/.htaccess`'s `RewriteBase`
  and the hardcoded `/metricpulse` links in `includes/header.php`, `includes/footer.php`,
  `admin/admin_header.php`, and `login.php`/`register.php`/`logout.php` to match your folder name.
