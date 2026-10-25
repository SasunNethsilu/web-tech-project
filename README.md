# Campus Marketplace

A website where university students can list items for sale to other students: textbooks, electronics, furniture, hostel essentials and more. There is **no online payment**. Buyers contact the seller by phone or WhatsApp, and payment and pickup are arranged in person.

Built for the **Web Technologies - CSE2032** project using **vanilla HTML, CSS, JavaScript and PHP** (mysqli) with a MariaDB / MySQL database. No frameworks or libraries.

**Team:**
1. W.Sasun Nethsilu
2. Dineth Nethsara Jayasekara
3. M.N.D Koralage
4. Yohan Kavindu
5. M.Hirusha Nirmal
6. T.Chamuditha Hirushan
7. T.G.N.Nethmini
8. M.A.M.V.T. Manatunga
9. W.A.K.A.Panchala
10. W.M.Manujitha Pabasara Ranasinghe

---

## Features

**For everyone**
- Browse all available listings as a card grid
- Search by keyword, filter by category, sort by newest or price
- Pagination (8 listings per page)
- Listing page with photo, price, condition, description and seller details

**For logged-in students**
- Register and log in (passwords are hashed)
- See the seller's phone number, with one-tap **Call** and **WhatsApp** buttons
- Post a new item with an optional photo
- **My Listings:** edit, delete or mark your own items as sold

---

## Tech stack

| Part | Used |
|---|---|
| Front end | HTML5, CSS3 (CSS variables, grid, flexbox), vanilla JavaScript |
| Back end | PHP 8 (mysqli, sessions) |
| Database | MariaDB / MySQL |
| Fonts | Inter and Plus Jakarta Sans (Google Fonts) |

---

## Setup on Linux (Fedora)

### 1. Requirements
- PHP 8 or newer, with the `mysqli` extension
- MariaDB or MySQL
- Git

On Fedora:
```bash
sudo dnf install php php-mysqlnd mariadb-server git
sudo systemctl enable --now mariadb
```

### 2. Get the project
```bash
git clone <repo-url>
cd <project-folder>
```

### 3. Create the database and a user
```bash
sudo mariadb
```
```sql
CREATE DATABASE campus_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'campus_user'@'localhost' IDENTIFIED BY 'choose_a_password';
GRANT ALL PRIVILEGES ON campus_marketplace.* TO 'campus_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Import the tables and demo data
```bash
mariadb -u campus_user -p campus_marketplace < sql/schema.sql
mariadb -u campus_user -p campus_marketplace < sql/seed.sql
```

### 5. Configure the database connection
```bash
cp config/db.example.php config/db.php
```
Open `config/db.php` and put in your own database user, password and database name. This file is ignored by Git, so your password is never committed.

### 6. Create the uploads folder
```bash
mkdir -p uploads
```
Listing photos are saved here.

### 7. Run the site
Run this **from the project's root folder** (links start at `/`, so the root matters):
```bash
php -S localhost:8000
```
Then open **http://localhost:8000** in a browser.

---

## Setup on Windows

### 1. Install the requirements
- **Git:** https://git-scm.com/download/win
- **PHP 8:** download the **Non Thread Safe x64 zip** from https://windows.php.net/download and extract it to `C:\php`. Then add `C:\php` to your PATH (Start menu, search "Edit the system environment variables", Environment Variables, select `Path`, New).
  - In `C:\php`, copy `php.ini-development` to `php.ini`, open it, and remove the `;` at the start of these two lines:
    ```
    extension_dir = "ext"
    extension=mysqli
    ```
  - Open a **new** terminal and check: `php -v` shows the version, and `php -m` lists `mysqli`.
- **MariaDB:** download the installer from https://mariadb.org/download and run it. Set a root password and remember it. Afterwards, open **"MariaDB Command Prompt"** from the Start menu, or add MariaDB's `bin` folder to your PATH so that `mysql` works in any terminal.

> Already using XAMPP? Start MySQL from its control panel, import `sql\schema.sql` and `sql\seed.sql` using phpMyAdmin (Import tab), and run the site with `C:\xampp\php\php.exe -S localhost:8000` from the project folder. Don't put the project in `htdocs` and open it as `localhost/project/`: the links start at `/` and would break.

### 2. Get the project
```
git clone <repo-url>
cd <project-folder>
```

### 3. Create the database and a user
```
mysql -u root -p
```
Then run the same SQL as in the Linux steps:
```sql
CREATE DATABASE campus_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'campus_user'@'localhost' IDENTIFIED BY 'choose_a_password';
GRANT ALL PRIVILEGES ON campus_marketplace.* TO 'campus_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Import the tables and demo data
In **Command Prompt**:
```
mysql -u campus_user -p campus_marketplace < sql\schema.sql
mysql -u campus_user -p campus_marketplace < sql\seed.sql
```
**PowerShell does not support `<`.** If you are using PowerShell, use this instead:
```
Get-Content sql\schema.sql | mysql -u campus_user -p campus_marketplace
Get-Content sql\seed.sql | mysql -u campus_user -p campus_marketplace
```

