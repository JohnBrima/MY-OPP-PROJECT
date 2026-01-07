<?php
// public/index.php
declare(strict_types=1);
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/helpers.php';

$users = UserRepository::all();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>user management System</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="board">
    <h1>User Management system</h1>
    <p>CRUD for Admin, Player, Agent, Club Manager.</p>
    <div class="actions">
      <a class="btn" href="create.php">Create a User</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= sanitize((string)$u['id']) ?></td>
            <td><?= sanitize($u['name']) ?></td>
            <td><?= sanitize($u['email']) ?></td>
            <td><?= sanitize($u['role']) ?></td>
            <td><?= sanitize($u['created_at']) ?></td>
            <td class="actions">
              <a class="link" href="view.php?id=<?= (int)$u['id'] ?>">View</a>
              <a class="link" href="edit.php?id=<?= (int)$u['id'] ?>">Edit</a>
              <a class="link" href="delete.php?id=<?= (int)$u['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
