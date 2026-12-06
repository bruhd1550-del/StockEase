<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\SalesModel;
use Throwable;

final class SalesController extends Controller
{
    public function index(): void
    {
        $this->render('sales/index', ['title' => 'Sales', 'sales' => (new SalesModel())->all()]);
    }

    public function create(): void
    {
        $products = Database::connection()->query(
            'SELECT id,name,sku,selling_price,stock_quantity FROM products WHERE stock_quantity>0 ORDER BY name'
        )->fetchAll();
        $this->render('sales/create', ['title' => 'New sale', 'products' => $products]);
    }

    public function store(): void
    {
        \verify_csrf();
        $quantities = is_array($_POST['qty'] ?? null) ? $_POST['qty'] : [];
        foreach ($quantities as $productId => $quantity) {
            if (!ctype_digit((string) $productId) || !ctype_digit((string) $quantity)) {
                \flash('error', 'Sale quantities must be whole numbers.');
                \redirect('sales/create');
            }
        }
        try {
            $id = (new SalesModel())->create($quantities, (int) $_SESSION['user']['id']);
            \flash('success', 'Sale recorded successfully.');
            \redirect('sales/detail?id=' . $id);
        } catch (Throwable $exception) {
            error_log('Sale transaction failed: ' . $exception->getMessage());
            \flash('error', str_starts_with($exception->getMessage(), 'Not enough stock') || str_starts_with($exception->getMessage(), 'Enter a quantity') || str_starts_with($exception->getMessage(), 'A selected product')
                ? $exception->getMessage() : 'Sale could not be completed. No stock was changed.');
            \redirect('sales/create');
        }
    }

    public function detail(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
        $sale = (new SalesModel())->find($id);
        if (!$sale) {
            \flash('error', 'Sale not found.');
            \redirect('sales');
        }
        $this->render('sales/detail', ['title' => 'Sale #' . $sale['id'], 'sale' => $sale]);
    }
}
