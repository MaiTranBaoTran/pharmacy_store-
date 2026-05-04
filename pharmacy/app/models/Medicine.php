<?php

require_once __DIR__ . '/../core/Database.php';

class Medicine
{
    public static function all()
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT *
            FROM medicines
            ORDER BY id ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function featured($limit = 8)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM medicines
            ORDER BY id ASC
            LIMIT ?
        ");

        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function allWithStock()
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT 
                m.*,
                COALESCE(SUM(
                    CASE 
                        WHEN b.expiry_date >= CURDATE() THEN b.quantity
                        ELSE 0
                    END
                ), 0) AS stock
            FROM medicines m
            LEFT JOIN batches b ON b.medicine_id = m.id
            GROUP BY m.id
            ORDER BY m.id ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM medicines
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function findById($id)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM medicines
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function search($keyword)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM medicines
            WHERE name LIKE ?
            ORDER BY name ASC
        ");

        $stmt->execute(["%$keyword%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            INSERT INTO medicines (
                name,
                unit,
                price,
                description,
                uses,
                dosage,
                note
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            trim($data['name'] ?? ''),
            trim($data['unit'] ?? ''),
            (float)($data['price'] ?? 0),
            trim($data['description'] ?? ''),
            trim($data['uses'] ?? ''),
            trim($data['dosage'] ?? ''),
            trim($data['note'] ?? '')
        ]);
    }

    public static function update($id, $data)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE medicines
            SET
                name = ?,
                unit = ?,
                price = ?,
                description = ?,
                uses = ?,
                dosage = ?,
                note = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            trim($data['name'] ?? ''),
            trim($data['unit'] ?? ''),
            (float)($data['price'] ?? 0),
            trim($data['description'] ?? ''),
            trim($data['uses'] ?? ''),
            trim($data['dosage'] ?? ''),
            trim($data['note'] ?? ''),
            $id
        ]);
    }

    public static function delete($id)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            DELETE FROM medicines
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    public static function deleteById($id)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            DELETE FROM medicines
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    public static function searchPaginate($keyword, $limit, $offset)
    {
        $pdo = Database::pdo();

        if ($keyword) {
            $stmt = $pdo->prepare("
                SELECT *
                FROM medicines
                WHERE name LIKE ?
                ORDER BY id ASC
                LIMIT ? OFFSET ?
            ");

            $stmt->bindValue(1, "%$keyword%");
            $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(3, (int)$offset, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare("
                SELECT *
                FROM medicines
                ORDER BY id ASC
                LIMIT ? OFFSET ?
            ");

            $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countSearch($keyword)
    {
        $pdo = Database::pdo();

        if ($keyword) {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM medicines
                WHERE name LIKE ?
            ");

            $stmt->execute(["%$keyword%"]);
        } else {
            $stmt = $pdo->query("
                SELECT COUNT(*)
                FROM medicines
            ");
        }

        return $stmt->fetchColumn();
    }

    public static function filterForSale($keyword = '', $priceRange = '', $minPrice = '', $maxPrice = '', $sort = 'default')
    {
        $pdo = Database::pdo();

        $sql = "SELECT * FROM medicines WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND name LIKE ?";
            $params[] = "%$keyword%";
        }

        if ($priceRange === 'under_100') {
            $sql .= " AND price < 100000";
        } elseif ($priceRange === '100_300') {
            $sql .= " AND price BETWEEN 100000 AND 300000";
        } elseif ($priceRange === '300_500') {
            $sql .= " AND price BETWEEN 300000 AND 500000";
        } elseif ($priceRange === 'over_500') {
            $sql .= " AND price > 500000";
        }

        if ($minPrice !== '' && is_numeric($minPrice)) {
            $sql .= " AND price >= ?";
            $params[] = (float)$minPrice;
        }

        if ($maxPrice !== '' && is_numeric($maxPrice)) {
            $sql .= " AND price <= ?";
            $params[] = (float)$maxPrice;
        }

        if ($sort === 'price_asc') {
            $sql .= " ORDER BY price ASC, id ASC";
        } elseif ($sort === 'price_desc') {
            $sql .= " ORDER BY price DESC, id ASC";
        } else {
            $sql .= " ORDER BY id ASC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}