# Database documentation

Database: `student_fee_management`

| Table | Purpose |
|---|---|
| `admins` | Administrator login accounts; passwords are stored as hashes. |
| `students` | Student identity, course, total fee, balance and status. |
| `fee_types` | Configurable fee category reference list and default amounts. |
| `payments` | Individual fee payments, receipt numbers, dates and payment modes. |

## Balance logic

When a student is added, `balance = total_fee`. When a payment is saved, the application checks that the amount is positive and does not exceed the current balance, inserts a payment row, and subtracts the amount from the student's balance inside a database transaction.

When an existing student's total course fee is edited, the application recalculates the balance as `new total fee - sum of recorded payments` (minimum zero).
