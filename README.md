## InstaLite Setup

This project now uses MySQL instead of JSON flat files for storing users and posts. Follow the steps below to get a working database locally (XAMPP/Laragon/etc.).

### Requirements
- PHP 8.1+ with PDO MySQL extension
- MySQL 5.7+ (or MariaDB equivalent)

### 1. Create the database and tables
1. Start MySQL.
2. From the MySQL client (or phpMyAdmin) run:
   ```
   SOURCE database.sql;
   ```
   This creates a database named `instalite` plus the `users` and `posts` tables.

### 2. Configure credentials (optional)
By default the app connects with:
- host `127.0.0.1`
- port `3306`
- user `root`
- password `''` (blank)
- database `instalite`

Override any of these by setting the environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, or `DB_PASS` before starting Apache/PHP. You can also hard-code values in `includes/config.php` if that’s easier for local use.

### 3. Run the app
1. Serve the repo via Apache (`htdocs/cat` for XAMPP).
2. Visit `/signup.php` to create your first user.
3. Log in via `/signin.php` and manage posts in `/crud.php`.

If you already had `data/*.json`, they are now ignored; all writes go directly to MySQL.
