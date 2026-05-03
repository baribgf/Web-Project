# BariQuiz - Online Quiz Platform

A mini-project implementation for the Web Programming assignment:
- Admin authentication
- SCQ/MCQ question bank management
- Configurable random quiz sessions
- Automatic grading
- Attempt history and scoring dashboard

## Tech Stack
- PHP 8+
- MySQL 8+
- HTML/CSS/JavaScript

## Setup
1. Create a MySQL database and import [`schema.sql`](schema.sql).
2. Configure environment variables (optional):
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`
3. Run with PHP built-in server from project root:
   ```bash
   php -S localhost:8000
   ```
4. Open:
   - User: `http://localhost:8000/index.php`
   - Admin: `http://localhost:8000/admin/login.php`

## Default Admin
- Username: `admin`
- Password: `admin123`

## Main Structure
- `public/`: user quiz flow pages
- `admin/`: authentication, dashboard, and management pages
- `includes/`: shared PHP utilities
- `assets/`: custom CSS and JS

## Notes
- Random questions are selected once per started session and kept stable until submission.
- SCQ correctness requires the single exact correct answer.
- MCQ correctness requires exact set match with all and only correct answers.
