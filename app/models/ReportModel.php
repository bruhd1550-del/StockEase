<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ReportModel
{
    public function data(string $period): array
    {
        $db = Database::connection();
        $date = $period === 'monthly' ? 'DATE_FORMAT(created_at,"%Y-%m")=DATE_FORMAT(CURDATE(),"%Y-%m")' : 'DATE(created_at)=CURDATE()';
        $statement = $db->query('SELECT COUNT(*) AS count,COALESCE(SUM(total),0) AS total FROM sales WHERE ' . $date);
        $sales = $statement->fetch();
        $daily = $db->query(
            'SELECT DATE(created_at) AS label,COUNT(*) AS count,SUM(total) AS total FROM sales
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY DATE(created_at) DESC'
        )->fetchAll();
        $inventory = $db->query(
            'SELECT p.id,p.name,p.sku,p.stock_quantity,p.minimum_stock,p.purchase_price,p.selling_price,c.name AS category_name
             FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.name'
        )->fetchAll();
        $inventorySummary = $db->query(
            'SELECT COUNT(*) AS product_count,COALESCE(SUM(stock_quantity),0) AS units,
             COALESCE(SUM(stock_quantity*purchase_price),0) AS cost_value,
             COALESCE(SUM(stock_quantity*selling_price),0) AS retail_value FROM products'
        )->fetch();
        return [
            'sales' => $sales,
            'sales_days' => $daily,
            'inventory' => $inventory,
            'inventory_summary' => $inventorySummary,
            'low_stock' => array_values(array_filter($inventory, static fn(array $p): bool => (int) $p['stock_quantity'] <= (int) $p['minimum_stock'])),
        ];
    }
}