### 5. Configure the database connection
```
copy config\db.example.php config\db.php
```
Open `config\db.php` and put in your own database user, password and database name.

### 6. Create the uploads folder
```
mkdir uploads
```

### 7. Run the site
From the project's root folder:
```
php -S localhost:8000
```
Then open **http://localhost:8000**.

---

## Resetting the demo data

Re-import both files to go back to a clean starting point. This erases everything.

Linux:
```bash
mariadb -u campus_user -p campus_marketplace < sql/schema.sql
mariadb -u campus_user -p campus_marketplace < sql/seed.sql
```

Windows (Command Prompt):
```
mysql -u campus_user -p campus_marketplace < sql\schema.sql
mysql -u campus_user -p campus_marketplace < sql\seed.sql
```

---

## Demo accounts

| Name | Email | Password |
|---|---|---|
| Nimal Perera | nimal@campus.lk | password123 |
| Sanduni Silva | sanduni@campus.lk | password123 |
| Kasun Fernando | kasun@campus.lk | password123 |

The seed data also contains `admin@campus.lk` (password `admin123`), but this version has no admin pages.

---

## Project structure

```
index.php             Home page: search, filters, listing cards, pagination
config/
  db.php              Database connection (not in Git)
  db.example.php      Template for db.php
includes/
  auth.php            Starts the session, require_login()
  header.php          Top navigation (changes when logged in)
  footer.php          Footer and script tag
  functions.php       Small helpers (time_ago, page_url)
  listing-form.php    Form shared by the post and edit pages
pages/
  register.php  login.php  logout.php
  item.php            Single listing + contact seller
  create.php          Post a new item (with photo upload)
  my-listings.php     The seller's own listings
  edit.php  delete.php  mark-sold.php
assets/
  css/                style.css, header.css, footer.css + one stylesheet per page
  js/main.js          Small form helpers
  images/             Placeholder image
uploads/              Photos uploaded by users
sql/
  schema.sql          Tables
  seed.sql            Demo data
```

Every page follows the same order: load `auth.php` and `db.php`, handle any form submission, run the queries, then print the header, the page content and the footer.

### Database

| Table | Purpose |
|---|---|
| `users` | Name, email, hashed password, phone, role, ban flag |
| `categories` | Listing categories |
| `listings` | Title, description, price, condition, photo, status, sold flag, owner and category |

---

## Security measures

- **SQL injection:** every query that uses user input is a prepared statement (`prepare`, `bind_param`, `execute`)
- **Passwords:** stored with `password_hash()` and checked with `password_verify()`; login errors never reveal which part was wrong
- **Cross-site scripting:** all user text is escaped with `htmlspecialchars()` before it is printed
- **Access control:** posting, editing and deleting require login, and every edit, delete and mark-as-sold query includes the owner's `user_id`, so users can only change their own listings
- **Sessions:** the session ID is regenerated on login, and fully destroyed on logout
- **File uploads:** extension and size are checked on the server (JPG, PNG or WebP, up to 2 MB), and files are saved under a new generated name
- **Sorting:** `ORDER BY` only accepts values from a fixed list
- **Privacy:** seller phone numbers are only visible to logged-in users

---

## Troubleshooting

| Problem | Likely cause |
|---|---|
| Blank page or "Call to undefined function mysqli_connect" | `php-mysqlnd` is not installed |
| "Access denied for user" | Wrong credentials in `config/db.php` |
| Pages look unstyled, or links 404 | `php -S` was started outside the project root |
| Photo upload fails | `uploads/` folder is missing, or the photo is larger than PHP's `upload_max_filesize` (2 MB by default) |
| New listings are not shown on the home page | The listing's `status` is not `approved` |
| `php` is not recognized (Windows) | `C:\php` is not on the PATH, or the terminal was opened before you added it |
| `mysqli` missing on Windows | `php.ini` does not exist, or the `extension=mysqli` line still starts with `;` |
| `mysql` is not recognized (Windows) | MariaDB's `bin` folder is not on the PATH; use "MariaDB Command Prompt" |
| Fonts look different | The Google Fonts files need an internet connection; the site falls back to the system font offline |

---

## Limitations and future work

- No admin moderation: sellers manage their own listings
- No payment or messaging: contact is by phone or WhatsApp
- No "forgot password" or email verification
- Possible next steps: admin approval queue, favourites, multiple photos per listing