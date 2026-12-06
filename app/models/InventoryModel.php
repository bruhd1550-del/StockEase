<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

final class InventoryModel
{
    public function movements(): array
    {
        return Database::connection()->query(
            'SELECT m.*,p.name AS product_name,p.sku,u.name AS user_name FROM inventory_movements m
             JOIN products p ON p.id=m.product_id LEFT JOIN users u ON u.id=m.user_id
             ORDER BY m.created_at DESC LIMIT 150'
        )->fetchAll();
    }

    public function record(int $productId, int $quantity, string $type, string $reason, int $userId): void
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $statement = $db->prepare('SELECT stock_quantity FROM products WHERE id=? FOR UPDATE');
            $statement->execute([$productId]);
            $before = $statement->fetchColumn();
            if ($before === false) {
                throw new RuntimeException('Product not found.');
            }
            $before = (int) $before;
            $after = in_array($type, ['stock_in', 'adjustment_in'], true) ? $before + $quantity : $before - $quantity;
            if ($after < 0) {
                throw new RuntimeException('The adjustment cannot reduce stock below zero.');
            }
            $db->prepare('UPDATE products SET stock_quantity=? WHERE id=?')->execute([$after, $productId]);
            $db->prepare(
                'INSERT INTO inventory_movements(product_id,user_id,movement_type,quantity,quantity_before,quantity_after,reason)
                 VALUES(?,?,?,?,?,?,?)'
            )->execute([$productId, $userId, $type, $quantity, $before, $after, $reason]);
            $db->commit();
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }
}
