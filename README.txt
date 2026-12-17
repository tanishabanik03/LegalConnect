LEGALCONNECT — PROJECT SETUP
============================

PROJECT STRUCTURE
-----------------
admin/       Administrator dashboard and management pages
auth/        Login, registration and in-modal login OTP verification
assets/      CSS and JavaScript
client/      Client dashboard and consultation booking
includes/    Shared header, footer, helpers and mail service
lawyer/      Lawyer dashboard and profile management
payment/     Razorpay checkout and payment verification
uploads/     Uploaded lawyer profile images
config.php   Database, mail and Razorpay configuration
db.php       Database connection and shared application bootstrap
database.sql Complete database schema and initial administrator record

INSTALLATION (LARAGON / XAMPP)
------------------------------
1. Extract the LegalConnect folder into C:\laragon\www\.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import database.sql. It creates legalconnect_db and its tables.
4. Check DB_HOST, DB_USER, DB_PASS, DB_NAME and BASE_URL in config.php.
   For the default folder name, BASE_URL must be /LegalConnect.
5. Open http://localhost/LegalConnect/.

LOGIN DETAILS
-------------
Administrator:
  Email:    tanishabanik.03@gmail.com
  Password: Admin@123
  The administrator must enter the emailed OTP after the password is accepted.

Lawyers:
  Lawyer sign-in uses email and password only (no OTP).
  A lawyer must have an active account and an approved lawyer profile.
  IMPORTANT — PREVIOUS LAWYER ACCOUNTS
  The ZIP supplied for this theme update does not include your old MySQL
  database or a database export. Therefore the exact previously added lawyer
  names and email/usernames are not present in these files and cannot be
  restored or listed without the old database export. Passwords stored using
  password_hash() are one-way hashes and cannot be converted back to their
  original plaintext values. If you still have the old database, export it from
  phpMyAdmin (Export > Quick > SQL) and keep it safe; its lawyer records can be
  migrated, and passwords can remain valid without exposing them.

  Lawyer accounts/passwords from an older database cannot be listed here:
  the uploaded ZIP did not contain the original database export. Passwords
  stored by this application are one-way hashes and cannot be read back.
  The new database.sql does not invent or seed old lawyer/client accounts.
  Accounts created by Admin > Manage Lawyers are initialized with password
  Lawyer@123. Change this password after first login. Lawyers who self-register
  choose their own password. Create/approve lawyer accounts in the dashboard.

Clients:
  Clients register through the Registration modal. Client sign-in requires
  password plus a 6-digit OTP sent to the registered email.
  Existing client accounts from a previous database are not included in this
  SQL because the original database export was not supplied. Their passwords
  cannot be recovered from password hashes.

LOGIN / OTP BEHAVIOUR
---------------------
- Client and administrator login: email + password, followed by a 6-digit
  email OTP in the SAME login modal. No separate login verification page.
- Lawyer login: email + password only; no login OTP.
- Lawyer registration does not require OTP; the profile remains pending until
  approved by the administrator.
- Client registration retains email verification.

EMAIL CONFIGURATION
-------------------
The application sends mail through PHPMailer using the values in config.php:
MAIL_HOST, MAIL_PORT, MAIL_USERNAME and MAIL_PASSWORD.
For Gmail, MAIL_PASSWORD must be a Google App Password, not the normal
Google account password. Use a newly generated App Password if delivery fails.
ADMIN_EMAIL is tanishabanik.03@gmail.com.

SECURITY ACTION REQUIRED
------------------------
The uploaded project contained SMTP App Passwords and payment credentials.
They are retained in the local configuration as requested, but because the ZIP
has been shared for troubleshooting, rotate/revoke the exposed Gmail App
Password and Razorpay test key secret before using this project beyond local
testing. Put replacement credentials in config.php only. Do not publish this
file or commit it to a public repository.

RAZORPAY
--------
The current Razorpay configuration remains in config.php. Use valid TEST
credentials for testing checkout. Payment verification is performed server
side using the Razorpay signature.

IMPORTANT
---------
The original full database.sql was NOT present in the supplied ZIP; only a
small email_features_migration.sql file was included. The supplied database.sql
has therefore been reconstructed from the SQL queries and table fields used
by the PHP project. Back up any existing database before importing it.
