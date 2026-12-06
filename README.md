# StockEase

StockEase is a PHP 8 MVC inventory and sales application for a small store. It uses PDO/MySQL, server-rendered Bootstrap views, session authentication, and CSRF-protected forms.

## Local setup (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. In phpMyAdmin, import `Database/stockease_db.sql` into a fresh database. The SQL creates `stockease_db` and sample records.
3. Copy `.env.example` to `.env`. For the default XAMPP setup, the database settings should be `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_NAME=stockease_db`, `DB_USER=root`, and an empty `DB_PASS`. Set `APP_URL=http://localhost/StockEase/public`.
4. Open [http://localhost/StockEase/public/](http://localhost/StockEase/public/).
5. Sign in with `admin@stockease.local` / `password`. Change the seeded password before using the app beyond a local demo.

Apache's `mod_rewrite` must be enabled so the clean application routes work. No Composer packages are required. Bootstrap and Bootstrap Icons are loaded from their public CDNs.

## Modules

- Database-backed dashboard, recent sales, inventory valuation, and low-stock alerts
- Product search and CRUD, category/supplier assignment, and stock level tracking
- Category and supplier management with foreign-key-safe deletion
- Transactional stock-in and adjustment records with movement history
- Multi-product sales with stock validation, transaction-safe deduction, and itemized details
- Daily/monthly sales totals, inventory valuation, and low-stock reports

## Notes

- Database credentials are read from `.env`; `.env` is ignored by Git. Never deploy with the sample credentials or seeded password.
- Product creation and stock edits are written to inventory movement history. Sales produce corresponding `sale` movements.
- Product records referenced by sales or inventory history cannot be deleted, preserving audit data.
