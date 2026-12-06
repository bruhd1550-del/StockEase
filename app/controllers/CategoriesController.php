<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CatalogModel;
use PDOException;

final class CategoriesController extends Controller
{
    public function index(): void
    {
        $this->render('catalog/index', ['title' => 'Categories', 'type' => 'categories', 'rows' => (new CatalogModel())->rows('categories')]);
    }

    public function save(): void
    {
        \verify_csrf();
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: null;
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || strlen($name) > 120) {
            \flash('error', 'Category name is required and must be 120 characters or fewer.');
            \redirect('categories');
        }
        try {
            (new CatalogModel())->save('categories', ['name' => $name, 'description' => trim((string) ($_POST['description'] ?? ''))], $id);
            \flash('success', 'Category saved.');
        } catch (PDOException $exception) {
            error_log('Category save failed: ' . $exception->getMessage());
            \flash('error', 'Could not save category. Category names must be unique.');
        }
        \redirect('categories');
    }

    public function delete(): void
    {
        \verify_csrf();
        try {
            (new CatalogModel())->delete('categories', (int) ($_POST['id'] ?? 0));
            \flash('success', 'Category deleted.');
        } catch (PDOException $exception) {
            \flash('error', 'This category is assigned to products and cannot be deleted.');
        }
        \redirect('categories');
    }
}
