# 🚀 MetricPulse — PHP/MySQL Edition

> **Digital Marketing Analytics Platform**
> Built with PHP 8+, MySQL, HTML, CSS, Vanilla JavaScript, Chart.js

---

## 📁 Complete Folder Structure

```
metricpulse-php/
│
├── index.php                        ← Front controller / router
├── .htaccess                        ← Apache URL rewriting + security headers
│
├── database/
│   └── schema.sql                   ← Full MySQL schema + seed data
│
├── src/
│   ├── config/
│   │   ├── app.php                  ← App constants, session, helpers
│   │   └── database.php             ← PDO connection + Database class
│   ├── middleware/
│   │   └── AuthMiddleware.php       ← Auth guard + guest guard
│   ├── models/
│   │   ├── User.php                 ← User CRUD + password hashing
│   │   ├── Campaign.php             ← Campaign queries + summary
│   │   ├── Metric.php               ← KPI calculations + chart data
│   │   ├── Post.php                 ← Content planner posts
│   │   ├── SocialAccount.php        ← Platform connection management
│   │   └── Notification.php         ← In-app notifications
│   └── controllers/
│       ├── AuthController.php       ← Login, register, logout
│       ├── DashboardController.php  ← Main analytics view
│       ├── CampaignController.php   ← CRUD for campaigns
│       ├── PlannerController.php    ← Content queue management
│       └── SettingsController.php   ← Profile & password updates
│
├── views/
│   ├── layouts/
│   │   └── app.php                  ← Main shell (sidebar + topbar)
│   └── pages/
│       ├── landing.php              ← Public homepage
│       ├── login.php                ← Login form
│       ├── register.php             ← Registration form
│       ├── dashboard.php            ← Analytics overview + charts
│       ├── campaigns.php            ← Campaign table + modal
│       ├── reports.php              ← Report generator
│       ├── audience.php             ← Demographics + charts
│       ├── competitors.php          ← Radar chart + table
│       ├── planner.php              ← Content scheduler
│       ├── integrations.php         ← Social account connections
│       └── settings.php             ← Profile + billing
│
├── api/
│   └── index.php                    ← JSON API (chart data, social toggle)
│
└── public/
    ├── css/
    │   └── app.css                  ← Full dark-theme stylesheet
    └── js/
        └── app.js                   ← Charts (Chart.js), toggles, modals
```

---

## ⚙️ Local Setup (XAMPP / WAMP / Laragon)

### 1. Place files
```
htdocs/metricpulse-php/   (XAMPP)
www/metricpulse-php/      (WAMP)
www/metricpulse-php/      (Laragon)
```

### 2. Create the database
Open **phpMyAdmin** → SQL tab → paste and run `database/schema.sql`

### 3. Configure DB credentials
Edit `src/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'metricpulse');
define('DB_USER', 'root');
define('DB_PASS', '');          // your MySQL password
```

### 4. Enable Apache mod_rewrite
- XAMPP: `httpd.conf` → `AllowOverride All`
- WAMP: Already enabled by default

### 5. Visit
```
http://localhost/metricpulse-php/
```

**Demo login:** `demo@metricpulse.app` / `password`

---

## 🌍 Deploy FREE (No Cost Hosting)

### Option A — InfinityFree ⭐ (Recommended)
1. Sign up at **infinityfree.net** (free)
2. Create a hosting account → get a free subdomain:
   `metricpulse.rf.gd` or `metricpulse.epizy.com`
3. Go to **File Manager** → upload all files to `htdocs/`
4. Go to **MySQL Databases** → create a new database
5. Import `database/schema.sql` via phpMyAdmin
6. Update `src/config/database.php` with the new credentials
7. ✅ Site is live!

### Option B — 000WebHost (Hostinger free tier)
1. Sign up at **000webhost.com**
2. Upload files via File Manager to `public_html/`
3. Create MySQL DB in the control panel
4. Import schema, update config, done!

