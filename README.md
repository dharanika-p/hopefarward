# 🏠 HopeForward NGO — Complete Website + Admin Panel
### PHP + MySQL · Runs on XAMPP · Zero Frameworks

---

## 📁 Complete Project Structure

```
hopeforward/                        ← Place this entire folder in htdocs/
│
├── index.php                       Home page
├── about.php                       About Us
├── causes.php                      All 6 Causes
├── impact.php                      Impact stats + stories
├── donate.php                      Donation form
├── contact.php                     Contact form
├── ngo_db.sql                      ← IMPORT THIS FIRST in phpMyAdmin
│
├── includes/
│   ├── db.php                      MySQLi connection
│   ├── header.php                  Shared navbar
│   └── footer.php                  Shared footer + scripts
│
├── assets/
│   ├── css/style.css               Full responsive CSS
│   └── js/main.js                  Counters, carousel, validation
│
└── admin/                          Admin panel (dark theme)
    ├── index.php                   Redirects to dashboard or login
    ├── login.php                   Secure login page
    ├── logout.php                  Session destruction
    ├── dashboard.php               Stats + Chart.js bar chart
    ├── donations.php               Full donation table (search/filter/sort/paginate/delete)
    ├── volunteers.php              Volunteer registrations table
    ├── contacts.php                Contact messages (view/reply/delete)
    ├── delete.php                  POST-only delete handler
    ├── export.php                  CSV export for donations
    ├── export_volunteers.php       CSV export for volunteers
    ├── export_contacts.php         CSV export for messages
    ├── auth.php                    DB + session guard + CSRF
    ├── layout.php                  Shared sidebar/topbar
    └── assets/css/admin.css        Dark admin theme
```

---

## 🚀 XAMPP Setup — Step by Step

### STEP 1 — Install XAMPP

Download from: **https://www.apachefriends.org/download.html**

- Choose your OS (Windows / macOS / Linux)
- Run installer with default settings
- Recommended install path:
  - Windows: `C:\xampp\`
  - macOS: `/Applications/XAMPP/`
  - Linux: `/opt/lampp/`

---

### STEP 2 — Start Apache & MySQL

**Windows:**
1. Search "XAMPP" in Start Menu → Open **XAMPP Control Panel**
2. Click **[Start]** next to **Apache**
3. Click **[Start]** next to **MySQL**
4. Both rows should turn **green** with status "Running"

**macOS:**
1. Open `/Applications/XAMPP/manager-osx.app`
2. Click **"Start All"** or start Apache and MySQL individually

**Linux:**
```bash
sudo /opt/lampp/lampp start
```

✅ **Verify:** Open your browser → go to `http://localhost`
You should see the XAMPP welcome page.

---

### STEP 3 — Copy the Project Files

**Windows:**
```
Copy the entire hopeforward/ folder into:

C:\xampp\htdocs\hopeforward\

Result: C:\xampp\htdocs\hopeforward\index.php  ✅
```

**macOS:**
```
/Applications/XAMPP/htdocs/hopeforward/
```

**Linux:**
```bash
sudo cp -r hopeforward/ /opt/lampp/htdocs/
sudo chmod -R 755 /opt/lampp/htdocs/hopeforward/
```

---

### STEP 4 — Create the Database

1. Open your browser and go to: **`http://localhost/phpmyadmin`**

2. In the left sidebar, click **"New"** to create a database
   *(or skip this — the SQL file creates it automatically)*

3. Click the **"Import"** tab at the top of the page

4. Click **"Choose File"** → navigate to your project folder → select **`ngo_db.sql`**

5. Leave all settings as default → Click **"Go"**

6. ✅ You'll see:
   ```
   Import has been successfully finished.
   4 tables created, sample data inserted.
   ```

**What gets created:**
| Table | Purpose |
|-------|---------|
| `donations` | Stores donation records |
| `volunteers` | Stores volunteer applications |
| `contacts` | Stores contact form messages |
| `admin_users` | Stores admin login credentials |

---

### STEP 5 — Open the Website

Open your browser and go to:

```
http://localhost/hopeforward/
```

| Page | URL |
|------|-----|
| 🏠 Home | `http://localhost/hopeforward/` |
| ℹ️ About Us | `http://localhost/hopeforward/about.php` |
| ❤️ Causes | `http://localhost/hopeforward/causes.php` |
| 📊 Impact | `http://localhost/hopeforward/impact.php` |
| 💰 Donate | `http://localhost/hopeforward/donate.php` |
| 📩 Contact | `http://localhost/hopeforward/contact.php` |

---

### STEP 6 — Open the Admin Panel

```
http://localhost/hopeforward/admin/
```

| Credential | Value |
|------------|-------|
| **Username** | `admin` |
| **Password** | `Admin@1234` |

**Admin pages:**
| Page | URL |
|------|-----|
| 📊 Dashboard | `http://localhost/hopeforward/admin/dashboard.php` |
| 💰 Donations | `http://localhost/hopeforward/admin/donations.php` |
| 🙋 Volunteers | `http://localhost/hopeforward/admin/volunteers.php` |
| 📩 Messages | `http://localhost/hopeforward/admin/contacts.php` |

