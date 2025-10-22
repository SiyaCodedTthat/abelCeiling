Social Platform (PHP + MySQL)

Overview
- A simple social media platform with registration/login, timeline posts with images, profiles, user search, and private messaging. Includes forgot/reset password.

Requirements
- PHP 8.1+
- MySQL 8.0+
- Web server configured to serve the /public directory (e.g., Apache/Nginx). For quick testing, you can run PHP's built-in server.

Setup
1) Database
- Create the database and tables:
  - Import assets/database.sql into your MySQL server (e.g., via phpMyAdmin or mysql CLI):
    mysql -u root -p < assets/database.sql
  - Or manually: CREATE DATABASE social_db CHARACTER SET utf8mb4; then USE social_db; then source the file.

2) Configure DB connection
- Copy includes/config.php to includes/config.local.php and set your DB credentials:
  <?php
  return [
    'db' => [
      'host' => '127.0.0.1',
      'port' => 3306,
      'name' => 'social_db',
      'user' => 'root',
      'pass' => 'your_password',
    ],
    'base_url' => 'http://localhost:8000',
  ];

3) Serve the app
- From the project root (the folder that contains public/), run:
  php -S 127.0.0.1:8000 -t public
- Then open http://127.0.0.1:8000 in your browser.

Features
- Registration: full name, email (unique), password (hashed), optional profile picture upload.
- Login/Logout: session-based; CSRF tokens on forms and APIs.
- Forgot/Reset Password: token-based; for demo, the link is shown in a flash message.
- Dashboard: create posts with optional image; list recent posts in reverse chronological order.
- Profile: view/edit display name and profile picture.
- Public user profile: view other users' posts but cannot edit.
- Search: live search for users by name/display name/email.
- Messaging: one-to-one private messages with simple polling.

Security
- Password hashing with password_hash.
- Prepared statements everywhere.
- CSRF protection for forms and JSON APIs via header.
- Output escaping with helper e().
- Server-side validation and file upload validation (MIME and size).

Testing the app
- Register a new account using your details; upload a profile image if desired.
- Create a couple of posts with and without images.
- Use Search to find your own account or others (create a second account for messaging tests).
- Start a conversation and exchange a few messages; the conversation will auto-refresh.

Folders
- includes/: PHP includes (bootstrap, DB, helpers)
- public/: Public pages (route entry points)
- api/: Form handlers and JSON endpoints
- css/: Stylesheet
- js/: Front-end JS
- uploads/: Uploaded media (ignored by git)
- assets/: Static assets and SQL schema

Notes
- This project avoids any CSS frameworks per requirements.
- For production, configure HTTPS and environment secrets out of the repo.
