# Lab 3 · Question 19 — WordPress Blog Website

**Blog name:** BCA Tech Blog  
**Local URL:** `http://localhost:8000/lab3/wordpress/`  
**Admin URL:** `http://localhost:8000/lab3/wordpress/wp-admin/`  
**Admin login:** `admin` / `Admin@12345`

## What was built
- WordPress installed locally under `lab3/wordpress/` (ignored from Git because it is the full CMS core).
- Theme: Twenty Twenty-One (classic theme with custom menu locations).
- Database: MySQL database `wordpress_lab3`.
- 4 published blog posts with categories and featured images:
  - Learning PHP Object-Oriented Programming (Programming)
  - Getting Started with AJAX in Web Pages (Technology)
  - jQuery Effects and Form Validation Tips (Programming)
  - BCA Semester Guide: Subjects, Labs and Projects (College Life)
- 3 published pages: About, Courses, Contact.
- Main Menu assigned to Primary/Footer locations: Home, About, Courses, Contact.
- Custom CSS for header spacing and featured image height.

## Restore the blog on another XAMPP install
1. Download WordPress from https://wordpress.org/latest.zip and extract to `lab3/wordpress/`.
2. Start Apache and MySQL from XAMPP.
3. Create a MySQL database named `wordpress_lab3` with `utf8mb4_unicode_ci`.
4. Import `wordpress_lab3.sql` using phpMyAdmin (or `mysql -u root wordpress_lab3 < wordpress_lab3.sql`).
5. Copy the `uploads/` folder into `lab3/wordpress/wp-content/uploads/`.
6. Copy the `twentytwentyone` theme into `lab3/wordpress/wp-content/themes/` (if not already present).
7. Edit `wp-config.php` with database name `wordpress_lab3`, user `root`, empty password, host `127.0.0.1`, and set:
   ```php
   define('WP_HOME', 'http://localhost:8000/lab3/wordpress');
   define('WP_SITEURL', 'http://localhost:8000/lab3/wordpress');
   ```
8. Start PHP server from the project root:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000 -t .
   ```
9. Open `http://localhost:8000/lab3/wordpress/`.

## Files in this folder
- `wordpress_lab3.sql` — full database export (posts, pages, menus, options, custom CSS).
- `uploads/` — featured images used by the posts.
- `README.md` — this setup guide.
