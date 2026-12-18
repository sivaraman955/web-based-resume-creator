# Web-Based Resume Creator (HTML, CSS, JavaScript, PHP, MySQL, XAMPP)

A complete resume creator project. User fills a form, sees a live resume
preview, chooses a professional template, uploads a photo, checks Resume
Strength with improvement suggestions, saves the resume to a MySQL database,
and downloads it as PDF.

## How to run in XAMPP (simple steps)

1. Install **XAMPP** on your laptop (if not already installed).
2. Open **XAMPP Control Panel**.
3. Click **Start** for **Apache**.
4. Click **Start** for **MySQL**.
5. Copy the **`resume-creator`** folder into XAMPP's `htdocs` folder.
   - Windows example: `C:\xampp\htdocs\resume-creator`
6. Open your browser and go to: `http://localhost/phpmyadmin`
7. Click **Import** tab → **Choose File** → select **`database.sql`**
   from the `resume-creator` folder → click **Import / Go**.
   - This creates the `resume_creator` database and `resumes` table.
8. Now open: **`http://localhost/resume-creator`**
9. Click **Load Sample** to see demo data, add your email, phone and photo.
10. Click **Save to Database** to store the resume in MySQL.
11. Click **My Resumes** (top right) to view or delete saved resumes.
12. Click **Download / Print PDF** → choose **Save as PDF** → Save.

> Important: Open the project through `http://localhost/resume-creator`,
> not by double-clicking `index.php`. PHP and MySQL work only through XAMPP.

## If something does not work

- **Page not opening:** Check Apache is started (green) in XAMPP.
- **Save failed / database error:** Check MySQL is started, and you imported
  `database.sql` in phpMyAdmin.
- **Photo not saving:** Use JPG/PNG/WEBP photo under 2 MB.

## Features

- Personal details form with photo upload and photo preview
- Professional summary, skills, education, projects, experience,
  certifications, languages and interests
- Add / remove rows for education, projects and experience
- Live A4 resume preview — updates while typing
- 8 professional templates: Royal Blue, Classic ATS, Teal Sidebar,
  Navy Executive, Minimal Clean, Modern Gradient, Elegant Serif,
  Compact One-Page
- Resume Strength meter with live improvement suggestions
  (click a suggestion to jump to that section)
- Load Sample button with demo details
- Save resume to MySQL database (PHP PDO prepared statements)
- My Resumes page — view saved resume, print PDF, delete resume
- Download / Print PDF using print CSS
- Photo upload validation: file type, 2 MB size limit, random filename
- Output escaping with `htmlspecialchars` for safety

## Project files

| File | Purpose |
|---|---|
| `index.php` | Main page: form, live preview, templates, strength meter |
| `save_resume.php` | Saves resume + photo to MySQL |
| `my_resumes.php` | Lists all saved resumes |
| `view_resume.php` | Shows one saved resume, print PDF |
| `delete_resume.php` | Deletes a saved resume and its photo |
| `config.php` | Database connection (localhost, root, no password) |
| `database.sql` | Creates database and `resumes` table |
| `assets/style.css` | UI design + resume templates + print PDF styles |
| `assets/script.js` | Live preview, templates, strength suggestions, save |
| `uploads/` | Uploaded photos are stored here |

## Technologies used

- **HTML** — page structure and form
- **CSS** — UI design, templates, print/PDF layout
- **JavaScript** — live preview, add/remove rows, resume strength, AJAX save
- **PHP** — server side, photo upload, database operations
- **MySQL** — storing saved resumes
- **XAMPP** — local server (Apache + MySQL + phpMyAdmin)

## Interview explanation (simple lines to say)

> "My project is a Web-Based Resume Creator. I built it using HTML, CSS,
> JavaScript, PHP and MySQL, and I run it locally using XAMPP.
>
> The user enters personal details, skills, education and projects in a form.
> JavaScript shows a live preview while typing. The user can upload a photo
> and choose from professional templates.
>
> There is a Resume Strength meter. It checks missing details like email,
> phone and photo, and gives suggestions to improve the resume.
>
> When the user clicks Save, PHP stores the resume in the MySQL database
> using PDO prepared statements, so it is safe from SQL injection.
> Saved resumes can be viewed and deleted from the My Resumes page.
>
> Finally, the user can download the resume as PDF using the print option."

### Possible questions and short answers

- **What is XAMPP?** "XAMPP is a local server package. It gives Apache for
  PHP, MySQL for database, and phpMyAdmin to manage the database."
- **Why PDO prepared statements?** "For security. It prevents SQL injection
  because user input is sent separately from the SQL query."
- **Where is the photo stored?** "Photo file is stored in the uploads folder
  with a random name, and the file path is stored in the database."
- **How does live preview work?** "JavaScript listens to form input events
  and updates the preview HTML immediately."
- **How is PDF created?** "Using CSS print styles. Only the resume part
  prints, in A4 size, and the browser saves it as PDF."
