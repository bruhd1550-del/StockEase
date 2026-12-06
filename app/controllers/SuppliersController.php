<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CatalogModel;
use PDOException;

final class SuppliersController extends Controller
{
    public function index(): void
    {
        $this->render('catalog/index', ['title' => 'Suppliers', 'type' => 'suppliers', 'rows' => (new CatalogModel())->rows('suppliers')]);
    }

    public function save(): void
    {
        \verify_csrf();
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: null;
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        if ($name === '' || strlen($name) > 160 || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            \flash('error', 'Enter a supplier name and a valid email address.');
            \redirect('suppliers');
        }
        try {
            (new CatalogModel())->save('suppliers', [
                'name' => $name, 'phone' => trim((string) ($_POST['phone'] ?? '')),
                'email' => $email, 'address' => trim((string) ($_POST['address'] ?? '')),
            ], $id);
            \flash('success', 'Supplier saved.');
        } catch (PDOException $exception) {
            error_log('Supplier save failed: ' . $exception->getMessage());
            \flash('error', 'Could not save supplier.');
        }
        \redirect('suppliers');
    }

    public function delete(): void
    {
        \verify_csrf();
        try {
            (new CatalogModel())->delete('suppliers', (int) ($_POST['id'] ?? 0));
            \flash('success', 'Supplier deleted.');
        } catch (PDOException $exception) {
            \flash('error', 'This supplier is assigned to products and cannot be deleted.');
        }
        \redirect('suppliers');
    }
}
