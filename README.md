# FeeTrack — Student Fee Management System

A PHP + MySQL web application for maintaining student records, course fee balances, payments, receipts and collection reports. Designed to run locally using XAMPP.

## Features

- Admin login and logout
- Dashboard with student count, total collection, outstanding balance and monthly collection
- Add, edit, search and view student profiles
- Store course fee, amount paid and outstanding balance
- Maintain fee categories / fee structure
- Record payments through Cash, UPI, Bank Transfer, Card or Cheque
- Automatically generated unique receipt number
- Printable payment receipt
- Date-filtered fee collection report
- Responsive layout for desktop and mobile
- PDO prepared statements, password hashing, session checks and CSRF tokens

## Requirements

- XAMPP (Apache + MySQL + PHP 8.0 or newer recommended)
- Web browser

## Installation (Windows + XAMPP)

1. Extract the `student_fee_management` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Visit `http://localhost/phpmyadmin`.
4. Choose **Import**, select the `database.sql` file from this folder, and click **Import**. The script creates the `student_fee_management` database and tables.
5. Open `config/database.php`. The default XAMPP settings are:
   - Host: `localhost`
   - Database: `student_fee_management`
   - Username: `root`
   - Password: blank
   Change these if your MySQL setup uses a different password.
6. Visit `http://localhost/student_fee_management/setup_admin.php` once to create the demo administrator.
7. Sign in at `http://localhost/student_fee_management/login.php`.
8. **Immediately delete `setup_admin.php`** from the project folder after the admin account is created.

## Demo login

- Email: `admin@feetrack.com`
- Password: `Admin@123`

Change the demo password before using this application with real student data. The starter project does not include a password-change screen; change the admin password using a securely generated PHP `password_hash()` value or add a password-management module.

## Suggested first-use sequence

1. Sign in.
2. Add students from **Students → Add Student**. Enter each student's total course fee.
3. Review or add categories in **Fee Structure**. Fee categories are reference categories; the starter version does not automatically assign individual fee categories to a student's total fee.
4. Record payments from **Fee Payments → Record Payment**.
5. Open the generated receipt and print it.
6. Use **Reports** to filter collections by date.

## Project structure

```text
student_fee_management/
├── assets/
│   └── style.css
├── config/
│   ├── auth.php
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── index.php
├── login.php
├── logout.php
├── setup_admin.php
├── dashboard.php
├── students.php
├── student_form.php
├── student_view.php
├── fee_types.php
├── fee_type_form.php
├── payments.php
├── payment_form.php
├── receipt.php
├── reports.php
├── database.sql
├── ER_DIAGRAM.md
├── DATABASE.md
├── DEPLOYMENT.md
├── GITHUB_GUIDE.md
├── LICENSE
└── .gitignore
```

## Important notes

- This is an educational starter project. Test it with sample data before any real deployment.
- It does not yet include student/parent logins, online payment gateway integration, installment schedules, refunds, fee-category allocation per student, or automated late-fee calculations.
- For public hosting, use HTTPS, strong unique passwords, regular database backups, restricted database credentials and production-grade error logging.
