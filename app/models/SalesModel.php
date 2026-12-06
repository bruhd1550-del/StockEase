<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

final class SalesModel
{
    public function all(): array
    {
        return Database::connection()->query(
            'SELECT s.*,u.name AS cashier,
             (SELECT COUNT(*) FROM sale_items si WHERE si.sale_id=s.id) AS item_count
             FROM sales s LEFT JOIN users u ON u.id=s.user_id ORDER BY s.created_at DESC LIMIT 200'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $db = Database::connection();
        $sale = $db->prepare('SELECT s.*,u.name AS cashier FROM sales s LEFT JOIN users u ON u.id=s.user_id WHERE s.id=?');
        $sale->execute([$id]);
        $row = $sale->fetch();
        if (!$row) {
            return null;
        }
        $items = $db->prepare('SELECT * FROM sale_items WHERE sale_id=?');
        $items->execute([$id]);
        $row['items'] = $items->fetchAll();
        return $row;
    }

    public function create(array $quantities, int $userId): int
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $items = [];
            $subtotal = 0.0;
            $fetch = $db->prepare('SELECT id,name,sku,selling_price,stock_quantity FROM products WHERE id=? FOR UPDATE');
            foreach ($quantities as $productId => $quantity) {
                $quantity = (int) $quantity;
                if ($quantity < 1) {
                    continue;
                }
                $fetch->execute([(int) $productId]);
                $product = $fetch->fetch();
                if (!$product) {
                    throw new RuntimeException('A selected product could not be found.');
                }
                if ((int) $product['stock_quantity'] < $quantity) {
                    throw new RuntimeException('Not enough stock for ' . $product['name'] . '. Available: ' . $product['stock_quantity'] . '.');
                }
                $lineTotal = round((float) $product['selling_price'] * $quantity, 2);
                $subtotal += $lineTotal;
                $items[] = [$product, $quantity, $lineTotal];
            }
            if (!$items) {
                throw new RuntimeException('Enter a quantity for at least one product.');
            }
            $db->prepare('INSERT INTO sales(user_id,subtotal,total) VALUES(?,?,?)')->execute([$userId, $subtotal, $subtotal]);
            $saleId = (int) $db->lastInsertId();
            foreach ($items as [$product, $quantity, $lineTotal]) {
                $after = (int) $product['stock_quantity'] - $quantity;
                $db->prepare('UPDATE products SET stock_quantity=? WHERE id=?')->execute([$after, $product['id']]);
                $db->prepare(
                    'INSERT INTO sale_items(sale_id,product_id,product_name,sku,quantity,unit_price,line_total) VALUES(?,?,?,?,?,?,?)'
                )->execute([$saleId, $product['id'], $product['name'], $product['sku'], $quantity, $product['selling_price'], $lineTotal]);
                $db->prepare(
                    "INSERT INTO inventory_movements(product_id,user_id,movement_type,quantity,quantity_before,quantity_after,reason)
                     VALUES(?,?,'sale',?,?,?,'Sale #{$saleId}')"
                )->execute([$product['id'], $userId, $quantity, $product['stock_quantity'], $after]);
            }
            $db->commit();
            return $saleId;
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }
}
