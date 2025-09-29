# Login System (Integrated with your template)

## How to run locally (XAMPP)
1. Copy the folder `login-system-with-template` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import `install.sql` to create the database and test user.
5. Open in browser: http://localhost/login-system-with-template/login.php
   - Username: admin
   - Password: 123456

Notes:
- The template's `index.html` was converted to `login.php`. The template JS/CSS are preserved.
- The login form should submit to `auth.php` (adjust form action name in template if needed).
