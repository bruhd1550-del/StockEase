<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\DashboardModel;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $model = new DashboardModel();
        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'summary' => $model->summary(),
            'recentSales' => $model->recentSales(),
            'lowStockProducts' => $model->lowStockProducts(),
        ]);
    }
}
