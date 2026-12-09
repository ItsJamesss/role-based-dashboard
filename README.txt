DOCUNEST ROLE-BASED DASHBOARD - XAMPP INSTALLATION

REQUIREMENTS
- XAMPP with Apache and MySQL/MariaDB
- PHP 8.0+ (PHP 8.2 recommended)
- A modern browser

INSTALL
1. Extract the ZIP. Copy the contents inside the docunest_rbac folder into:
   C:\\xampp\\htdocs\\docunest
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import database/schema.sql (or open SQL tab and run its contents).
5. Check config/database.php. Default XAMPP values are host 127.0.0.1,
   database docunest, user root, blank password.
6. Visit http://localhost/docunest/setup.php
7. Create the first administrator account.
8. DELETE setup.php after creating the administrator.
9. Visit http://localhost/docunest/login.php

BASE URL
The application detects whether it is installed in a subfolder (such as
/docunest) or directly in the web root. The recommended XAMPP location is
C:\\xampp\\htdocs\\docunest.

ROLES
- Admin: full management, create accounts, add puroks, see all records.
- Staff: residents, households, certificate requests, announcements.
- Resident: own certificate requests, personal profile, announcements.

SECURITY NOTES
- Passwords are stored using password_hash().
- Database queries use PDO prepared statements where user input is involved.
- Protected pages check session and role on the server.
- Forms use CSRF tokens.
- Create staff/admin accounts from Admin > User Management.
- Public registration creates resident accounts only.
- This is a starter implementation. Before production deployment, add HTTPS,
  backups, audit logging, resident identity verification, rate limiting,
  password reset workflow, and stricter record-level authorization.

DATABASE RELATIONSHIPS
- users 1-to-1 optional residents
- residents linked optionally to puroks
- households link to residents through household_members
- certificate_requests belong to users and may be processed by a staff/admin
- announcements are authored by a user

NOTE ABOUT EXISTING DOCUNEST DATABASE
This starter schema is separate from your existing database design. Back up
your database before importing. Do not import over an existing production
database without checking table names and relationships.
