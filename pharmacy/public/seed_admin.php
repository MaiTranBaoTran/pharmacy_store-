<?php
require_once __DIR__ . '/../app/core/Database.php';

$pdo = Database::pdo();

$full_name = 'Administrator';
$email = 'admin@pharmacy.local';
$plain_password = 'Admin@12345';

/**
 * 1. Kiểm tra xem admin đã tồn tại chưa
 */
$check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$check->execute([$email]);

if ($check->fetch()) {
    echo "Admin already exists.<br>";
    echo "Email: $email<br>";
    echo "Password: $plain_password";
    exit;
}

/**
 * 2. Hash mật khẩu
 */
$password_hash = password_hash($plain_password, PASSWORD_BCRYPT);

/**
 * 3. Lấy role admin
 */
$role = $pdo->query("SELECT id FROM roles WHERE name = 'admin'")->fetch();

if (!$role) {
    die('Role admin not found!');
}

$roleId = (int)$role['id'];

/**
 * 4. Insert admin
 */
$stmt = $pdo->prepare("
    INSERT INTO users (full_name, email, password_hash, role_id)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([$full_name, $email, $password_hash, $roleId]);

echo "Admin created successfully.<br>";
echo "Email: $email<br>";
echo "Password: $plain_password";
