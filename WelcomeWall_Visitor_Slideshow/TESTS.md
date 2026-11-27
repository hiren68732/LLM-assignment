# Manual test plan

Run after importing `database/schema.sql`.

| Test | Steps | Expected result |
|---|---|---|
| Valid upload | Enter name, consent and upload a JPG under 5 MB | File saved; pending photo row created |
| Missing consent | Upload without ticking consent | Request rejected |
| Invalid file | Rename a text file to `.jpg` and upload | MIME/image validation rejects it |
| Oversize file | Upload image larger than 5 MB | File is skipped; helpful error appears |
| Returning visitor | Upload again with same name | Photo attaches to same visitor record |
| Admin moderation | Log in and approve pending photo | Photo becomes approved |
| Slideshow | Open slideshow with approved photo | Image appears and rotates every 7 seconds |
| Delete photo | Delete an item in admin | Database row and file are removed |

Results: Not executed in this generated environment. Execute locally and record actual pass/fail results before submission.
