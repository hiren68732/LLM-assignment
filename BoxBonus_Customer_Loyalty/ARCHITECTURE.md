# Architecture

## Stack
PHP 8 and PDO keep the project easy to run in XAMPP and connect directly to MySQL. MySQL stores customers, unique package codes and redemption history. HTML/CSS provide responsive pages.

## Data model
- `customers`: one row per mobile number; stores current points.
- `product_codes`: one unique code per package, points value and redemption state.
- `redemptions`: immutable record of a successful code redemption; each product code appears at most once.

## Redemption flow
```mermaid
flowchart TD
 A[Customer enters name, phone and box code] --> B[Find code and validate expiry]
 B -->|Invalid or already used| C[Show error]
 B -->|Valid| D[Begin database transaction]
 D --> E[Create or find customer by phone]
 E --> F[Conditional update: unused to redeemed]
 F -->|No row updated| C
 F -->|One row updated| G[Insert redemption and add points]
 G --> H[Commit and show success]
```

## Security decisions
Prepared statements prevent SQL injection. Output is HTML-escaped. Code uniqueness plus a conditional update in a transaction prevents duplicate redemption under concurrent requests. Production deployment should add CSRF tokens, login throttling and stronger owner authentication.
