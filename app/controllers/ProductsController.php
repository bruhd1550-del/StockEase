<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProductModel;
use PDOException;

final class ProductsController extends Controller
{
    public function index(): void
    {
        $model = new ProductModel();
        $this->render('products/index', [
            'title' => 'Products',
            'products' => $model->all(trim((string) ($_GET['q'] ?? ''))),
            'search' => trim((string) ($_GET['q'] ?? '')),
        ]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
        $product = (new ProductModel())->find($id);
        if (!$product) {
            \flash('error', 'Product not found.');
            \redirect('products');
        }
        $this->form($product);
    }

    private function form(?array $product): void
    {
        $model = new ProductModel();
        $options = $model->options();
        $this->render('products/form', [
            'title' => $product ? 'Edit product' : 'Add product',
            'product' => $product ?? [],
            'categories' => $options['categories'],
            'suppliers' => $options['suppliers'],
        ]);
    }

    public function store(): void
    {
        \verify_csrf();
        $data = $this->validated();
        if (is_string($data)) {
            \flash('error', $data);
            \redirect('products/create');
        }
        try {
            (new ProductModel())->save($data, (int) $_SESSION['user']['id']);
            \flash('success', 'Product added.');
            \redirect('products');
        } catch (PDOException $exception) {
            error_log('Product create failed: ' . $exception->getMessage());
            \flash('error', 'Could not save product. Check that the SKU is unique and the selected records still exist.');
            \redirect('products/create');
        }
    }

    public function update(): void
    {
        \verify_csrf();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $data = $this->validated();
        if (!$id || is_string($data)) {
            \flash('error', is_string($data) ? $data : 'Invalid product.');
            \redirect('products');
        }
        try {
            (new ProductModel())->save($data, (int) $_SESSION['user']['id'], (int) $id);
            \flash('success', 'Product updated.');
            \redirect('products');
        } catch (PDOException $exception) {
            error_log('Product update failed: ' . $exception->getMessage());
            \flash('error', 'Could not update product. Check that the SKU is unique and the selected records still exist.');
            \redirect('products/edit?id=' . (int) $id);
        }
    }

    public function delete(): void
    {
        \verify_csrf();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        try {
            if (!$id) {
                throw new \RuntimeException('Invalid product.');
            }
            (new ProductModel())->delete((int) $id);
            \flash('success', 'Product deleted.');
        } catch (\Throwable $exception) {
            error_log('Product deletion failed: ' . $exception->getMessage());
            \flash('error', 'This product cannot be deleted because it has inventory or sales history.');
        }
        \redirect('products');
    }

    private function validated(): array|string
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $sku = trim((string) ($_POST['sku'] ?? ''));
        $purchase = filter_var($_POST['purchase_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $selling = filter_var($_POST['selling_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $stock = filter_var($_POST['stock_quantity'] ?? null, FILTER_VALIDATE_INT);
        $minimum = filter_var($_POST['minimum_stock'] ?? null, FILTER_VALIDATE_INT);
        if ($name === '' || strlen($name) > 180 || $sku === '' || strlen($sku) > 80) {
            return 'Enter a product name and SKU (maximum 180 and 80 characters).';
        }
        if ($purchase === false || $purchase < 0 || $selling === false || $selling < 0 || $stock === false || $stock < 0 || $minimum === false || $minimum < 0) {
            return 'Prices and stock levels must be valid non-negative numbers.';
        }
        $category = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
        $supplier = filter_var($_POST['supplier_id'] ?? '', FILTER_VALIDATE_INT);
        return [
            'name' => $name, 'sku' => $sku, 'description' => trim((string) ($_POST['description'] ?? '')) ?: null,
            'category_id' => $category ?: null, 'supplier_id' => $supplier ?: null,
            'purchase_price' => $purchase, 'selling_price' => $selling, 'stock_quantity' => $stock, 'minimum_stock' => $minimum,
        ];
    }
}
