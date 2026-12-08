DYNAMIC PORTFOLIO WEBSITE - ITEC 311 FINAL PROJECT
==================================================

ADMIN LOGIN
  URL:      http://localhost/portfolio/admin/login.php
  Username: admin
  Password: password123

SETUP (XAMPP / WAMP / Laragon)
  1. Extract this folder into htdocs (e.g. htdocs/portfolio).
  2. Start Apache and MySQL.
  3. In phpMyAdmin, open the Import tab and import database.sql
     (it creates the portfolio_db database, all tables, sample data and the admin user).
  4. If your MySQL credentials are not root with an empty password, edit db.php.
  5. If you already have the old database, import migrate_profile_photo.sql in phpMyAdmin.
     For a fresh setup, database.sql already includes the profile photo column.
  6. Public site:  http://localhost/portfolio/index.php

FEATURES
  - Login with password_verify() and PHP sessions; every admin page checks the session first.
  - Logout destroys the session.
  - CRUD: Personal Info (edit), Skills, Experience, Projects (add / edit / delete).
  - All INSERT / UPDATE / DELETE queries use prepared statements.
  - Server-side validation (e.g. proficiency 1-100, valid dates and URLs).
  - Session flash messages for success / error feedback.
  - CSRF tokens on forms and delete links; output escaped with htmlspecialchars().
  - Responsive admin layout (tables stack on mobile) in admin/admin_style.css.
  - Changes in the dashboard appear immediately on index.php.
  - Profile photo upload (JPG, PNG, WEBP; max 5 MB) from Personal Info.

FILES
  index.php, style.css, db.php, database.sql
  admin/  login.php, logout.php, dashboard.php,
          manage_personal_info.php, process_personal_info.php,
          manage_skills.php, skill_form.php, process_skill.php,
          manage_experience.php, experience_form.php, process_experience.php,
          manage_projects.php, project_form.php, process_project.php,
          admin_style.css, includes/ (auth.php, header.php, footer.php)


IMPORTANT — APPLYING THE REDESIGN
=================================
This archive contains a top-level folder named "portfolio". Copy that entire
folder into C:\xampp\htdocs\ and choose Replace files if Windows asks.
Then visit http://localhost/portfolio/admin/login.php (not an older copied
project folder). The admin stylesheet URL includes a version query to force
a fresh browser load. If Apache serves another folder, the old design will
remain visible. Use Ctrl+F5 after replacing the folder.
