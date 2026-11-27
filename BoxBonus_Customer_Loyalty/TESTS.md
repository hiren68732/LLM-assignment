# Manual test plan

Run against a fresh import of `database/schema.sql`.

| Test | Steps | Expected result |
|---|---|---|
| Valid code | Redeem `BOX-DEMO-1001` with a new mobile | Success; 50 points |
| Reuse code | Redeem same code again | Rejected as already redeemed |
| Unknown code | Enter `BOX-FAKE-0000` | Invalid code message |
| Returning user | Redeem second valid code with same mobile | Same account balance increases |
| Balance lookup | Open My rewards and enter mobile | Current points and history appear |
| Owner login | Open admin and log in | Dashboard appears |
| Generate code | Generate a 50 point code | New unique code shown |
| Invalid phone | Submit fewer than 10 digits | Form validation blocks submission |

Results: Not executed in this generated environment. Execute locally and record actual pass/fail results before submission.
