<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ProductModel
{
    public function all(string $search = ''): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, s.name AS supplier_name FROM products p
                LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN suppliers s ON s.id=p.supplier_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE p.name LIKE ? OR p.sku LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term];
        }
        $sql .= ' ORDER BY p.name';
        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM products WHERE id=?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function save(array $data, int $userId, ?int $id = null): void
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $requestedStock = (int) $data['stock_quantity'];
            if ($id === null) {
                $sql = 'INSERT INTO products (name,sku,description,category_id,supplier_id,purchase_price,selling_price,stock_quantity,minimum_stock)
                        VALUES (:name,:sku,:description,:category_id,:supplier_id,:purchase_price,:selling_price,:stock_quantity,:minimum_stock)';
                $db->prepare($sql)->execute($data);
                $productId = (int) $db->lastInsertId();
                if ($requestedStock > 0) {
                    $db->prepare(
                        "INSERT INTO inventory_movements(product_id,user_id,movement_type,quantity,quantity_before,quantity_after,reason)
                         VALUES(?,?,'stock_in',?,0,?,'Opening stock')"
                    )->execute([$productId, $userId, $requestedStock, $requestedStock]);
                }
            } else {
                $lock = $db->prepare('SELECT stock_quantity FROM products WHERE id=? FOR UPDATE');
                $lock->execute([$id]);
                $currentStock = $lock->fetchColumn();
                if ($currentStock === false) {
                    throw new \RuntimeException('Product not found.');
                }
                $currentStock = (int) $currentStock;
                $sql = 'UPDATE products SET name=:name,sku=:sku,description=:description,category_id=:category_id,supplier_id=:supplier_id,
                        purchase_price=:purchase_price,selling_price=:selling_price,stock_quantity=:stock_quantity,minimum_stock=:minimum_stock
                        WHERE id=:id';
                $data['id'] = $id;
                $db->prepare($sql)->execute($data);
                if ($requestedStock !== $currentStock) {
                    $type = $requestedStock > $currentStock ? 'adjustment_in' : 'adjustment_out';
                    $quantity = abs($requestedStock - $currentStock);
                    $db->prepare(
                        'INSERT INTO inventory_movements(product_id,user_id,movement_type,quantity,quantity_before,quantity_after,reason)
                         VALUES(?,?,?,?,?,?,?)'
                    )->execute([$id, $userId, $type, $quantity, $currentStock, $requestedStock, 'Stock level changed during product edit']);
                }
            }
            $db->commit();
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $id): void
    {
        $statement = Database::connection()->prepare('DELETE FROM products WHERE id=?');
        $statement->execute([$id]);
    }

    public function options(): array
    {
        return [
            'categories' => Database::connection()->query('SELECT id,name FROM categories ORDER BY name')->fetchAll(),
            'suppliers' => Database::connection()->query('SELECT id,name FROM suppliers ORDER BY name')->fetchAll(),
        ];
    }
}
