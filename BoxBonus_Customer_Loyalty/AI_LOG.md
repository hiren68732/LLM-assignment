# AI interaction log

This file is a starter record. Edit it to match the prompts you actually used and what you personally verified.

1. Prompt: Build a customer loyalty rewards website for a factory selling boxed products, using PHP, MySQL, HTML and CSS.
   - Result: Customer redemption form, points balance, owner dashboard and SQL schema.
   - Review: Checked that all pages use the same database tables.
2. Prompt: Prevent a product code from being reused.
   - Initial issue to watch for: a simple SELECT-then-UPDATE can allow two simultaneous requests to redeem the same code.
   - Fix: Use a transaction and conditional `UPDATE ... WHERE status='unused'`; check affected row count.
3. Prompt: Add returning customer support.
   - Initial issue to watch for: matching by customer name is unreliable because names are not unique.
   - Fix: Use a unique mobile number as the account key.
4. Prompt: Add an owner view of reward activity.
   - Review: Confirm dashboard totals and recent redemptions come from database queries.
5. Prompt: Create sample product codes and setup instructions.
   - Review: Import SQL and test the sample codes manually.

Before submission, add at least two real AI mistakes you personally encountered, how you detected them, and the exact correction. Do not claim an error happened unless you observed it.
