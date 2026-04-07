<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {
    }

    public function __invoke(): View
    {
        $this->authorize('viewDashboard', User::class);

        return view('pages.admin.dashboard.index', [
            'pageTitle' => 'Dashboard',
            'breadcrumbs' => [
                ['label' => 'Dashboard'],
            ],
            'summary' => $this->dashboardService->getSummary(),
            'recentLogs' => $this->dashboardService->getRecentAuditLogs(),
        ]);
    }
}
