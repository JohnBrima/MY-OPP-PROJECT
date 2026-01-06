<?php
// src/RoleRepository.php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

final class RoleRepository {
  public static function all(): array {
    return db()->query("SELECT id, name FROM roles ORDER BY name")->fetchAll();
  }
  public static function findById(int $id): ?array {
    $s = db()->prepare("SELECT id, name FROM roles WHERE id=?");
    $s->execute([$id]);
    $r = $s->fetch();
    return $r ?: null;
  }
}
