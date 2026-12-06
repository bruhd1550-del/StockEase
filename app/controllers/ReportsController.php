<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ReportModel;

final class ReportsController extends Controller
{
    public function index(): void
    {
        $period = ($_GET['period'] ?? '') === 'monthly' ? 'monthly' : 'daily';
        $this->render('reports/index', [
            'title' => 'Reports',
            'period' => $period,
            'data' => (new ReportModel())->data($period),
        ]);
    }
}
