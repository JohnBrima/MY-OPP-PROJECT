<?php
// public/create.php
declare(strict_types=1);
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/RoleRepository.php';
require_once __DIR__ . '/../src/helpers.php';

$roles = RoleRepository::all();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $errors = validateUserInput($_POST);
  if (!$errors) {
    UserRepository::create($_POST['name'], $_POST['email'], (int)$_POST['role_id'], $_POST['password'] ?? '');
    header('Location: index.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create User</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>Create User</h2>
    <?php if ($errors): ?>
      <div class="error"><?= implode('<br>', array_map('sanitize', $errors)) ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Name</label>
      <input class="input" name="name" required>
      <label>Email</label>
      <input class="input" name="email" type="email" required>
      <label>Role</label>
      <select name="role_id" class="input" required>
        <option value="">Select role</option>
        <?php foreach ($roles as $r): ?>
          <option value="<?= (int)$r['id'] ?>"><?= sanitize($r['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <label>Password</label>
      <input class="input-password" name="password" type="password" required>
      <button class="btn" type="submit">Save</button>
      <a class="link" href="index.php">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
