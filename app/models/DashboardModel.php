<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class DashboardModel
{
    public function summary(): array
    {
        $db = Database::connection();
        return [
            'products' => (int) $db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'categories' => (int) $db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
            'suppliers' => (int) $db->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
            'sales_total' => (float) $db->query('SELECT COALESCE(SUM(total),0) FROM sales')->fetchColumn(),
            'sales_today' => (float) $db->query('SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()')->fetchColumn(),
            'sales_count' => (int) $db->query('SELECT COUNT(*) FROM sales')->fetchColumn(),
            'low_stock' => (int) $db->query('SELECT COUNT(*) FROM products WHERE stock_quantity <= minimum_stock')->fetchColumn(),
            'inventory_value' => (float) $db->query('SELECT COALESCE(SUM(stock_quantity * purchase_price),0) FROM products')->fetchColumn(),
            'retail_value' => (float) $db->query('SELECT COALESCE(SUM(stock_quantity * selling_price),0) FROM products')->fetchColumn(),
        ];
    }

    public function recentSales(): array
    {
        return Database::connection()->query(
            'SELECT s.id, s.total, s.created_at,
             (SELECT COUNT(*) FROM sale_items si WHERE si.sale_id=s.id) AS item_count
             FROM sales s ORDER BY s.created_at DESC LIMIT 6'
        )->fetchAll();
    }

    public function lowStockProducts(): array
    {
        return Database::connection()->query(
            'SELECT id, name, sku, stock_quantity, minimum_stock FROM products
             WHERE stock_quantity <= minimum_stock ORDER BY stock_quantity ASC LIMIT 6'
        )->fetchAll();
    }
}
