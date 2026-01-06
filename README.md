# User Management (PHP + MySQL on XAMPP)

CRUD for four roles (Admin, Player, Agent, Club Manager) with normalized tables, secure password hashing, and clean UI.

## Requirements
- XAMPP (Apache, MySQL)
- PHP 8+
- VSCode (for editing)

## Setup
1. Copy `Assignment2usermanagement` to `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (macOS).
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/Assignment2usermanagement/Integrate.php` (creates DB, tables, seeds data).
4. Open the app: `http://localhost/Assignment2usermanagement/public/index.php`.

## Default credentials
- MySQL user: `root`
- MySQL password: (empty)

## Screenshots to include
- phpMyAdmin: database `usermanagementsystem` tables and structure.
- `users` table with 8 rows (2 per role).
- App pages: index, create, edit, view.

## Notes
- Passwords are hashed using `password_hash`.
- All queries use PDO prepared statements.
- Relationships: `users.role_id` → `roles.id`; profile tables → `users.id`.
