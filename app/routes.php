<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\InventoryController;
use App\Controllers\ProductsController;
use App\Controllers\CategoriesController;
use App\Controllers\SuppliersController;
use App\Controllers\SalesController;
use App\Controllers\ReportsController;

$auth = new AuthController();
$dashboard = new DashboardController();
$products = new ProductsController();
$categories = new CategoriesController();
$suppliers = new SuppliersController();
$inventory = new InventoryController();
$sales = new SalesController();
$reports = new ReportsController();

$router->get('', [$dashboard, 'index']);
$router->get('login', [$auth, 'loginForm'], false);
$router->post('login', [$auth, 'login'], false);
$router->post('logout', [$auth, 'logout']);
$router->get('products', [$products, 'index']);
$router->get('products/create', [$products, 'create']);
$router->post('products/create', [$products, 'store']);
$router->get('products/edit', [$products, 'edit']);
$router->post('products/edit', [$products, 'update']);
$router->post('products/delete', [$products, 'delete']);
$router->get('categories', [$categories, 'index']);
$router->post('categories/save', [$categories, 'save']);
$router->post('categories/delete', [$categories, 'delete']);
$router->get('suppliers', [$suppliers, 'index']);
$router->post('suppliers/save', [$suppliers, 'save']);
$router->post('suppliers/delete', [$suppliers, 'delete']);
$router->get('inventory', [$inventory, 'index']);
$router->post('inventory/record', [$inventory, 'record']);
$router->get('sales', [$sales, 'index']);
$router->get('sales/create', [$sales, 'create']);
$router->post('sales/create', [$sales, 'store']);
$router->get('sales/detail', [$sales, 'detail']);
$router->get('reports', [$reports, 'index']);
