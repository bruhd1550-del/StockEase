<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\InventoryModel;
use Throwable;

final class InventoryController extends Controller
{
    public function index(): void
    {
        $products = Database::connection()->query('SELECT id,name,sku,stock_quantity FROM products ORDER BY name')->fetchAll();
        $this->render('inventory/index', [
            'title' => 'Inventory',
            'products' => $products,
            'movements' => (new InventoryModel())->movements(),
        ]);
    }

    public function record(): void
    {
        \verify_csrf();
        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $type = (string) ($_POST['movement_type'] ?? '');
        $reason = trim((string) ($_POST['reason'] ?? ''));
        if (!$productId || !$quantity || $quantity < 1 || !in_array($type, ['stock_in', 'adjustment_in', 'adjustment_out'], true) || $reason === '' || strlen($reason) > 255) {
            \flash('error', 'Choose a product, positive quantity, movement type, and reason.');
            \redirect('inventory');
        }
        try {
            (new InventoryModel())->record($productId, $quantity, $type, $reason, (int) $_SESSION['user']['id']);
            \flash('success', 'Inventory movement recorded.');
        } catch (Throwable $exception) {
            error_log('Inventory movement failed: ' . $exception->getMessage());
            \flash('error', $exception->getMessage() === 'Product not found.' || str_starts_with($exception->getMessage(), 'The adjustment')
                ? $exception->getMessage() : 'Could not record this inventory movement.');
        }
        \redirect('inventory');
    }
}
