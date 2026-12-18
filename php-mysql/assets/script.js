'use strict';
const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

let currentTemplate = 'royal';
let photoDataUrl = '';

const SECTIONS = {
  education:  { list: 'educationList',  heading: 'Degree / Course', sub: 'College / School', meta: 'Year', desc: 'CGPA / Percentage (optional)' },
  projects:   { list: 'projectsList',   heading: 'Project Name',    sub: 'Technologies Used', meta: 'Year', desc: 'What does this project do?' },
  experience: { list: 'experienceList', heading: 'Job / Internship Title', sub: 'Company Name', meta: 'Duration', desc: 'Your work and achievements' }
};

function addRow(section, values) {
  const cfg = SECTIONS[section];
  const wrap = document.createElement('div');
  wrap.className = 'repeat';
  wrap.dataset.section = section;
  wrap.innerHTML =
    '<button type="button" class="btn btn-small btn-ghost remove">Remove</button>' +
    '<div class="grid2">' +
    '<label>' + cfg.heading + '<input type="text" data-field="heading"></label>' +
    '<label>' + cfg.meta + '<input type="text" data-field="meta"></label>' +
    '</div>' +
    '<label>' + cfg.sub + '<input type="text" data-field="sub"></label>' +
    '<label>' + cfg.desc + '<textarea rows="2" data-field="desc"></textarea></label>';
  if (values) {
    wrap.querySelectorAll('[data-field]').forEach((el) => { el.value = values[el.dataset.field] || ''; });
  }
  wrap.querySelector('.remove').addEventListener('click', () => { wrap.remove(); render(); });
  $(cfg.list).appendChild(wrap);
}

function collectSection(section) {
  return Array.from(document.querySelectorAll('.repeat[data-section="' + section + '"]')).map((row) => {
    const item = {};
    row.querySelectorAll('[data-field]').forEach((el) => { item[el.dataset.field] = el.value.trim(); });
    return item;
  }).filter((i) => i.heading || i.sub || i.desc);
}

function collect() {
  return {
    full_name: $('full_name').value.trim(),
    title: $('title').value.trim(),
    email: $('email').value.trim(),
    phone: $('phone').value.trim(),
    location: $('location').value.trim(),
    linkedin: $('linkedin').value.trim(),
    github: $('github').value.trim(),
    summary: $('summary').value.trim(),
    skills: $('skills').value.trim(),
    certifications: $('certifications').value.trim(),
    languages: $('languages').value.trim(),
    interests: $('interests').value.trim(),
    education: collectSection('education'),
    projects: collectSection('projects'),
    experience: collectSection('experience')
  };
}

function sectionHtml(label, items) {
  if (!items.length) return '';
  return '<section><h2>' + label + '</h2>' + items.map((i) =>
    '<div class="r-item"><div class="r-item-head"><strong>' + esc(i.heading) + '</strong><span>' + esc(i.meta) + '</span></div>' +
    (i.sub ? '<p class="r-sub">' + esc(i.sub) + '</p>' : '') +
    (i.desc ? '<p>' + esc(i.desc) + '</p>' : '') + '</div>'
  ).join('') + '</section>';
}

function render() {
  const d = collect();
  const preview = $('resumePreview');
  preview.className = 'resume tpl-' + currentTemplate;

  if (!d.full_name && !d.summary && !d.skills) {
    preview.innerHTML = '<div class="empty-note"><h2>Your resume preview</h2><p>Start typing in the form, or click <strong>Load Sample</strong>.</p></div>';
    updateStrength(d);
    return;
  }

  const contact = [d.email, d.phone, d.location, d.linkedin, d.github].filter(Boolean).join(' · ');
  const skills = d.skills.split(',').map((s) => s.trim()).filter(Boolean);
  const certs = d.certifications.split('\n').map((s) => s.trim()).filter(Boolean);
  const showPhoto = photoDataUrl && currentTemplate !== 'classic';

  preview.innerHTML =
    '<header class="r-head">' +
      (showPhoto ? '<img class="r-photo" src="' + photoDataUrl + '" alt="Photo">' : '') +
      '<div><h1>' + esc(d.full_name || 'Your Name') + '</h1>' +
      (d.title ? '<p class="r-title">' + esc(d.title) + '</p>' : '') +
      (contact ? '<p class="r-contact">' + esc(contact) + '</p>' : '') +
      '</div></header>' +
    (d.summary ? '<section><h2>Professional Summary</h2><p>' + esc(d.summary) + '</p></section>' : '') +
    (skills.length ? '<section><h2>Skills</h2><div class="chips">' + skills.map((s) => '<span>' + esc(s) + '</span>').join('') + '</div></section>' : '') +
    sectionHtml('Education', d.education) +
    sectionHtml('Projects', d.projects) +
    sectionHtml('Experience', d.experience) +
    (certs.length ? '<section><h2>Certifications</h2><ul>' + certs.map((c) => '<li>' + esc(c) + '</li>').join('') + '</ul></section>' : '') +
    ((d.languages || d.interests)
      ? '<section><h2>Languages &amp; Interests</h2>' +
        (d.languages ? '<p><strong>Languages:</strong> ' + esc(d.languages) + '</p>' : '') +
        (d.interests ? '<p><strong>Interests:</strong> ' + esc(d.interests) + '</p>' : '') + '</section>'
      : '');

  updateStrength(d);
}

