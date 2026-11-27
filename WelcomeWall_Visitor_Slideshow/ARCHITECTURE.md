# Architecture

## Stack
PHP handles multipart uploads and database operations. MySQL stores visitor profiles and photo metadata. Uploaded binary files live in `uploads/`. The slideshow uses browser JavaScript to rotate through approved images.

## Data model
- `visitors`: visitor identity record.
- `photos`: uploaded image metadata, consent state, moderation approval and stored filename. One visitor can own many photos.

## Upload and display flow
```mermaid
flowchart TD
 A[Visitor enters name, selects photos] --> B[Consent checked]
 B -->|No| C[Reject request]
 B -->|Yes| D[Validate upload error, MIME, image and size]
 D -->|Invalid| E[Skip invalid file and show feedback]
 D -->|Valid| F[Generate random filename and store image]
 F --> G[Insert pending photo row]
 G --> H[Admin reviews and approves]
 H --> I[TV slideshow queries approved photos]
```

## Concurrency and privacy
Unique random filenames avoid collision when visitors upload simultaneously. Each photo is inserted as a separate row. Server-side validation is used rather than trusting browser metadata. Explicit consent is recorded and admin approval gates public display. Production should add CSRF protection, rate limits, authenticated visitor IDs and a documented deletion process.
