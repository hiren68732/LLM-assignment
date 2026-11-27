# AI interaction log

Starter record — edit this to reflect prompts you actually used and what you personally verified.

1. Prompt: Build a visitor upload portal and TV slideshow with HTML, CSS, PHP and MySQL.
   - Result: Upload form, visitor/photo tables and slideshow page.
   - Review: Verified that the upload inserts a database record and slideshow reads approved records.
2. Prompt: Add photo validation and upload limits.
   - Initial issue to watch for: trusting only the browser file extension or `accept` attribute is not secure.
   - Fix: Validate server-side MIME type, image decoding, upload error and 5 MB size limit.
3. Prompt: Address public display privacy.
   - Initial issue to watch for: showing every new upload immediately gives no moderation opportunity.
   - Fix: Store photos as pending and require admin approval before slideshow display.
4. Prompt: Support returning visitors.
   - Initial issue to watch for: visitor names are not unique.
   - Fix for this classroom version: reuse the latest visitor row by name and document the limitation; use verified identity in production.
5. Prompt: Handle several simultaneous uploads.
   - Review: Random server-generated filenames prevent filename collisions; each photo gets its own database row.

Before submission, record at least two actual AI mistakes you encountered, how you noticed them, and the exact correction. Do not claim an error happened unless you observed it.
