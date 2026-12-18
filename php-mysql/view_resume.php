<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$row = null;
$error = '';
try {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM resumes WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        $error = 'Resume not found.';
    }
} catch (PDOException $ex) {
    $error = 'Database not connected. Start MySQL in XAMPP and import database.sql.';
}
$data = $row ? (json_decode($row['data_json'] ?? '{}', true) ?: []) : [];
function lines($text) {
    return array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$text)));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $row ? e($row['full_name']) . ' - Resume' : 'View Resume' ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar no-print">
  <div class="brand">✦ Resume<span>Creator</span></div>
  <nav>
    <a href="index.php">Create Resume</a>
    <a href="my_resumes.php">My Resumes</a>
  </nav>
</header>

<main class="page">
  <?php if ($error): ?>
    <p class="status err"><?= e($error) ?></p>
  <?php else: ?>
    <div class="preview-actions no-print">
      <button type="button" class="btn btn-dark" onclick="window.print()">Download / Print PDF</button>
      <a class="btn btn-primary" href="my_resumes.php">Back to My Resumes</a>
    </div>
    <div class="a4-wrap">
      <article class="resume tpl-<?= e($row['template'] ?: 'royal') ?>">
        <header class="r-head">
          <?php if (!empty($row['photo']) && $row['template'] !== 'classic'): ?>
            <img class="r-photo" src="<?= e($row['photo']) ?>" alt="Photo">
          <?php endif; ?>
          <div>
            <h1><?= e($row['full_name']) ?></h1>
            <p class="r-title"><?= e($row['title']) ?></p>
            <p class="r-contact">
              <?= e(implode(' · ', array_filter([$row['email'], $row['phone'], $row['location'], $row['linkedin'], $row['github']]))) ?>
            </p>
          </div>
        </header>

        <?php if (!empty($row['summary'])): ?>
          <section><h2>Professional Summary</h2><p><?= e($row['summary']) ?></p></section>
        <?php endif; ?>

        <?php if (!empty($row['skills'])): ?>
          <section><h2>Skills</h2>
            <div class="chips">
              <?php foreach (array_filter(array_map('trim', explode(',', $row['skills']))) as $s): ?>
                <span><?= e($s) ?></span>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>

        <?php foreach (['education' => 'Education', 'projects' => 'Projects', 'experience' => 'Experience'] as $key => $label): ?>
          <?php if (!empty($data[$key]) && is_array($data[$key])): ?>
            <section><h2><?= e($label) ?></h2>
              <?php foreach ($data[$key] as $item): ?>
                <?php if (empty($item['heading']) && empty($item['sub'])) continue; ?>
                <div class="r-item">
                  <div class="r-item-head"><strong><?= e($item['heading'] ?? '') ?></strong><span><?= e($item['meta'] ?? '') ?></span></div>
                  <?php if (!empty($item['sub'])): ?><p class="r-sub"><?= e($item['sub']) ?></p><?php endif; ?>
                  <?php if (!empty($item['desc'])): ?><p><?= e($item['desc']) ?></p><?php endif; ?>
                </div>
              <?php endforeach; ?>
            </section>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!empty($data['certifications'])): ?>
          <section><h2>Certifications</h2>
            <ul><?php foreach (lines($data['certifications']) as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul>
          </section>
        <?php endif; ?>

        <?php if (!empty($data['languages']) || !empty($data['interests'])): ?>
          <section><h2>Languages &amp; Interests</h2>
            <?php if (!empty($data['languages'])): ?><p><strong>Languages:</strong> <?= e($data['languages']) ?></p><?php endif; ?>
            <?php if (!empty($data['interests'])): ?><p><strong>Interests:</strong> <?= e($data['interests']) ?></p><?php endif; ?>
          </section>
        <?php endif; ?>
      </article>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
