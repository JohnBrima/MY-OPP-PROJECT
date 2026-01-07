<?php
// public/view.php
declare(strict_types=1);
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/helpers.php';

$id = (int)($_GET['id'] ?? 0);
$user = UserRepository::find($id);
if (!$user) { http_response_code(404); exit('User not found'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View User</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>User Details</h2>
    <p><strong>ID:</strong> <?= sanitize((string)$user['id']) ?></p>
    <p><strong>Name:</strong> <?= sanitize($user['name']) ?></p>
    <p><strong>Email:</strong> <?= sanitize($user['email']) ?></p>
    <p><strong>Role:</strong> <?= sanitize($user['role']) ?></p>
    <p><strong>Created:</strong> <?= sanitize($user['created_at']) ?></p>
    <p><strong>Updated:</strong> <?= sanitize((string)($user['updated_at'] ?? 'N/A')) ?></p>
    <div class="actions">
      <a class="btn" href="edit.php?id=<?= (int)$user['id'] ?>">Edit</a>
      <a class="link" href="index.php">Back</a>
    </div>
  </div>
</div>
</body>
</html>
