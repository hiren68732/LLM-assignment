# BoxBonus — Customer Loyalty Rewards

A PHP + MySQL application for a boxed-goods factory. Customers redeem one-time codes found inside product packaging, earn points, and view their balance. The owner can review activity and generate codes.

## Stack
- HTML5, CSS3 and vanilla JavaScript-ready frontend
- PHP 8+ with PDO prepared statements
- MySQL 8+

## Run locally
1. Install XAMPP/WAMP or PHP 8+ and MySQL.
2. Copy this folder into your web server directory (for XAMPP: `htdocs/boxbonus`).
3. Start Apache and MySQL.
4. Import `database/schema.sql` in phpMyAdmin or run it with the MySQL CLI.
5. If needed, update DB values in `includes/db.php` or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
6. Open `http://localhost/boxbonus/`.

Demo customer codes: `BOX-DEMO-1001`, `BOX-DEMO-1002`, `BOX-DEMO-1003`.
Owner login: username `owner`, password `password`. Change this before deployment.

## Features
- Product proof: unique hidden code printed inside each box.
- Anti-fraud: unique code constraint, single-use status, expiry check, and conditional update inside a transaction to prevent concurrent reuse.
- Returning customer: mobile number identifies the account.
- Owner dashboard: customer and point totals, redemption history, code generation.

## Deployment
Deploy on a PHP/MySQL host, import schema, configure environment variables and HTTPS. No public deployment URL is configured yet.

## Important
The demo owner login is intentionally simple for classroom demonstration. For production, replace it with a stored password hash and secure account management, CSRF protection, rate limiting, audit logs and role-based access.