---

## 🔑 Changing the Admin Password

### Method A — phpMyAdmin (Easiest)

1. Go to `http://localhost/phpmyadmin`
2. Select database `ngo_db` → table `admin_users` → click **"Edit"** on the admin row
3. In the `password` field, **delete** the existing hash
4. Click the **"Function"** dropdown next to that field → select **`PASSWORD`** — but wait, don't use that.

Instead, use **Method B:**

### Method B — PHP Script (Correct)

Create a temporary file `C:\xampp\htdocs\genhash.php` with:
```php
<?php
echo password_hash('YourNewPassword', PASSWORD_BCRYPT, ['cost' => 12]);
?>
```
Open `http://localhost/genhash.php` → copy the hash → paste it in phpMyAdmin's `admin_users.password` field.
**Delete `genhash.php` after use.**

---

## 🗄️ Database Configuration

The connection settings are in **`includes/db.php`** and **`admin/auth.php`**:

```php
define('DB_HOST', 'localhost');   // ← usually localhost
define('DB_USER', 'root');        // ← XAMPP default username
define('DB_PASS', '');            // ← XAMPP default: empty password
define('DB_NAME', 'ngo_db');      // ← our database name
```

If you've set a MySQL root password, update `DB_PASS` in **both** files.

---

## ✅ Features Checklist

### Frontend (Public Website)
| Feature | Status |
|---------|--------|
| 6-page responsive website | ✅ |
| Hero with canvas particle animation | ✅ |
| Animated donation progress bar | ✅ (reads live from DB) |
| Animated impact counters (count-up) | ✅ (IntersectionObserver) |
| Causes cards with progress bars | ✅ |
| Testimonials auto-carousel (Swiper.js) | ✅ |
| Volunteer registration form | ✅ (saved to MySQL) |
| Donation form with quick-select amounts | ✅ (saved to MySQL) |
| Contact form | ✅ (saved to MySQL) |
| Mobile responsive (hamburger menu) | ✅ |
| Scroll-triggered animations | ✅ |
| Back-to-top button | ✅ |
| JS + PHP dual-layer form validation | ✅ |
| XSS protection (htmlspecialchars) | ✅ |
| SQL injection protection (prepared statements) | ✅ |

### Admin Panel
| Feature | Status |
|---------|--------|
| Secure login (bcrypt + CSRF + brute-force delay) | ✅ |
| Session timeout (30 min inactivity) | ✅ |
| Session fixation prevention | ✅ |
| Dashboard with stat cards | ✅ |
| Chart.js monthly donations bar chart | ✅ |
| Donations table (search / filter / sort / paginate) | ✅ |
| Delete donation (confirmation modal) | ✅ |
| Export donations to CSV | ✅ |
| Volunteers management table | ✅ |
| Contact messages (view / reply / delete) | ✅ |
| Export volunteers + contacts to CSV | ✅ |
| Flash messages (success/error) | ✅ |
| Dark theme admin UI | ✅ |

---

## ⚠️ Common Errors & Fixes

| Error | Cause | Fix |
|-------|-------|-----|
| "Database Connection Failed" | MySQL not running | Start MySQL in XAMPP Control Panel |
| "Database Connection Failed" (still) | DB not imported | Import `ngo_db.sql` in phpMyAdmin |
| Broken CSS / missing images | Opened via `file://` not server | Use `http://localhost/hopeforward/` |
| "Access denied for root@localhost" | MySQL has a password set | Add password to `DB_PASS` in `includes/db.php` and `admin/auth.php` |
| Apache won't start (port 80 conflict) | Skype / IIS using port 80 | Stop conflicting app, or change Apache port to 8080 in XAMPP config |
| Admin redirects to login on every page | Session not saving | Check `php.ini` session settings, or ensure `auth.php` is included |
| Fonts look wrong | No internet | Google Fonts requires internet connection; for offline use, download and self-host |
| PHP syntax errors | PHP version too old | Update XAMPP to 8.x (requires PHP 7.4+) |
| "Call to undefined function password_verify" | Very old PHP | Same as above — update XAMPP |

---

## 🔒 Security Summary

All forms use **prepared statements** (zero string interpolation in SQL).
All output uses **`htmlspecialchars()`** through the `e()` helper.
Admin login uses **`password_hash()`** with bcrypt cost 12.
All state-changing POST actions verified with **CSRF tokens**.
Session regenerated on login to prevent **session fixation**.
30-minute **inactivity timeout** on admin sessions.
**POST-only** delete endpoint — no accidental GET-based deletes.
All admin redirects **whitelisted** to prevent open redirect attacks.

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Fonts | Google Fonts (Montserrat + Poppins) |
| Icons | Font Awesome 6.5 |
| Carousel | Swiper.js 11 |
| Charts | Chart.js 4.4 |
| Backend | PHP 7.4+ (no frameworks) |
| Database | MySQL via MySQLi |
| Server | Apache via XAMPP |

---

*Made with ❤️ — HopeForward NGO*
