<?php
// public/edit.php
declare(strict_types=1);
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/RoleRepository.php';
require_once __DIR__ . '/../src/helpers.php';

$id = (int)($_GET['id'] ?? 0);
$user = UserRepository::find($id);
if (!$user) { http_response_code(404); exit('User not found'); }

$roles = RoleRepository::all();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $errors = validateUserInput($_POST);
  if (!$errors) {
    $pwd = $_POST['password'] ?? null;
    if ($pwd === '') { $pwd = null; }
    UserRepository::update($id, $_POST['name'], $_POST['email'], (int)$_POST['role_id'], $pwd);
    header('Location: index.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Edit User</h2>
    <?php if ($errors): ?>
      <div class="error"><?= implode('<br>', array_map('sanitize', $errors)) ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Name</label>
      <input class="input" name="name" value="<?= sanitize($user['name']) ?>" required>
      <label>Email</label>
      <input class="input" name="email" type="email" value="<?= sanitize($user['email']) ?>" required>
      <label>Role</label>
      <select name="role_id" class="input" required>
        <?php foreach ($roles as $r): ?>
          <option value="<?= (int)$r['id'] ?>" <?= ($r['id'] == $user['role_id']) ? 'selected' : '' ?>>
            <?= sanitize($r['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <label>New Password (leave blank to keep current)</label>
      <input class="input-password" name="password" type="password">
      <button class="btn" type="submit">Update</button>
      <a class="link" href="index.php">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