const CHECKS = [
  { label: 'Add your full name', pts: 10, target: 'sec-personal', ok: (d) => !!d.full_name },
  { label: 'Add job title', pts: 5, target: 'sec-personal', ok: (d) => !!d.title },
  { label: 'Add email address', pts: 10, target: 'sec-personal', ok: (d) => /.+@.+\..+/.test(d.email) },
  { label: 'Add phone number', pts: 10, target: 'sec-personal', ok: (d) => d.phone.replace(/\D/g, '').length >= 10 },
  { label: 'Upload your photo', pts: 5, target: 'sec-personal', ok: () => !!photoDataUrl },
  { label: 'Add GitHub or LinkedIn link', pts: 5, target: 'sec-personal', ok: (d) => !!(d.github || d.linkedin) },
  { label: 'Write professional summary', pts: 10, target: 'sec-summary', ok: (d) => d.summary.length >= 40 },
  { label: 'Add at least 5 skills', pts: 10, target: 'sec-skills', ok: (d) => d.skills.split(',').filter((s) => s.trim()).length >= 5 },
  { label: 'Add education details', pts: 10, target: 'sec-education', ok: (d) => d.education.length > 0 },
  { label: 'Add at least one project', pts: 15, target: 'sec-projects', ok: (d) => d.projects.length > 0 },
  { label: 'Add certifications', pts: 5, target: 'sec-more', ok: (d) => !!d.certifications },
  { label: 'Add languages and interests', pts: 5, target: 'sec-more', ok: (d) => !!(d.languages && d.interests) }
];

function updateStrength(d) {
  let score = 0;
  const list = $('suggestions');
  list.innerHTML = '';
  CHECKS.forEach((c) => {
    const done = c.ok(d);
    if (done) score += c.pts;
    const li = document.createElement('li');
    li.className = done ? 'done' : '';
    li.innerHTML = '<span>' + (done ? '✓ ' : '○ ') + esc(c.label) + '</span><b>' + (done ? 'Done' : '+' + c.pts + '%') + '</b>';
    if (!done) {
      li.title = 'Click to go to this section';
      li.addEventListener('click', () => {
        const el = $(c.target);
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const field = el.querySelector('input,textarea');
        if (field) setTimeout(() => field.focus(), 400);
      });
    }
    list.appendChild(li);
  });
  $('strengthPct').textContent = score + '%';
  $('strengthBar').style.width = score + '%';
  $('strengthMsg').textContent =
    score >= 90 ? 'Excellent! Your resume is strong and ready to download.' :
    score >= 70 ? 'Good resume. Complete the suggestions below to make it stronger.' :
    score >= 40 ? 'Getting better. Follow the suggestions below.' :
                  'Fill the form to improve your resume.';
}

function setField(id, value) { $(id).value = value || ''; }

