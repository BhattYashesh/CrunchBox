CRUNCHBOX - CUSTOMER LOYALTY REWARDS SYSTEM
=============================================

TECHNOLOGY
- PHP (Core PHP)
- MySQL
- HTML, CSS, Bootstrap 5, JavaScript
- XAMPP / Apache

INSTALLATION
1. Copy the complete CrunchBox folder into your XAMPP htdocs folder.
   Example: C:\xampp\htdocs\CrunchBox
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Create a MySQL user:
   Username: student
   Host: localhost
   Password: student
   Grant privileges on database student.
   (If the user already exists, do not create it again.)
5. Import database.sql in phpMyAdmin. The SQL creates the database named student.
6. Open: http://localhost/CrunchBox/

FIRST ADMIN SETUP
- On the registration screen select "Admin (first-time setup)".
- Enter the admin's name, email and password.
- Only the first admin account can be created. The Admin choice is hidden after that.
- All future registrations are customer accounts.
- Sign in using the created admin email and password.

CUSTOMER FLOW
- Register as Customer and sign in.
- Admin adds products and generates unique product codes.
- Customer enters the product code, invoice number and uploads bill (JPG/PNG/PDF, max 5 MB).
- Claim is reserved and sent to admin for review.
- Admin approves or rejects the claim.
- Approved claims credit the product's configured points exactly once.
- Customers can view balance, claim history, rewards and redeem points.

ADMIN PAGES
Dashboard, Manage Products, Manage Customers, Purchase Verification,
QR Code Management, Manage Rewards, Reports & Analytics.

NOTES
- Database configuration is in config.php:
  DB_NAME=student, DB_USER=student, DB_PASS=student.
- QR labels are generated in the admin QR Code Management page. The QR rendering
  uses QRCode.js from a CDN, so internet access is required to render the QR image.
  The code itself is also displayed for manual entry.
- Bootstrap and Google Fonts are loaded from CDNs, so internet access is needed
  for those remote assets. The application logic runs locally in PHP/MySQL.
- Uploaded bills are stored in uploads/bills/. Keep this folder writable by PHP.
- For a production deployment, enable HTTPS, configure upload permissions,
  back up the database and restrict access to the first-admin setup procedure.
- Invoice number duplicate checking is global, as a submitted invoice should not
  be reused by another account.
