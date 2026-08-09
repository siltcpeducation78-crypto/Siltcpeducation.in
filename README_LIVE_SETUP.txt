SILTCP LIVE BACKEND SETUP
==========================
1. Upload ALL files to the same hosting folder as index.html.
2. In cPanel -> MySQL Databases, create a MySQL database and user; give the user ALL PRIVILEGES.
3. Copy config.example.php to config.php and enter the real database name/user/password.
4. Import database.sql into phpMyAdmin.
5. Open https://SILTCPEDUCATION.IN/setup.php
6. Create your first Employee ID and password (minimum 8 characters).
7. DELETE setup.php from hosting immediately after successful setup.
8. Employee Login now uses password_hash/password_verify and PHP sessions.
9. Certificate Verification reads from the certificates table.
10. Add certificate records in phpMyAdmin, for example:
   INSERT INTO certificates(certificate_no,student_name,course,issue_date)
   VALUES('SILTCP-0001','Student Name','Computer Education','2026-08-08');

IMPORTANT SECURITY:
- Never put employee passwords in index.html.
- Keep config.php private and do not publish it.
- Use HTTPS on SILTCPEDUCATION.IN.
- Change the first employee password after setup if needed.
