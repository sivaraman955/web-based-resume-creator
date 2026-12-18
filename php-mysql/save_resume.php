<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Only POST allowed']);
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
if ($fullName === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please enter your full name']);
    exit;
}

// ---- Photo upload (optional): validate type + size, random filename ----
$photoPath = '';
if (!empty($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['photo'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Photo upload failed']);
        exit;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Photo must be under 2 MB']);
        exit;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Only JPG, PNG or WEBP photo allowed']);
        exit;
    }
    $newName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $dest = __DIR__ . '/uploads/' . $newName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'message' => 'Could not save photo']);
        exit;
    }
    $photoPath = 'uploads/' . $newName;
}

$dataJson = $_POST['data_json'] ?? '{}';
json_decode($dataJson);
if (json_last_error() !== JSON_ERROR_NONE) {
    $dataJson = '{}';
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO resumes
         (full_name, title, email, phone, location, linkedin, github, summary, skills, photo, template, data_json)
         VALUES (:full_name, :title, :email, :phone, :location, :linkedin, :github, :summary, :skills, :photo, :template, :data_json)'
    );
    $stmt->execute([
        ':full_name' => $fullName,
        ':title'     => trim($_POST['title'] ?? ''),
        ':email'     => trim($_POST['email'] ?? ''),
        ':phone'     => trim($_POST['phone'] ?? ''),
        ':location'  => trim($_POST['location'] ?? ''),
        ':linkedin'  => trim($_POST['linkedin'] ?? ''),
        ':github'    => trim($_POST['github'] ?? ''),
        ':summary'   => trim($_POST['summary'] ?? ''),
        ':skills'    => trim($_POST['skills'] ?? ''),
        ':photo'     => $photoPath,
        ':template'  => trim($_POST['template'] ?? 'royal'),
        ':data_json' => $dataJson,
    ]);
    echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId(), 'message' => 'Resume saved to database']);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Database error. Did you start MySQL and import database.sql?']);
}
