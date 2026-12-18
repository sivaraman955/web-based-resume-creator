<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Web-Based Resume Creator</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">✦ Resume<span>Creator</span></div>
  <nav>
    <a href="index.php" class="active">Create Resume</a>
    <a href="my_resumes.php">My Resumes</a>
  </nav>
</header>

<section class="hero">
  <p class="sparkle">✦ Web-Based Resume Creator</p>
  <h1>Create a professional resume in minutes</h1>
  <p>Fill the form, see live preview, choose a template, save to MySQL database, and download as PDF.</p>
  <div class="hero-actions">
    <button type="button" class="btn btn-light" id="loadSampleBtn">Load Sample</button>
    <button type="button" class="btn btn-outline" id="clearBtn">Clear</button>
  </div>
</section>

<main class="layout">
  <!-- ================= FORM ================= -->
  <form id="resumeForm" class="form-col" enctype="multipart/form-data" autocomplete="off">

    <section class="card" id="sec-personal">
      <h2>✦ Personal Details</h2>
      <div class="photo-row">
        <div class="photo-preview" id="photoPreview">Photo</div>
        <div>
          <label class="btn btn-small" for="photoInput">Upload Photo</label>
          <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/webp" hidden>
          <button type="button" class="btn btn-small btn-ghost" id="removePhotoBtn">Remove</button>
          <p class="hint">JPG / PNG / WEBP, under 2 MB</p>
        </div>
      </div>
      <div class="grid2">
        <label>Full Name *<input type="text" id="full_name" placeholder="Your full name"></label>
        <label>Job Title<input type="text" id="title" placeholder="Full Stack Developer"></label>
        <label>Email<input type="email" id="email" placeholder="you@example.com"></label>
        <label>Phone<input type="tel" id="phone" placeholder="+91 98765 43210"></label>
        <label>Location<input type="text" id="location" placeholder="City, State"></label>
        <label>LinkedIn<input type="text" id="linkedin" placeholder="linkedin.com/in/you"></label>
        <label>GitHub<input type="text" id="github" placeholder="github.com/you"></label>
      </div>
    </section>

    <section class="card" id="sec-summary">
      <h2>✦ Professional Summary</h2>
      <textarea id="summary" rows="3" placeholder="2-3 lines about you, your skills and your goal"></textarea>
    </section>

    <section class="card" id="sec-skills">
      <h2>✦ Skills</h2>
      <textarea id="skills" rows="2" placeholder="Python, HTML, CSS, JavaScript, MySQL (comma separated)"></textarea>
    </section>

    <section class="card" id="sec-education">
      <h2>✦ Education</h2>
      <div id="educationList"></div>
      <button type="button" class="btn btn-small" data-add="education">+ Add Education</button>
    </section>

    <section class="card" id="sec-projects">
      <h2>✦ Projects</h2>
      <div id="projectsList"></div>
      <button type="button" class="btn btn-small" data-add="projects">+ Add Project</button>
    </section>

    <section class="card" id="sec-experience">
      <h2>✦ Experience</h2>
      <div id="experienceList"></div>
      <button type="button" class="btn btn-small" data-add="experience">+ Add Experience</button>
    </section>

    <section class="card" id="sec-more">
      <h2>✦ Certifications, Languages &amp; Interests</h2>
      <label>Certifications<textarea id="certifications" rows="2" placeholder="One per line"></textarea></label>
      <div class="grid2">
        <label>Languages<input type="text" id="languages" placeholder="Tamil, English"></label>
        <label>Interests<input type="text" id="interests" placeholder="AI, Video Editing"></label>
      </div>
    </section>

    <section class="card" id="sec-template">
      <h2>✦ Choose Template</h2>
      <div class="templates" id="templatePicker">
        <button type="button" class="tpl selected" data-template="royal"><i class="sw royal"></i>Royal Blue</button>
        <button type="button" class="tpl" data-template="classic"><i class="sw classic"></i>Classic ATS</button>
        <button type="button" class="tpl" data-template="teal"><i class="sw teal"></i>Teal Sidebar</button>
        <button type="button" class="tpl" data-template="navy"><i class="sw navy"></i>Navy Executive</button>
        <button type="button" class="tpl" data-template="minimal"><i class="sw minimal"></i>Minimal Clean</button>
        <button type="button" class="tpl" data-template="gradient"><i class="sw gradient"></i>Modern Gradient</button>
        <button type="button" class="tpl" data-template="serif"><i class="sw serif"></i>Elegant Serif</button>
        <button type="button" class="tpl" data-template="compact"><i class="sw compact"></i>Compact One-Page</button>
      </div>
      <p class="hint">Classic ATS template hides photo — good for online job portals.</p>
    </section>
  </form>

  <!-- ================= PREVIEW ================= -->
  <aside class="preview-col">
    <section class="card strength-card">
      <div class="strength-head">
        <h2>Resume Strength</h2>
        <strong id="strengthPct">0%</strong>
      </div>
      <div class="meter"><div id="strengthBar"></div></div>
      <p class="hint" id="strengthMsg">Fill the form to improve your resume.</p>
      <ul class="suggestions" id="suggestions"></ul>
    </section>

    <div class="preview-actions">
      <button type="button" class="btn btn-primary" id="saveBtn">Save to Database</button>
      <button type="button" class="btn btn-dark" id="printBtn">Download / Print PDF</button>
    </div>
    <p class="status" id="statusMsg" role="status"></p>

    <div class="a4-wrap">
      <article id="resumePreview" class="resume tpl-royal"></article>
    </div>
  </aside>
</main>

<footer class="footer">Web-Based Resume Creator · HTML · CSS · JavaScript · PHP · MySQL · XAMPP</footer>
<script src="assets/script.js"></script>
</body>
</html>