### Option C — AwardSpace / FreeHosting.com
Same process — upload files, create DB, update config.

### Option D — Paid (best performance) — ₹50–200/month
- **Hostinger** shared hosting (best value in India)
- **GoDaddy** Linux hosting
- **DigitalOcean** App Platform

---

## 🔑 Environment Variables (Production)

For production, set these as server environment variables instead of hardcoding:

```
DB_HOST=localhost
DB_NAME=metricpulse
DB_USER=your_db_user
DB_PASS=your_db_password
APP_ENV=production
APP_URL=https://metricpulse.rf.gd
```

---

## 🛠️ Tech Stack

| Layer         | Technology                          |
|---------------|-------------------------------------|
| Backend       | PHP 8.0+                            |
| Database      | MySQL 5.7+ / MariaDB 10.3+          |
| Frontend      | HTML5, CSS3, Vanilla JavaScript     |
| Charts        | Chart.js 4 (CDN)                    |
| Fonts         | Google Fonts (Inter, Space Grotesk) |
| Auth          | PHP Sessions + bcrypt               |
| Security      | CSRF tokens, PDO prepared statements|
| Hosting       | Apache + .htaccess rewriting        |

---

## 📄 Pages & Routes

| Route             | Page             | Auth? |
|-------------------|------------------|-------|
| GET  `/`          | Landing          | No    |
| GET  `/login`     | Login            | No    |
| POST `/login`     | Process login    | No    |
| GET  `/register`  | Register         | No    |
| POST `/register`  | Process register | No    |
| GET  `/logout`    | Logout           | Yes   |
| GET  `/dashboard` | Dashboard        | Yes   |
| GET  `/campaigns` | Campaigns list   | Yes   |
| POST `/campaigns` | Create campaign  | Yes   |
| POST `/campaigns/{id}/delete` | Delete | Yes |
| GET  `/reports`   | Reports          | Yes   |
| GET  `/audience`  | Audience         | Yes   |
| GET  `/competitors`| Competitors     | Yes   |
| GET  `/planner`   | Content Planner  | Yes   |
| POST `/planner`   | Add post         | Yes   |
| POST `/planner/{id}/delete` | Delete | Yes |
| GET  `/integrations`| Integrations   | Yes   |
| GET  `/settings`  | Settings         | Yes   |
| POST `/settings`  | Update profile   | Yes   |
| GET  `/api/?endpoint=*` | JSON API  | Yes   |

---

## 🗄️ Database Entities

| Table           | Purpose                            |
|-----------------|------------------------------------|
| `users`         | User accounts + plan               |
| `social_accounts`| Connected social platforms        |
| `campaigns`     | Marketing campaigns + ROI          |
| `posts`         | Content planner posts              |
| `metrics`       | Daily analytics snapshots          |
| `reports`       | Generated report history           |
| `notifications` | In-app notification system         |
| `audience_data` | Demographic snapshots              |

---

## 🔐 Security Features

- ✅ CSRF tokens on all forms
- ✅ PDO prepared statements (SQL injection proof)
- ✅ bcrypt password hashing (cost 12)
- ✅ HttpOnly session cookies
- ✅ XSS protection via `htmlspecialchars()`
- ✅ `.htaccess` blocks direct access to sensitive files
- ✅ Auth middleware on all protected routes

---

## 📱 What to Add Next

- [ ] Real OAuth (Meta / Twitter / LinkedIn API)
- [ ] PDF export using [TCPDF](https://tcpdf.org/) or [mPDF](https://mpdf.github.io/)
- [ ] CSV export with `fputcsv()`
- [ ] Email notifications via PHPMailer
- [ ] Admin panel for multi-user management
- [ ] Cron job for daily metric sync
- [ ] Two-factor authentication (2FA)

---

**Built with ❤️ · PHP + MySQL + Chart.js · Ready for free hosting on InfinityFree**
