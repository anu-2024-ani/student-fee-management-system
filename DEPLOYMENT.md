# Local deployment checklist

- [ ] Install XAMPP.
- [ ] Copy the project folder into `htdocs`.
- [ ] Start Apache and MySQL.
- [ ] Import `database.sql` through phpMyAdmin.
- [ ] Confirm credentials in `config/database.php`.
- [ ] Run `setup_admin.php` once.
- [ ] Delete `setup_admin.php`.
- [ ] Sign in and add sample student records.
- [ ] Test a partial payment and confirm the balance decreases.
- [ ] Test a payment larger than the balance; it should be rejected.
- [ ] Print a receipt and test the date-filtered report.

For production hosting, configure HTTPS, environment-based database credentials, secure backups, least-privilege database access and server-side error logging. Do not publish real student data or credentials to GitHub.
