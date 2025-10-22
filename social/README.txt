Social - Simple PHP/MySQL Social Platform
=======================================

Requirements
------------
- PHP 8.1+
- MySQL 8+
- Web server (Apache/Nginx) or PHP built-in server

Setup
-----
1) Create database and tables:
   - Import the SQL: schema.sql
     mysql -u root -p < schema.sql

2) Configure DB connection:
   - Edit includes/config.php and set DB_HOST, DB_NAME, DB_USER, DB_PASS

3) Run locally using PHP built-in server:
   - From the social folder, run:
     php -S localhost:8000
   - Then visit: http://localhost:8000/

4) Create a test account:
   - Click Register, fill in full name, email, password, optional profile picture

Features
--------
- Registration with unique email, password hashing (password_hash)
- Login/Logout, Session handling using $_SESSION
- Forgot password with token (demo link shown on screen) and reset
- Dashboard timeline: create text posts with optional image, newest first
- Profile page: view/edit display name and profile picture, user posts summary
- Search users by name or email, view other public profiles
- 1-1 Messaging: start a conversation and exchange text messages
- JS enhancements: client validation hints, image previews, auto-scroll thread, live-search submit
- Security: parameterized queries (PDO), CSRF tokens, output escaping, upload validation

Folders
-------
- includes/ : bootstrap/config/db/session/csrf/helpers/auth
- css/      : styles.css (+ placeholder avatar.png)
- js/       : app.js
- uploads/  : profiles/ and posts/ (created automatically)

Notes
-----
- Email sending is not configured; reset link is shown for demo purposes.
- For production, ensure file permissions and disable APP_DEBUG in config.
- To change the app name, edit APP_NAME in includes/config.php
