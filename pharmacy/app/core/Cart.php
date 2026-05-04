<?php

class Cart
{
    public static function init(): void
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public static function all(): array
    {
        self::init();
        return $_SESSION['cart'];
    }

    public static function add(array $medicine, int $quantity, float $unitPrice): void
    {
        self::init();

        $id = (int)$medicine['id'];

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
            $_SESSION['cart'][$id]['subtotal'] =
                $_SESSION['cart'][$id]['quantity'] * $_SESSION['cart'][$id]['unit_price'];
        } else {
            $_SESSION['cart'][$id] = [
                'medicine_id' => $id,
                'name' => $medicine['name'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $quantity * $unitPrice
            ];
        }
    }

    public static function update(int $medicineId, int $quantity): void
    {
        self::init();

        if (!isset($_SESSION['cart'][$medicineId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$medicineId]);
            return;
        }

        $_SESSION['cart'][$medicineId]['quantity'] = $quantity;
        $_SESSION['cart'][$medicineId]['subtotal'] =
            $quantity * $_SESSION['cart'][$medicineId]['unit_price'];
    }

    public static function remove(int $medicineId): void
    {
        self::init();
        unset($_SESSION['cart'][$medicineId]);
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function totalAmount(): float
    {
        self::init();

        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['subtotal'];
        }

        return $total;
    }
}