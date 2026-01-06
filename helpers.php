<?php
// src/helpers.php
declare(strict_types=1);
require_once __DIR__ . '/RoleRepository.php';

function sanitize(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validateUserInput(array $post): array {
  $errors = [];
  if (empty($post['name'])) { $errors[] = 'Name is required.'; }
  if (empty($post['email']) || !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required.';
  }
  if (empty($post['role_id']) || !RoleRepository::findById((int)$post['role_id'])) {
    $errors[] = 'Valid role is required.';
  }
  return $errors;
}
