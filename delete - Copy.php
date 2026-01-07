<?php
// public/delete.php
declare(strict_types=1);
require_once __DIR__ . '/../src/UserRepository.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) { UserRepository::delete($id); }
header('Location: index.php');
exit;
