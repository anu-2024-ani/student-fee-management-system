# Razorpay integration setup

## What is implemented

- Server creates a Razorpay order using the secret key (never from browser JavaScript).
- Checkout is opened using Razorpay's hosted Checkout.js.
- Server verifies the HMAC-SHA256 signature returned by Checkout.
- A verified payment is inserted once, linked to its installment, and the installment and student balances are updated inside a transaction.
- Duplicate browser callbacks are checked using the unique `gateway_payment_id` field.

## Configure test mode

1. Create a Razorpay account and open its Dashboard.
2. Switch to **Test Mode**.
3. Generate API keys.
4. Put the Test Key ID and Test Key Secret into `config/razorpay.php`.
5. Ensure the PHP cURL extension is enabled.
6. Run a test payment against an installment.

Do not publish your secret key. Do not use live keys in a public GitHub repository. For live payments, complete the gateway's merchant activation requirements and use HTTPS.

## Important production hardening

This is a learning/demo integration, not a substitute for a full payment operations setup. Before accepting real student payments:

- Configure a Razorpay webhook for captured payments and verify the webhook signature using a separate webhook secret.
- Reconcile orders, payments, refunds and settlements against the gateway dashboard.
- Add refund and payment-reversal workflows so a refund can correctly restore the installment/student balance.
- Store secrets in environment variables or a secrets manager.
- Use HTTPS, secure session cookie settings, strong admin credentials and regular database backups.
- Confirm current Razorpay API and account requirements in the official Razorpay documentation.