function loadSample() {
  setField('full_name', 'Your Name');
  setField('title', 'Full Stack Developer');
  setField('email', '');
  setField('phone', '');
  setField('location', 'Kanchipuram, Tamil Nadu');
  setField('linkedin', 'linkedin.com/in/your-profile');
  setField('github', 'github.com/your-username');
  setField('summary', 'Write a short summary about your skills, interests and projects.');
  setField('skills', 'Python, HTML, CSS, JavaScript, SQL, Flask, FastAPI, Node.js, MySQL, MongoDB, Git, GitHub, Docker, VS Code, XAMPP, Power BI');
  setField('certifications', 'Full Stack Java\nHardware and Networks\nEnglish Typewriting');
  setField('languages', 'Tamil (Native), English (Professional)');
  setField('interests', 'Artificial Intelligence, Full Stack Development, Video Editing');

  Object.keys(SECTIONS).forEach((s) => { $(SECTIONS[s].list).innerHTML = ''; });
  addRow('education', { heading: 'MCA', sub: 'Your College Name', meta: '2025 - Present', desc: '' });
  addRow('education', { heading: 'BCA', sub: 'Sri Sankara Arts and Science College', meta: '2022 - 2025', desc: 'CGPA 7.23' });
  addRow('projects', { heading: 'Your Project Name', sub: 'Python, Flask', meta: '', desc: 'Describe your project, what it does and the technologies used.' });
  addRow('projects', { heading: 'Web-Based Resume Creator', sub: 'HTML, CSS, JavaScript, PHP, MySQL', meta: '', desc: 'User enters details in a form, sees live preview, chooses a template, saves to MySQL database and downloads the resume as PDF.' });
  addRow('experience', {});
  setStatus('Sample loaded. Add your email, phone and photo.', 'ok');
  render();
}

function clearAll() {
  ['full_name','title','email','phone','location','linkedin','github','summary','skills','certifications','languages','interests']
    .forEach((id) => setField(id, ''));
  Object.keys(SECTIONS).forEach((s) => { $(SECTIONS[s].list).innerHTML = ''; addRow(s, {}); });
  removePhoto();
  setStatus('Form cleared.', '');
  render();
}

function removePhoto() {
  photoDataUrl = '';
  $('photoInput').value = '';
  $('photoPreview').innerHTML = 'Photo';
}

function setStatus(msg, kind) {
  const el = $('statusMsg');
  el.textContent = msg;
  el.className = 'status ' + (kind || '');
}

async function saveToDatabase() {
  const d = collect();
  if (!d.full_name) { setStatus('Please enter your full name first.', 'err'); return; }
  const fd = new FormData();
  ['full_name','title','email','phone','location','linkedin','github','summary','skills'].forEach((k) => fd.append(k, d[k]));
  fd.append('template', currentTemplate);
  fd.append('data_json', JSON.stringify({
    education: d.education, projects: d.projects, experience: d.experience,
    certifications: d.certifications, languages: d.languages, interests: d.interests
  }));
  const photoFile = $('photoInput').files[0];
  if (photoFile) fd.append('photo', photoFile);

  setStatus('Saving to database...', '');
  try {
    const res = await fetch('save_resume.php', { method: 'POST', body: fd });
    const out = await res.json();
    if (out.ok) {
      setStatus('✓ Saved to MySQL database (ID ' + out.id + '). See it in My Resumes.', 'ok');
    } else {
      setStatus('Save failed: ' + out.message, 'err');
    }
  } catch (err) {
    setStatus('Save failed. Check Apache + MySQL are running in XAMPP and database.sql is imported.', 'err');
  }
}

// ---- Events ----
document.addEventListener('input', render);
document.querySelectorAll('[data-add]').forEach((btn) => {
  btn.addEventListener('click', () => { addRow(btn.dataset.add, {}); render(); });
});
document.querySelectorAll('#templatePicker .tpl').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#templatePicker .tpl').forEach((b) => b.classList.remove('selected'));
    btn.classList.add('selected');
    currentTemplate = btn.dataset.template;
    render();
  });
});
$('photoInput').addEventListener('change', (e) => {
  const file = e.target.files[0];
  if (!file) return;
  if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
    setStatus('Only JPG, PNG or WEBP photo allowed.', 'err'); removePhoto(); render(); return;
  }
  if (file.size > 2 * 1024 * 1024) {
    setStatus('Photo must be under 2 MB.', 'err'); removePhoto(); render(); return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    photoDataUrl = reader.result;
    $('photoPreview').innerHTML = '<img src="' + photoDataUrl + '" alt="Your photo">';
    setStatus('Photo added.', 'ok');
    render();
  };
  reader.readAsDataURL(file);
});
$('removePhotoBtn').addEventListener('click', () => { removePhoto(); render(); });
$('loadSampleBtn').addEventListener('click', loadSample);
$('clearBtn').addEventListener('click', clearAll);
$('saveBtn').addEventListener('click', saveToDatabase);
$('printBtn').addEventListener('click', () => window.print());

// Start with one empty row in each repeat section
Object.keys(SECTIONS).forEach((s) => addRow(s, {}));
render();
