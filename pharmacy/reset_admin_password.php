<?php
require_once __DIR__ . '/app/core/Database.php';

try {
    $pdo = Database::pdo();

    $newHash = password_hash('Admin@12345', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        UPDATE users
        SET password_hash = :password_hash
        WHERE id = 1
    ");

    $stmt->execute([
        ':password_hash' => $newHash
    ]);

    echo 'Da cap nhat mat khau admin thanh cong.';
} catch (Throwable $e) {
    echo 'Loi: ' . htmlspecialchars($e->getMessage());
}