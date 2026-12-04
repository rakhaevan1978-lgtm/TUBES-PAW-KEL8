<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService)
    {
    }

    /**
     * Menampilkan halaman Dashboard Owner (KF-14).
     */
    public function owner(): View
    {
        $data = $this->dashboardService->getOwnerDashboardData();

        return view('dashboard.owner', $data);
    }

    /**
     * Menampilkan halaman Dashboard Desainer (KF-14).
     */
    public function desainer(): View
    {
        $data = $this->dashboardService->getDesainerDashboardData((int) auth()->id());

        return view('dashboard.desainer', $data);
    }
}
