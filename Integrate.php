<?php
declare(strict_types=1);

// XAMPP defaults (update if you changed root password)
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbName = 'usermanagementsystem';

function pdo(string $dsn, string $user, string $pass): PDO {
  return new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
}

try {
  // Connect and create DB
  $pdo = pdo("mysql:host=$host;charset=utf8mb4", $user, $pass);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

  // Connect to DB
  $pdo = pdo("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass);

  // Tables
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS roles (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(50) NOT NULL UNIQUE
    );

    CREATE TABLE IF NOT EXISTS users (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      email VARCHAR(150) NOT NULL UNIQUE,
      role_id INT NOT NULL,
      password_hash VARCHAR(255) NOT NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at DATETIME NULL DEFAULT NULL,
      FOREIGN KEY (role_id) REFERENCES roles(id)
    );

    CREATE TABLE IF NOT EXISTS admin_profiles (
      user_id INT PRIMARY KEY,
      super_privileges TINYINT(1) NOT NULL DEFAULT 0,
      notes TEXT NULL,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE IF NOT EXISTS player_profiles (
      user_id INT PRIMARY KEY,
      position VARCHAR(50) NULL,
      club VARCHAR(100) NULL,
      agent_email VARCHAR(150) NULL,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE IF NOT EXISTS agent_profiles (
      user_id INT PRIMARY KEY,
      agency_name VARCHAR(100) NULL,
      license_number VARCHAR(50) NULL,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE IF NOT EXISTS club_manager_profiles (
      user_id INT PRIMARY KEY,
      club_name VARCHAR(100) NULL,
      department VARCHAR(100) NULL,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );
  ");

  // Seed roles once
  $count = (int)$pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
  if ($count === 0) {
    $pdo->exec("INSERT INTO roles (name) VALUES ('Admin'), ('Player'), ('Agent'), ('Club Manager')");
  }

  // Helper: role id
  $roleId = function(string $name) use ($pdo): int {
    $s = $pdo->prepare("SELECT id FROM roles WHERE name=?");
    $s->execute([$name]);
    return (int)$s->fetch()['id'];
  };

  // Users (2 per role)
  $users = [
    ['John Brima','johnbrima@gmail.com','Admin','AdminPass1!'],
    ['Susan Kamara','susankamara@gmail.com','Admin','AdminPass2!'],

    ['Yusif Sillah','yusifsillah@gmail.com','Player','PlayerPass1!'],
    ['Amara Bangura','amarabangura@gmail.com','Player','PlayerPass2!'],

    ['Mohamed Bangura','mohamedbangura@gmail.com','Agent','AgentPass1!'],
    ['Isatu Minnah','isatuminnah@gmail.com','Agent','AgentPass2!'],

    ['Lamarana Bangura','lamaranabangura@gmail.com','Club Manager','ManagerPass1!'],
    ['Abdul Sam','abdulsam@gmail.com','Club Manager','ManagerPass2!'],
  ];

  // Insert users if not present
  $insertUser = $pdo->prepare("INSERT INTO users (name,email,role_id,password_hash) VALUES (?,?,?,?)");
  foreach ($users as [$name,$email,$role,$plain]) {
    $chk = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $chk->execute([$email]);
    if (!$chk->fetch()) {
      $insertUser->execute([$name, $email, $roleId($role), password_hash($plain, PASSWORD_DEFAULT)]);
    }
  }

  // Profiles
  // Admin
  $adm1 = (int)$pdo->query("SELECT id FROM users WHERE email='johnbrima@gmail.com'")->fetch()['id'];
  $adm2 = (int)$pdo->query("SELECT id FROM users WHERE email='susankamara@gmail.com'")->fetch()['id'];
  $pdo->prepare("INSERT IGNORE INTO admin_profiles (user_id, super_privileges, notes) VALUES (?,?,?)")->execute([$adm1, 1, 'System-wide oversight']);
  $pdo->prepare("INSERT IGNORE INTO admin_profiles (user_id, super_privileges, notes) VALUES (?,?,?)")->execute([$adm2, 0, 'Ops admin']);

  // Player
  $pl1 = (int)$pdo->query("SELECT id FROM users WHERE email='yusifsillah@gmail.com'")->fetch()['id'];
  $pl2 = (int)$pdo->query("SELECT id FROM users WHERE email='amarabangura@gmail.com'")->fetch()['id'];
  $pdo->prepare("INSERT IGNORE INTO player_profiles (user_id, position, club, agent_email) VALUES (?,?,?,?)")
      ->execute([$pl1, 'Striker', 'Freetown FC', 'mohamedbangura@gmail.com']);
  $pdo->prepare("INSERT IGNORE INTO player_profiles (user_id, position, club, agent_email) VALUES (?,?,?,?)")
      ->execute([$pl2, 'Midfielder', 'Calaba Town FC', 'isatuminnah@gmail.com']);

  // Agent
  $ag1 = (int)$pdo->query("SELECT id FROM users WHERE email='mohamedbangura@gmail.com'")->fetch()['id'];
  $ag2 = (int)$pdo->query("SELECT id FROM users WHERE email='isatuminnah@gmail.com'")->fetch()['id'];
  $pdo->prepare("INSERT IGNORE INTO agent_profiles (user_id, agency_name, license_number) VALUES (?,?,?)")
      ->execute([$ag1, 'West Coast Talent', 'AG-2024-100']);
  $pdo->prepare("INSERT IGNORE INTO agent_profiles (user_id, agency_name, license_number) VALUES (?,?,?)")
      ->execute([$ag2, 'East Sports SL', 'AG-2025-089']);

  // Club Manager
  $cm1 = (int)$pdo->query("SELECT id FROM users WHERE email='lamaranabangura@gmail.com'")->fetch()['id'];
  $cm2 = (int)$pdo->query("SELECT id FROM users WHERE email='abdulsam@gmail.com'")->fetch()['id'];
  $pdo->prepare("INSERT IGNORE INTO club_manager_profiles (user_id, club_name, department) VALUES (?,?,?)")
      ->execute([$cm1, 'Freetown FC', 'Operations']);
  $pdo->prepare("INSERT IGNORE INTO club_manager_profiles (user_id, club_name, department) VALUES (?,?,?)")
      ->execute([$cm2, 'Calaba Town FC', 'Talent Management']);

  echo '<h2>Database setup complete.</h2>';
  echo '<p>DB usermanagementsystem  created with tables and sample data.</p>';
  echo '<p><a href="public/index.php">Open the app</a></p>';
} catch (Throwable $e) {
  http_response_code(500);
  echo '<h2>Setup failed</h2><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
