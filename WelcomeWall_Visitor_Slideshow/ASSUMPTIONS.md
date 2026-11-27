# Assumptions

1. Visitors identify themselves by entering the same name they used previously. This is simple for a demo but names can collide; a verified email/phone or issued visitor token is recommended in production.
2. New uploads are saved immediately but are not shown publicly until an administrator approves them. This reduces the risk of displaying inappropriate or unconsented content.
3. Visitors must confirm they have permission to display every uploaded photo. The venue should also provide a removal contact and policy.
4. Supported formats are JPEG, PNG and WEBP, maximum 5 MB per image.
5. The slideshow advances every 7 seconds and loops continuously.
6. All visitors share one public slideshow screen. Photos are ordered by upload time.
7. Returning visitors can upload additional photos under the matched profile name. If two people share a name, the current simple matching may combine them; production should use a verified unique identifier.
8. Admin login credentials are classroom-demo defaults and must be changed before any public deployment.
