<?php
require_once __DIR__ . '/config.php';
$rows = [];
$error = '';
try {
    $pdo = getDB();
    $stmt = $pdo->query('SELECT id, full_name, title, email, template, photo, created_at FROM resumes ORDER BY id DESC');
    $rows = $stmt->fetchAll();
} catch (PDOException $ex) {
    $error = 'Database not connected. Start Apache + MySQL in XAMPP and import database.sql in phpMyAdmin.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Resumes</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">✦ Resume<span>Creator</span></div>
  <nav>
    <a href="index.php">Create Resume</a>
    <a href="my_resumes.php" class="active">My Resumes</a>
  </nav>
</header>

<main class="page">
  <h1 class="page-title">✦ My Saved Resumes</h1>
  <?php if (isset($_GET['deleted'])): ?>
    <p class="status ok">Resume deleted.</p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="status err"><?= e($error) ?></p>
  <?php elseif (!$rows): ?>
    <section class="card"><p>No resumes saved yet. <a href="index.php">Create your first resume</a>.</p></section>
  <?php else: ?>
    <div class="resume-grid">
      <?php foreach ($rows as $r): ?>
        <section class="card resume-item">
          <?php if (!empty($r['photo'])): ?>
            <img class="thumb" src="<?= e($r['photo']) ?>" alt="Photo">
          <?php else: ?>
            <div class="thumb thumb-empty"><?= e(mb_strtoupper(mb_substr($r['full_name'], 0, 1))) ?></div>
          <?php endif; ?>
          <h3><?= e($r['full_name']) ?></h3>
          <p><?= e($r['title']) ?></p>
          <p class="hint"><?= e($r['email']) ?><br>Template: <?= e($r['template']) ?><br>Saved: <?= e($r['created_at']) ?></p>
          <div class="row-actions">
            <a class="btn btn-small btn-primary" href="view_resume.php?id=<?= (int)$r['id'] ?>">View</a>
            <form method="post" action="delete_resume.php" onsubmit="return confirm('Delete this resume?')">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button type="submit" class="btn btn-small btn-ghost">Delete</button>
            </form>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<footer class="footer">Web-Based Resume Creator · PHP · MySQL</footer>
</body>
</html>
