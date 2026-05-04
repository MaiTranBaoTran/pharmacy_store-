<?php
require_once __DIR__ . '/../core/Database.php';

class User
{
    public static function findById(int $id): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.id = ? AND u.is_active = 1
            LIMIT 1
        ");

        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = ? AND u.is_active = 1
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function create(array $data): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password_hash, role_id, is_active)
            VALUES (:name, :email, :password_hash, 2, 1)
        ");

        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password_hash' => $data['password_hash']
        ]);
    }

    public static function updateProfile(int $id, array $data): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE users
            SET name = :name,
                email = :email,
                phone = :phone,
                address = :address
            WHERE id = :id
              AND is_active = 1
        ");

        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':id' => $id
        ]);
    }

    public static function updatePassword(int $id, string $passwordHash): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE users
            SET password_hash = :password_hash
            WHERE id = :id
              AND is_active = 1
        ");

        return $stmt->execute([
            ':password_hash' => $passwordHash,
            ':id' => $id
        ]);
    }

    public static function allForAdmin(): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT u.*, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            ORDER BY u.id ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findAnyById(int $id): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findAnyByEmail(string $email): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT u.*, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function createByAdmin(array $data): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, address, password_hash, role_id, is_active)
            VALUES (:name, :email, :phone, :address, :password_hash, :role_id, :is_active)
        ");

        return $stmt->execute([
            ':name' => trim($data['name']),
            ':email' => trim($data['email']),
            ':phone' => trim($data['phone'] ?? ''),
            ':address' => trim($data['address'] ?? ''),
            ':password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role_id' => (int)$data['role_id'],
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
    }

    public static function updateByAdmin(int $id, array $data): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE users
            SET name = :name,
                email = :email,
                phone = :phone,
                address = :address,
                role_id = :role_id,
                is_active = :is_active
            WHERE id = :id
        ");

        return $stmt->execute([
            ':name' => trim($data['name']),
            ':email' => trim($data['email']),
            ':phone' => trim($data['phone'] ?? ''),
            ':address' => trim($data['address'] ?? ''),
            ':role_id' => (int)$data['role_id'],
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
            ':id' => $id
        ]);
    }

    public static function deleteByAdmin(int $id): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function getRoles(): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("SELECT * FROM roles ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}