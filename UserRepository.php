<?php
// src/UserRepository.php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

final class UserRepository {
  public static function all(): array {
    $sql = "SELECT u.id, u.name, u.email, r.name AS role, u.created_at, u.updated_at
            FROM users u JOIN roles r ON u.role_id = r.id
            ORDER BY u.id DESC";
    return db()->query($sql)->fetchAll();
  }

  public static function find(int $id): ?array {
    $sql = "SELECT u.*, r.name AS role FROM users u JOIN roles r ON u.role_id=r.id WHERE u.id=?";
    $s = db()->prepare($sql);
    $s->execute([$id]);
    $u = $s->fetch();
    return $u ?: null;
  }

  public static function create(string $name, string $email, int $roleId, string $passwordPlain): int {
    $hash = password_hash($passwordPlain, PASSWORD_DEFAULT);
    $s = db()->prepare("INSERT INTO users (name,email,role_id,password_hash) VALUES (?,?,?,?)");
    $s->execute([$name, $email, $roleId, $hash]);
    return (int) db()->lastInsertId();
  }

  public static function update(int $id, string $name, string $email, int $roleId, ?string $passwordPlain): void {
    if ($passwordPlain !== null && $passwordPlain !== '') {
      $hash = password_hash($passwordPlain, PASSWORD_DEFAULT);
      $sql = "UPDATE users SET name=?, email=?, role_id=?, password_hash=?, updated_at=NOW() WHERE id=?";
      $args = [$name, $email, $roleId, $hash, $id];
    } else {
      $sql = "UPDATE users SET name=?, email=?, role_id=?, updated_at=NOW() WHERE id=?";
      $args = [$name, $email, $roleId, $id];
    }
    $s = db()->prepare($sql);
    $s->execute($args);
  }

  public static function delete(int $id): void {
    $s = db()->prepare("DELETE FROM users WHERE id=?");
    $s->execute([$id]);
  }
}
