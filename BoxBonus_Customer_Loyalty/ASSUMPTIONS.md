# Assumptions

1. A customer proves a purchase using a unique code hidden inside each product box. This is inexpensive for a factory to print and does not require a POS integration.
2. Every code belongs to one physical package and can be redeemed once.
3. A mobile number is the customer identifier because customers may return and may not have an email address.
4. The customer receives a fixed number of points assigned to the code by the factory.
5. Codes may optionally have an expiry date; the schema supports it.
6. The owner creates codes and distributes them to packaging/production. A generated code must never be reused across boxes.
7. Points are shown as a balance; reward catalogue and redemption of points for gifts are outside this first version.
8. Owner demo login is provided for local assessment only and must be replaced before public deployment.
