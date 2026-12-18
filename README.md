# Web-Based Resume Creator

A web application to build a professional resume page by page, preview it live, choose a template, and download it as an A4 PDF.

Built with **HTML, CSS, JavaScript, PHP, MySQL and XAMPP**.

## 🚀 Live Demo

**Try it live:** https://web-based-resume-creator.vercel.app/

## Features

- Multi-page flow: Home → Personal Details & Photo → Summary & Skills → Education → Projects & Experience → Certifications & Languages → Choose Template → Preview & Download
- Empty form fields with helpful "Enter…" placeholder text — no sample data
- Photo upload with replace / remove and show / hide
- 8 professional templates: Royal Blue, Classic ATS, Teal Sidebar, Navy Executive, Minimal Clean, Modern Gradient, Elegant Serif, Compact One-Page
- Live A4 resume preview that updates as you type
- Resume Strength score (0–100) with a live improvement checklist showing exactly what to add next
- One-click Download PDF (self-contained, no external libraries)
- Draft auto-saves in the browser
- PHP/MySQL version: save resumes to a database, list them in "My Resumes", view, print and delete

## Two versions in this repository

### 1. Website version (`index.html`)

A single self-contained HTML file. Just open `index.html` in any browser — no server needed.

### 2. PHP/MySQL version (`php-mysql/`)

Runs on a local XAMPP server with database storage.

**How to run:**

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `php-mysql` folder into `C:\xampp\htdocs\` and rename it to `resume-creator`.
3. Open `localhost/phpmyadmin` → **Import** → select `database.sql` from the folder.
4. Open `localhost/resume-creator` in your browser.
5. Fill your details, choose a template, then **Save to Database** or **Download / Print PDF**.
6. Saved resumes appear under **My Resumes**.

Default database settings (in `php-mysql/config.php`): host `localhost`, user `root`, no password, database `resume_creator` — the standard XAMPP defaults.

## Tech Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP (PDO prepared statements)
- Database: MySQL
- Local server: XAMPP (Apache + MySQL)
