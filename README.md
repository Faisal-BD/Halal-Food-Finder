# 🕌 Halal Food Finder — Global Halal Restaurant Directory

A community-driven web app for discovering **verified halal restaurants worldwide**.
Members submit restaurants, admins review and approve them, and everyone can search
and browse listings by name, cuisine, city or country.

Built from scratch in **PHP 8** with a hand-rolled MVC architecture (no framework),
a **MySQL** backend, and a modern, fully responsive UI with a **light / dark theme**.

---

## ✨ Features

**Public**
- 🔍 Search & filter restaurants by name, cuisine, country and city
- 🗂️ Browse a responsive card grid with cuisine badges and detail pages
- 🌗 Light / dark theme toggle that remembers your choice
- 📱 Fully responsive — mobile drawer navigation, adaptive layouts

**Members**
- 🔐 Register / login with securely hashed passwords (bcrypt)
- ➕ Submit new restaurants with an image upload
- ⏳ Submissions enter a moderation queue before going live

**Admin panel**
- 📊 Dashboard with live stats (approved / pending / total / users)
- ✅ Approve / ❌ reject / ✏️ edit / 🗑️ delete listings
- 👥 Manage users (with cascading cleanup of their restaurants & images)

**Security & engineering**
- 🛡️ CSRF protection on every state-changing action
- 🧼 Prepared statements everywhere (no SQL injection surface)
- 🖼️ Hardened image uploads — validated by real MIME + `getimagesize()`, not the file extension; uploads directory can't execute scripts
- 🚦 Login rate-limiting / lockout after repeated failures
- 🔒 Hardened sessions (HttpOnly, `SameSite=Strict`, Secure over HTTPS)
- 🔁 POST-Redirect-Get with flash messages
- ⚙️ Zero secrets in source — config resolves from env vars / a git-ignored local file / safe defaults

---

## 🧰 Tech Stack

| Layer     | Technology                              |
|-----------|-----------------------------------------|
| Language  | PHP 8.x (procedural + light OOP MVC)    |
| Database  | MySQL / MariaDB (mysqli, prepared stmts)|
| Frontend  | Vanilla HTML5, CSS3 (custom properties), vanilla JS |
| Server    | Apache (XAMPP) with `mod_rewrite`       |
| Fonts     | Playfair Display + DM Sans (Google Fonts)|

---

## 🚀 Quick Start (XAMPP — Windows / macOS / Linux)

You need **XAMPP** (or any Apache + PHP 8 + MySQL stack).

1. **Copy the project** into your web root:
   - Windows: `C:\xampp\htdocs\HalalFoodFinder`
   - macOS: `/Applications/XAMPP/htdocs/HalalFoodFinder`
   - Linux: `/opt/lampp/htdocs/HalalFoodFinder`

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Open the app** in your browser:
   ```
   http://localhost/HalalFoodFinder/
   ```

That's it. 🎉

> On the very first request the app **auto-creates the `halal_food` database**,
> builds the tables, and seeds a demo admin plus sample restaurants — so it looks
> alive immediately. No manual database setup required.

### Demo logins

| Role   | Email                     | Password      |
|--------|---------------------------|---------------|
| Admin  | `admin@halalfinder.com`   | `Admin@12345` |
| Member | `member@halalfinder.com`  | `Member@123`  |

> ⚠️ **Change these passwords after your first login** if you deploy anywhere public.

---

## 🗄️ Manual database setup (optional)

The auto-installer covers 99% of cases. If you'd rather import by hand:

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. **Import** → choose [`database.sql`](database.sql) → **Go**

This creates the `halal_food` database with the same schema and demo data.

---

## ⚙️ Configuration

Credentials are **never** hard-coded. They're resolved in this order:

1. **Environment variables** — `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`, `APP_BASE_URL`, `APP_DEBUG`
2. **`config/config.local.php`** — a git-ignored file (copy the example below)
3. **Safe XAMPP defaults** — `127.0.0.1` / `root` / *(no password)* / `halal_food`

For a custom DB or production host, copy the template and edit it:

```bash
cp config/config.local.example.php config/config.local.php
```

```php
<?php
return [
    'db_host' => 'localhost',
    'db_user' => 'your_db_user',
    'db_pass' => 'your_db_password',
    'db_name' => 'your_db_name',
    'db_port' => 3306,
    // 'base_url' => 'https://yourdomain.com/',  // usually auto-detected
    // 'debug'    => false,                       // hide errors in production
];
```

`config/config.local.php` is in `.gitignore`, so your real credentials never end up in version control.

---

## 📁 Project Structure

```
HalalFoodFinder/
├── index.php                  # Front controller (routing, session bootstrap)
├── .htaccess                  # Pretty URLs, security headers, file guards
├── database.sql               # Optional manual schema + demo data
├── config/
│   ├── database.php           # Config resolution + DB connection + auto-installer
│   └── config.local.example.php
├── app/
│   ├── core/helpers.php       # e(), csrf, redirect, flash, secure upload, auth guards
│   ├── controllers/           # Home, Auth, Restaurant, Admin
│   ├── models/                # User, Restaurant (prepared statements)
│   └── views/                 # home, auth/, restaurant/, admin/, partials/
├── css/style.css              # Light + dark theming, responsive UI
├── js/main.js                 # Theme toggle, drawer, animations, back-to-top
└── uploads/restaurants/       # Restaurant images (+ .htaccess execution guard)
```

### Routing

Requests map to `?url=controller/method/param`, e.g.:

| URL                                   | Handler                               |
|---------------------------------------|---------------------------------------|
| `/home`                               | `HomeController::index()`             |
| `/restaurant`                         | `RestaurantController::index()`       |
| `/restaurant/details/5`               | `RestaurantController::details(5)`    |
| `/admin`                              | `AdminController::index()`            |
| `/auth/login`                         | `AuthController::login()`             |

---

## ☁️ Deploying to shared hosting (e.g. InfinityFree)

1. Create a MySQL database + user in your hosting control panel.
2. Upload the project files (e.g. via the file manager or FTP).
3. Create `config/config.local.php` with your host's DB credentials (see above).
4. Visit the site — the installer creates the tables on first load, or import
   `database.sql` via the host's phpMyAdmin.

> If your hosting doesn't allow the app to `CREATE DATABASE`, create the empty
> database yourself first, then let the app build the tables (or import `database.sql`).

---

## 🔐 Security Notes

- Passwords hashed with **bcrypt** (`password_hash` / `password_verify`).
- **CSRF tokens** on every POST, compared with `hash_equals`.
- All queries use **prepared statements** with bound parameters.
- Uploaded files are validated by **content** (MIME + image dimensions), stored with
  random names, and the `uploads/` directory **cannot execute code**.
- Output escaped via a central `e()` helper to prevent XSS.
- Sessions use `HttpOnly` + `SameSite=Strict` cookies and regenerate the ID on login/logout.

---

## 📜 License

Released for educational / portfolio use. Feel free to learn from and build on it.

---

<p align="center">Made with ❤️ for the Ummah</p>
