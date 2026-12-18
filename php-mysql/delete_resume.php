<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_resumes.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT photo FROM resumes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['photo'])) {
            $file = __DIR__ . '/' . $row['photo'];
            if (is_file($file)) {
                unlink($file);
            }
        }
        $del = $pdo->prepare('DELETE FROM resumes WHERE id = :id');
        $del->execute([':id' => $id]);
    } catch (PDOException $ex) {
        // fall through to redirect
    }
}
header('Location: my_resumes.php?deleted=1');
exit;
