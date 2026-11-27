# Welcome Wall — Visitor Photo Slideshow

A PHP + MySQL visitor photo portal. Visitors enter a name, upload photos and confirm public-display consent. An admin reviews photos before they appear on a TV/computer slideshow. Returning visitors who use the same name are linked to the existing profile.

## Stack
HTML5, CSS3, vanilla JavaScript, PHP 8+, MySQL 8+, PDO.

## Run locally
1. Install XAMPP/WAMP or PHP 8+ with MySQL.
2. Copy this folder into your web server directory (XAMPP: `htdocs/welcome-wall`).
3. Start Apache and MySQL.
4. Import `database/schema.sql` using phpMyAdmin.
5. Check database settings in `includes/db.php` or configure `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
6. Open `http://localhost/welcome-wall/` to upload photos.
7. Open `http://localhost/welcome-wall/slideshow.php` on the TV/computer display.

Admin login: `admin` / `ChangeMe123!` (demo only; change before deployment).

## Features
- Returning visitor: same entered name is matched to the latest visitor record. For production, use a private visitor code or email/phone verification because names are not unique.
- Privacy: explicit consent checkbox; uploaded photos require admin approval before public display; admin can delete photos.
- Upload controls: only JPEG/PNG/WEBP verified by MIME and image decoding; maximum 5 MB per file.
- Multiple visitors: each request gets unique random filenames and separate database rows; MySQL handles concurrent inserts.
- Slideshow: cycles approved photos every 7 seconds.

## PHP upload settings
Ensure `file_uploads=On`, `upload_max_filesize` at least `5M`, and `post_max_size` larger than the combined upload request (for example `32M`). The application still checks each file individually.

## Deployment
Use HTTPS, set a strong admin password, restrict the uploads directory from script execution, back up uploaded files and database, and publish a privacy/contact notice. No public deployment URL is configured.
