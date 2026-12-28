# WELDO.IN — Installation, CloudPanel Deployment & Backup Guide

## 1. Server & Domain Topology (Existing VPS + CloudPanel)
- **VPS IP**: `45.58.59.223`
- **Public Website**: `https://weldo.in` (`www.weldo.in` → 301 redirect to `weldo.in`)
- **Existing Application**: `https://panel.weldo.in` (**DO NOT TOUCH** — remains completely independent)
- **Admin CMS & Lead CRM**: `https://weldo.in/admin`

## 2. CloudPanel Site Setup
1. Log in to CloudPanel and click **+ Add Site → Create a PHP Site**.
2. Set Domain Name: `weldo.in`, PHP Version: `8.3` (or installed 8.1+ version), Site User: `weldo-website`.
3. Upload/extract the project into `/home/weldo-website/htdocs/weldo.in/` (or `/home/weldo-website/`).
4. **CRITICAL — Document Root**: Point the CloudPanel Vhost `root` strictly to the `/public` subfolder:
   ```nginx
   root /home/weldo-website/htdocs/weldo.in/public;
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```
   This keeps `config/`, `app/`, `database/`, and `storage/` outside the public web root.
5. Issue / verify the **Let's Encrypt SSL certificate** in CloudPanel for `weldo.in` and `www.weldo.in`, and enforce HTTPS + `www` → apex redirect.

## 3. MariaDB Database & Seeding
1. In CloudPanel → **Databases**, create a new independent database (e.g., `weldo_website`) and dedicated user (`weldo_db_user`) with a strong password.
2. Import the schema and official 4-product seed data:
   ```bash
   mysql -u weldo_db_user -p weldo_website < database/schema.sql
   mysql -u weldo_db_user -p weldo_website < database/seed.sql
   ```
3. Copy `config/config.example.php` to `config/config.php` and set:
   - `'env' => 'production'`
   - `'debug' => false`
   - `'driver' => 'mysql'` with your MariaDB host, database name, user, and password.

## 4. Production Admin Account Creation Procedure
Never use a default password in production. Generate a fresh bcrypt hash via PHP CLI on the server:
```bash
php -r "echo password_hash('YOUR_STRONG_PASSWORD_HERE', PASSWORD_DEFAULT) . PHP_EOL;"
```
Insert your Super Admin into MariaDB:
```sql
INSERT INTO admin_users (role_id, full_name, email, phone, password_hash, is_active)
VALUES (1, 'WELDO Super Admin', 'admin@weldo.in', '+91 00000 00000', '<PASTE_HASH_HERE>', 1);
```
Additional team accounts (`Website Administrator`, `Sales Manager`, `Sales Executive`, `Content Manager`) can then be created directly inside `https://weldo.in/admin/users`.

## 5. Backup & Restore Procedure
### Automated Daily MariaDB Backup (Cron)
```bash
mysqldump -u weldo_db_user -p'YOUR_DB_PASS' --single-transaction weldo_website | gzip > /home/weldo-website/backups/weldo_db_$(date +%F).sql.gz
```
### Restore
```bash
gunzip < /home/weldo-website/backups/weldo_db_YYYY-MM-DD.sql.gz | mysql -u weldo_db_user -p weldo_website
```
